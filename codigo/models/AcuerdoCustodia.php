<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Acuerdo_Custodia".
 *
 * @property int $idCustodia
 * @property string|null $codInvitacion
 * @property string|null $estado
 * @property int $cuenta
 * @property string $fecha
 * @property string|null $iban
 */
class AcuerdoCustodia extends \yii\db\ActiveRecord
{
    const ESTADO_PENDIENTE = 'pendiente';
    const ESTADO_ACTIVO = 'activo';
    const ESTADO_FINALIZADO = 'finalizado';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Acuerdo_Custodia';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codInvitacion', 'iban'], 'default', 'value' => null],
            [['estado'], 'default', 'value' => self::ESTADO_PENDIENTE],
            [['cuenta'], 'default', 'value' => 0],
            [['cuenta'], 'boolean'],
            [['fecha'], 'datetime', 'format' => 'php:Y-m-d H:i:s'],
            [['codInvitacion'], 'string', 'max' => 20],
            [['estado'], 'string', 'max' => 25],
            [['estado'], 'in', 'range' => [
                self::ESTADO_PENDIENTE,
                self::ESTADO_ACTIVO,
                self::ESTADO_FINALIZADO,
            ]],
            // Limpia espacios y pasa a mayúsculas antes de validar el IBAN
            [['iban'], 'filter', 'filter' => function ($value) {
                return $value !== null ? strtoupper(str_replace(' ', '', trim($value))) : null;
            }],
            [['iban'], 'string', 'max' => 34],
            [['iban'], 'match', 'pattern' => '/^[A-Z]{2}\d{2}[A-Z0-9]{1,30}$/', 'message' => 'El formato del IBAN no es válido.'],
            [['iban'], 'required', 'when' => function ($model) {
                return (bool)$model->cuenta;
            }, 'message' => 'Si hay cuenta bancaria compartida, el IBAN es obligatorio.'],
            [['codInvitacion'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCustodia' => 'Id Custodia',
            'codInvitacion' => 'Código de Invitación',
            'estado' => 'Estado',
            'cuenta' => 'Cuenta Compartida',
            'fecha' => 'Fecha de Creación',
            'iban' => 'IBAN',
        ];
    }

    public static function obtenerDatosCustodia(int $idUsuario,int $idCustodia): array{
        if($idUsuario==0 && $idCustodia){
            return [];
        }

        //en base al usuario y la custodia obtenemos los datos correspondientes
        return self::find()
            ->alias('ac')
            ->select(['ac.codInvitacion','ac.cuenta','ac.iban', 'ac.estado'])
            ->from(['ac'=>'acuerdo_custodia'])
            ->innerJoin('usuario_custodia uc','uc.idCustodia=ac.idCustodia')
            ->where(['uc.idUsuario'=>$idUsuario,
                     'ac.idCustodia'=>$idCustodia,])
            ->asArray()
            ->one() ?: []; // Si no hay acuerdo, devuelve un array vacío
    }

    // Función para generar un código de invitación único
    public static function generarCodigo(): string
    {
        do {
            $codigo = sprintf('CUST-%04d', random_int(0, 9999));
        }while(self::find()->where(['codInvitacion' => $codigo])->exists());

        return $codigo;
    }
}