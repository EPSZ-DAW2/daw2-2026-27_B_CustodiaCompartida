<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Documento".
 *
 * @property int $idUsuario
 * @property int $idCustodia
 * @property int $idDocumento
 * @property string|null $categoria
 * @property string $ruta
 * @property string|null $tipo
 * @property string $nombre
 *
 * @property AcuerdoCustodia $custodia
 * @property Usuario $usuario
 */
class Documento extends \yii\db\ActiveRecord
{
    const CATEGORIA_MEDICO = 'medico';
    const CATEGORIA_ESCOLAR = 'escolar';
    const CATEGORIA_LEGAL = 'legal';
    const CATEGORIA_FINANCIERO = 'financiero';
    const CATEGORIA_OTRO = 'otro';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Documento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['categoria', 'tipo'], 'default', 'value' => null],
            [['idUsuario', 'idCustodia', 'ruta', 'nombre'], 'required'],
            [['idUsuario', 'idCustodia'], 'integer'],
            [['categoria'], 'string', 'max' => 25],
            [['categoria'], 'in', 'range' => [
                self::CATEGORIA_MEDICO,
                self::CATEGORIA_ESCOLAR,
                self::CATEGORIA_LEGAL,
                self::CATEGORIA_FINANCIERO,
                self::CATEGORIA_OTRO,
            ]],
            [['ruta', 'tipo', 'nombre'], 'string', 'max' => 255],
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
            'idUsuario' => 'Subido por',
            'idCustodia' => 'Acuerdo de Custodia',
            'idDocumento' => 'Id Documento',
            'categoria' => 'Categoría',
            'ruta' => 'Ruta del Archivo',
            'tipo' => 'Tipo de Archivo',
            'nombre' => 'Nombre del Documento',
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