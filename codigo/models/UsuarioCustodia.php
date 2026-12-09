<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Usuario_Custodia".
 *
 * @property int $idCustodia
 * @property int $idUsuario
 * @property string|null $rol
 * @property string|null $permisos
 * @property float|null $porcentajeGastos
 *
 * @property AcuerdoCustodia $idCustodia0
 * @property Usuario $idUsuario0
 */
class UsuarioCustodia extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Usuario_Custodia';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['permisos', 'porcentajeGastos'], 'default', 'value' => null],
            [['rol'], 'default', 'value' => 'invitado'],
            [['idCustodia', 'idUsuario'], 'required'],
            [['idCustodia', 'idUsuario'], 'integer'],
            [['porcentajeGastos'], 'number'],
            [['rol'], 'string', 'max' => 25],
            [['permisos'], 'string', 'max' => 100],
            [['idCustodia', 'idUsuario'], 'unique', 'targetAttribute' => ['idCustodia', 'idUsuario']],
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
            'idCustodia' => 'Id Custodia',
            'idUsuario' => 'Id Usuario',
            'rol' => 'Rol',
            'permisos' => 'Permisos',
            'porcentajeGastos' => 'Porcentaje Gastos',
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
