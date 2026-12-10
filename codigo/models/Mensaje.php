<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Mensaje".
 *
 * @property int $idHilo
 * @property string|null $estado
 * @property string|null $fVisto
 * @property int $emisor
 * @property string|null $contenido
 * @property int $indice
 * @property string $fecha
 *
 * @property Usuario $emisor0
 * @property HiloComunicacion $idHilo0
 */
class Mensaje extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Mensaje';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fVisto', 'contenido'], 'default', 'value' => null],
            [['estado'], 'default', 'value' => 'enviado'],
            [['idHilo', 'emisor', 'indice'], 'required'],
            [['idHilo', 'emisor', 'indice'], 'integer'],
            [['fVisto', 'fecha'], 'safe'],
            [['contenido'], 'string'],
            [['estado'], 'string', 'max' => 25],
            [['idHilo', 'indice'], 'unique', 'targetAttribute' => ['idHilo', 'indice']],
            [['emisor'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::class, 'targetAttribute' => ['emisor' => 'idUsuario']],
            [['idHilo'], 'exist', 'skipOnError' => true, 'targetClass' => HiloComunicacion::class, 'targetAttribute' => ['idHilo' => 'idHilo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idHilo' => 'Id Hilo',
            'estado' => 'Estado',
            'fVisto' => 'F Visto',
            'emisor' => 'Emisor',
            'contenido' => 'Contenido',
            'indice' => 'Indice',
            'fecha' => 'Fecha',
        ];
    }

    /**
     * Gets query for [[Emisor0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmisor0()
    {
        return $this->hasOne(Usuario::class, ['idUsuario' => 'emisor']);
    }

    /**
     * Gets query for [[IdHilo0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdHilo0()
    {
        return $this->hasOne(HiloComunicacion::class, ['idHilo' => 'idHilo']);
    }

}
