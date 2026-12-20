<?php

namespace app\models;

use Yii;
use yii\base\Model;

class UnirseAcuerdoForm extends Model
{
    public $codigoInvitacion;

    public function rules()
    {
        return [
            [['codigoInvitacion'], 'required'],
            [['codigoInvitacion'], 'trim'],
            [['codigoInvitacion'], 'string', 'max' => 20],
            [['codigoInvitacion'], 'filter', 'filter' => fn ($value) => strtoupper(preg_replace('/\s+/', '', (string)$value))],
            [['codigoInvitacion'], 'match', 
                'pattern' => '/^CUST-\d{4}$/i', 
                'message' => 'El código de invitación no es válido.',
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'codigoInvitacion' => 'Código de invitación',
        ];
    }

    // Función para unirse a un acuerdo mediante el código de invitación
    public function unirse(int $idUsuario): ?AcuerdoCustodia
    {
        if(!$this->validate()) {
            return null;
        }

        $transaccion = Yii::$app->db->beginTransaction();
        try {
            $acuerdo = $this->registrar($idUsuario);

            if($acuerdo === null) {
                $transaccion->rollBack();
                return null;
            } else {
                $transaccion->commit();
            }

            return $acuerdo;
        } catch (\Throwable $e) {
            $transaccion->rollBack();
            
            throw $e;
        }
    }

    private function registrar(int $idUsuario): ?AcuerdoCustodia
    {
        // Se usará 'FOR UPDATE' para bloquear el acuerdo y que no entren dos usuarios a la vez
        $acuerdo = AcuerdoCustodia::findBySql(
            'SELECT * FROM Acuerdo_Custodia WHERE codInvitacion = :codigo FOR UPDATE',
            [':codigo' => $this->codigoInvitacion]
        )->one();

        if($acuerdo === null || $acuerdo->estado === AcuerdoCustodia::ESTADO_FINALIZADO) {
            $this->addError('codigoInvitacion', 'El código de invitación no es válido.');
            return null;
        }

        if(UsuarioCustodia::esMiembro($acuerdo->idCustodia, $idUsuario)) {
            $this->addError('codigoInvitacion', 'Ya formas parte del acuerdo.');
            return null;
        }

        $progenitores = UsuarioCustodia::find()
            ->where(['idCustodia' => $acuerdo->idCustodia])
            ->andWhere(['rol' => UsuarioCustodia::ROL_PROGENITOR]);

        // Se asigna el rol de progenitor o responsable según si ya hay dos progenitores o sólo uno
        $esProgenitor = (int) $progenitores->count() < 2;

        $rol = $esProgenitor ? UsuarioCustodia::ROL_PROGENITOR : UsuarioCustodia::ROL_RESPONSABLE;

        $miembro = new UsuarioCustodia([
            'idCustodia' => $acuerdo->idCustodia,
            'idUsuario' => $idUsuario,
            'rol' => $rol,
            'porcentajeGastos' => $esProgenitor ? max(0, 100 - (int) $progenitores->sum('porcentajeGastos')) : null,
        ]);

        if(!$miembro->save()) {
            $this->addError('codigoInvitacion', 'No se ha podido unir al acuerdo.');
            return null;
        }

        if($esProgenitor && $acuerdo->estado === AcuerdoCustodia::ESTADO_PENDIENTE) {
            $acuerdo->estado = AcuerdoCustodia::ESTADO_ACTIVO;
            
            $acuerdo->save(false, ['estado']);
        }

        return $acuerdo;
    }
}