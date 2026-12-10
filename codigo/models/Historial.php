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
    const ESTADO_ACTIVO = 'activo';
    const ESTADO_INACTIVO = 'inactivo';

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
            [['estado'], 'default', 'value' => self::ESTADO_ACTIVO],
            [['ultimaActualizacion'], 'datetime', 'format' => 'php:Y-m-d H:i:s'],
            [['estado'], 'string', 'max' => 25],
            [['estado'], 'in', 'range' => [
                self::ESTADO_ACTIVO,
                self::ESTADO_INACTIVO,
            ]],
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
            'ultimaActualizacion' => 'Última Actualización',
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