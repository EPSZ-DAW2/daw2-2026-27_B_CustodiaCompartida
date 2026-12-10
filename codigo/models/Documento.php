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
 * @property AcuerdoCustodia $idCustodia0
 * @property Usuario $idUsuario0
 */
class Documento extends \yii\db\ActiveRecord
{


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
            'idUsuario' => 'Id Usuario',
            'idCustodia' => 'Id Custodia',
            'idDocumento' => 'Id Documento',
            'categoria' => 'Categoria',
            'ruta' => 'Ruta',
            'tipo' => 'Tipo',
            'nombre' => 'Nombre',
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
