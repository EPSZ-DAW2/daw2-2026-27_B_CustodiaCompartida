<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Cambio".
 *
 * @property int $idUsuario
 * @property int $idCambio
 * @property int $idCustodia
 * @property int $idHistorial
 * @property string $tiempo
 * @property string|null $tipo
 * @property string|null $contenido
 *
 * @property AcuerdoCustodia $custodia
 * @property Historial $historial
 * @property Usuario $usuario
 */
class Cambio extends \yii\db\ActiveRecord
{
    const TIPO_CREACION = 'creacion';
    const TIPO_MODIFICACION = 'modificacion';
    const TIPO_ELIMINACION = 'eliminacion';
    const TIPO_APROBACION = 'aprobacion';
    const TIPO_DENEGACION = 'denegacion';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Cambio';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tipo', 'contenido'], 'default', 'value' => null],
            [['idUsuario', 'idCustodia', 'idHistorial'], 'required'],
            [['idUsuario', 'idCustodia', 'idHistorial'], 'integer'],
            [['tiempo'], 'datetime', 'format' => 'php:Y-m-d H:i:s'],
            [['contenido'], 'string'],
            [['tipo'], 'string', 'max' => 25],
            [['tipo'], 'in', 'range' => [
                self::TIPO_CREACION,
                self::TIPO_MODIFICACION,
                self::TIPO_ELIMINACION,
                self::TIPO_APROBACION,
                self::TIPO_DENEGACION,
            ]],
            [['idCustodia'], 'exist', 'skipOnError' => true, 'targetClass' => AcuerdoCustodia::class, 'targetAttribute' => ['idCustodia' => 'idCustodia']],
            [['idHistorial'], 'exist', 'skipOnError' => true, 'targetClass' => Historial::class, 'targetAttribute' => ['idHistorial' => 'idHistorial']],
            [['idUsuario'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::class, 'targetAttribute' => ['idUsuario' => 'idUsuario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idUsuario' => 'Usuario',
            'idCambio' => 'Id Cambio',
            'idCustodia' => 'Acuerdo de Custodia',
            'idHistorial' => 'Historial',
            'tiempo' => 'Fecha y Hora',
            'tipo' => 'Tipo de Cambio',
            'contenido' => 'Detalle del Cambio',
        ];
    }

    /**
     * Gets query for [[Custodia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustodia()
    {
        return $this->hasOne(AcuerdoCustodia::class, ['idCustodia' => 'idCustodia']);
    }

    /**
     * Gets query for [[Historial]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHistorial()
    {
        return $this->hasOne(Historial::class, ['idHistorial' => 'idHistorial']);
    }

    /**
     * Gets query for [[Usuario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsuario()
    {
        return $this->hasOne(Usuario::class, ['idUsuario' => 'idUsuario']);
    }
}