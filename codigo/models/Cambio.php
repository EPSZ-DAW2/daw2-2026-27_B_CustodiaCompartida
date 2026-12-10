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
 * @property AcuerdoCustodia $idCustodia0
 * @property Historial $idHistorial0
 * @property Usuario $idUsuario0
 */
class Cambio extends \yii\db\ActiveRecord
{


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
            [['tiempo'], 'safe'],
            [['contenido'], 'string'],
            [['tipo'], 'string', 'max' => 25],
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
            'idUsuario' => 'Id Usuario',
            'idCambio' => 'Id Cambio',
            'idCustodia' => 'Id Custodia',
            'idHistorial' => 'Id Historial',
            'tiempo' => 'Tiempo',
            'tipo' => 'Tipo',
            'contenido' => 'Contenido',
        ];
    }

    /**
     * Gets query for [[IdCustodia0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdCustodia0()
    {
        return $this->hasOne(AcuerdoCustodia::class, ['idCustodia' => 'idCustodia']);
    }

    /**
     * Gets query for [[IdHistorial0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdHistorial0()
    {
        return $this->hasOne(Historial::class, ['idHistorial' => 'idHistorial']);
    }

    /**
     * Gets query for [[IdUsuario0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdUsuario0()
    {
        return $this->hasOne(Usuario::class, ['idUsuario' => 'idUsuario']);
    }

}
