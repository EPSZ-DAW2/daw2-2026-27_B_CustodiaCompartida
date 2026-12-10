<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Historial".
 *
 * @property int $idHistorial
 * @property string|null $estado
 * @property string|null $ultimaActualizacion
 *
 * @property Cambio[] $cambios
 */
class Historial extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Historial';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ultimaActualizacion'], 'default', 'value' => null],
            [['estado'], 'default', 'value' => 'activo'],
            [['ultimaActualizacion'], 'safe'],
            [['estado'], 'string', 'max' => 25],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idHistorial' => 'Id Historial',
            'estado' => 'Estado',
            'ultimaActualizacion' => 'Ultima Actualizacion',
        ];
    }

    /**
     * Gets query for [[Cambios]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCambios()
    {
        return $this->hasMany(Cambio::class, ['idHistorial' => 'idHistorial']);
    }

}
