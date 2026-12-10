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
 * @property AcuerdoCustodia $custodia
 * @property Usuario $usuario
 */
class GastoMovimiento extends \yii\db\ActiveRecord
{
    const CATEGORIA_ALIMENTACION = 'alimentacion';
    const CATEGORIA_ROPA = 'ropa';
    const CATEGORIA_SALUD = 'salud';
    const CATEGORIA_EDUCACION = 'educacion';
    const CATEGORIA_OCIO = 'ocio';
    const CATEGORIA_EXTRAORDINARIO = 'extraordinario';
    const CATEGORIA_OTRO = 'otro';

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
            [['fecha'], 'default', 'value' => function () {
                return date('Y-m-d');
            }],
            [['idUsuario', 'idCustodia', 'cantidad', 'concepto'], 'required'],
            [['idUsuario', 'idCustodia'], 'integer'],
            [['justificante'], 'string'],
            [['cantidad'], 'number', 'min' => 0.01],
            [['fecha'], 'date', 'format' => 'php:Y-m-d'],
            [['ruta'], 'string', 'max' => 255],
            [['concepto'], 'string', 'max' => 150],
            [['categoria'], 'string', 'max' => 25],
            [['categoria'], 'in', 'range' => [
                self::CATEGORIA_ALIMENTACION,
                self::CATEGORIA_ROPA,
                self::CATEGORIA_SALUD,
                self::CATEGORIA_EDUCACION,
                self::CATEGORIA_OCIO,
                self::CATEGORIA_EXTRAORDINARIO,
                self::CATEGORIA_OTRO,
            ]],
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
            'idUsuario' => 'Pagado por',
            'idCustodia' => 'Acuerdo de Custodia',
            'idMovimiento' => 'Id Movimiento',
            'justificante' => 'Justificante',
            'cantidad' => 'Importe (€)',
            'ruta' => 'Ruta del Recibo',
            'concepto' => 'Concepto',
            'fecha' => 'Fecha',
            'categoria' => 'Categoría',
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
     * Gets query for [[Usuario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsuario()
    {
        return $this->hasOne(Usuario::class, ['idUsuario' => 'idUsuario']);
    }
}