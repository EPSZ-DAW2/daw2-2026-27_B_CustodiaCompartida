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
    const ROL_PROGENITOR = 'progenitor';
    const ROL_RESPONSABLE = 'responsable';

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
            [['idCustodia', 'idUsuario', 'rol'], 'required'],
            [['idCustodia', 'idUsuario'], 'integer'],
            [['porcentajeGastos'], 'number', 'min' => 0, 'max' => 100],
            [['rol'], 'string', 'max' => 25],
            [['rol'], 'in', 'range' => [
                self::ROL_PROGENITOR,
                self::ROL_RESPONSABLE,
            ]],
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
            'idCustodia' => 'Acuerdo de Custodia',
            'idUsuario' => 'Usuario',
            'rol' => 'Rol en el Acuerdo',
            'permisos' => 'Permisos',
            'porcentajeGastos' => 'Porcentaje de Gastos (%)',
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

    public static function obtenerCustodiasPorUsuario(int $userId){
        return self::find()
            ->select('idCustodia')
            ->where(['idUsuario'=>$userId])
            ->scalar();
    }

    public static function responsablesCustodia(int $idCustodia){
        return self::find()
            ->alias('uc')
            ->select(['u.email','u.nombre','u.apellidos',
                      'uc.rol','uc.permisos','uc.porcentajeGastos'])
            ->from(['uc'=>'usuario_custodia'])
            ->innerJoin('usuario u', 'u.idUsuario=uc.idUsuario')
            ->where(['uc.idCustodia'=>$idCustodia])
            ->asArray()
            ->all();
    }

    public static function esMiembro(int $idCustodia, int $idUsuario): bool
    {
        return self::find()
            ->where(['idCustodia' => $idCustodia, 'idUsuario' => $idUsuario])
            ->exists();
    }
}