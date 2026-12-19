<?php

namespace app\models;

use Yii;
use yii\base\Model;

class CrearAcuerdoForm extends Model
{
    public $porcentajeGastos = 50;
    public $cuentaConjunta = 0; // 0 = No, 1 = Sí
    public $iban;

    public function rules()
    {
        return [
            [['porcentajeGastos'], 'required'],
            [['porcentajeGastos'], 'integer', 'min' => 0, 'max' => 100],
            [['cuentaConjunta'], 'boolean'],
            [['iban'], 'string', 'max' => 30],
            [['iban'], 'filter', 'filter' => fn ($value) => strtoupper(preg_replace('/\s+/', '', (string)$value))],
            [['iban'], 'match', 
                'pattern' => '/^ES\d{22}$/', 
                'message' => 'El IBAN no es válido.',
                'when' => fn ($model) => (bool) $model->cuentaConjunta],
        ];
    }

    public function attributeLabels()
    {
        return [
            'porcentajeGastos' => 'Porcentaje de gastos',
            'cuentaConjunta' => 'Se dispone de cuenta conjunta para los menores',
            'iban' => 'IBAN de la cuenta conjunta (obligatorio sólo si se dispone de cuenta conjunta)',
        ];
    }

    // Función para crear el acuerdo y añadir al usuario que lo crea como progenitor
    public function crear(int $idUsuario): ?AcuerdoCustodia
    {
        if(!$this->validate()) {
            return null;
        }

        $acuerdo = new AcuerdoCustodia();
        $acuerdo->codInvitacion = AcuerdoCustodia::generarCodigo();
        $acuerdo->estado = AcuerdoCustodia::ESTADO_PENDIENTE;
        $acuerdo->cuenta = (int) $this->cuentaConjunta;
        $acuerdo->iban = $this->cuentaConjunta ? $this->iban : null;

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if(!$acuerdo->save()) {
                $transaction->rollBack();
                $this->addErrors($acuerdo->getErrors());

                return null;
            }

            $miembro = new UsuarioCustodia([
                'idCustodia' => $acuerdo->idCustodia,
                'idUsuario' => $idUsuario,
                'rol' => UsuarioCustodia::ROL_PROGENITOR,
                'porcentajeGastos' => $this->porcentajeGastos,
            ]);

            if(!$miembro->save()) {
                $transaction->rollBack();
                $this->addErrors($miembro->getErrors());

                return null;
            }

            $transaction->commit();
            return $acuerdo;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            
            throw $e;
        }
    }
}