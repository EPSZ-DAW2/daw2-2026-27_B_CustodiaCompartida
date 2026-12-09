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
            [['estado'], 'default', 'value' => 'pendiente'],
            [['cuenta'], 'default', 'value' => 0],
            [['cuenta'], 'integer'],
            [['fecha'], 'safe'],
            [['codInvitacion'], 'string', 'max' => 20],
            [['estado'], 'string', 'max' => 25],
            [['iban'], 'string', 'max' => 34],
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
            'codInvitacion' => 'Cod Invitacion',
            'estado' => 'Estado',
            'cuenta' => 'Cuenta',
            'fecha' => 'Fecha',
            'iban' => 'Iban',
        ];
    }

}
