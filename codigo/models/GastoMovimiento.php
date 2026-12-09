<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Gasto_Movimiento".
 *
 * @property int $idUsuario
 * @property int $idCustodia
 * @property int $idMovimiento
 * @property string|null $justificante
 * @property float $cantidad
 * @property string|null $ruta
 * @property string $concepto
 * @property string|null $fecha
 * @property string|null $categoria
 *
 * @property AcuerdoCustodia $idCustodia0
 * @property Usuario $idUsuario0
 */
class GastoMovimiento extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Gasto_Movimiento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['justificante', 'ruta', 'categoria'], 'default', 'value' => null],
            [['fecha'], 'default', 'value' => 'curdate()'],
            [['idUsuario', 'idCustodia', 'cantidad', 'concepto'], 'required'],
            [['idUsuario', 'idCustodia'], 'integer'],
            [['justificante'], 'string'],
            [['cantidad'], 'number'],
            [['fecha'], 'safe'],
            [['ruta'], 'string', 'max' => 255],
            [['concepto'], 'string', 'max' => 150],
            [['categoria'], 'string', 'max' => 25],
            [['idCustodia'], 'exist', 'skipOnError' => true, 'targetClass' => AcuerdoCustodia::class, 'targetAttribute' => ['idCustodia' => 'idCustodia']],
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
            'idCustodia' => 'Id Custodia',
            'idMovimiento' => 'Id Movimiento',
            'justificante' => 'Justificante',
            'cantidad' => 'Cantidad',
            'ruta' => 'Ruta',
            'concepto' => 'Concepto',
            'fecha' => 'Fecha',
            'categoria' => 'Categoria',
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
     * Gets query for [[IdUsuario0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdUsuario0()
    {
        return $this->hasOne(Usuario::class, ['idUsuario' => 'idUsuario']);
    }

}
