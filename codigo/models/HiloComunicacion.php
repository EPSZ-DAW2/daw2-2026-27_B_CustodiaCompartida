<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Hilo_Comunicacion".
 *
 * @property int $idHilo
 * @property int $idCustodia
 * @property int $idUsuario
 * @property string|null $tipo
 * @property int $menor 1 está el menor en el hilo 0 no
 * @property string|null $estado
 *
 * @property AcuerdoCustodia $idCustodia0
 * @property Usuario $idUsuario0
 * @property Mensaje[] $mensajes
 */
class HiloComunicacion extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Hilo_Comunicacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tipo'], 'default', 'value' => null],
            [['menor'], 'default', 'value' => 0],
            [['estado'], 'default', 'value' => 'activo'],
            [['idCustodia', 'idUsuario'], 'required'],
            [['idCustodia', 'idUsuario', 'menor'], 'integer'],
            [['tipo', 'estado'], 'string', 'max' => 25],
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
            'idHilo' => 'Id Hilo',
            'idCustodia' => 'Id Custodia',
            'idUsuario' => 'Id Usuario',
            'tipo' => 'Tipo',
            'menor' => 'Menor',
            'estado' => 'Estado',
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

    /**
     * Gets query for [[Mensajes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMensajes()
    {
        return $this->hasMany(Mensaje::class, ['idHilo' => 'idHilo']);
    }

}
