<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Usuario".
 *
 * @property int $idUsuario
 * @property string $email
 * @property string $password
 * @property string $nombre
 * @property string $apellidos
 * @property string $rol
 * @property int $activo
 * @property int $intentos
 * @property string|null $tBloqueo
 * @property string $tRegistro
 *
 * @property Cambio[] $cambios
 * @property Documento[] $documentos
 * @property EventoCalendario[] $eventoCalendarios
 * @property GastoMovimiento[] $gastoMovimientos
 * @property HiloComunicacion[] $hiloComunicacions
 * @property AcuerdoCustodia[] $idCustodias
 * @property Mensaje[] $mensajes
 * @property UsuarioCustodia[] $usuarioCustodia
 */
class Usuario extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Usuario';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tBloqueo'], 'default', 'value' => null],
            [['rol'], 'default', 'value' => 'invitado'],
            [['activo'], 'default', 'value' => 1],
            [['intentos'], 'default', 'value' => 0],
            [['email', 'password', 'nombre', 'apellidos'], 'required'],
            [['activo', 'intentos'], 'integer'],
            [['tBloqueo', 'tRegistro'], 'safe'],
            [['email', 'password'], 'string', 'max' => 255],
            [['nombre'], 'string', 'max' => 50],
            [['apellidos'], 'string', 'max' => 100],
            [['rol'], 'string', 'max' => 25],
            [['email'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idUsuario' => 'Id Usuario',
            'email' => 'Email',
            'password' => 'Password',
            'nombre' => 'Nombre',
            'apellidos' => 'Apellidos',
            'rol' => 'Rol',
            'activo' => 'Activo',
            'intentos' => 'Intentos',
            'tBloqueo' => 'T Bloqueo',
            'tRegistro' => 'T Registro',
        ];
    }

    /**
     * Gets query for [[Cambios]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCambios()
    {
        return $this->hasMany(Cambio::class, ['idUsuario' => 'idUsuario']);
    }

    /**
     * Gets query for [[Documentos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentos()
    {
        return $this->hasMany(Documento::class, ['idUsuario' => 'idUsuario']);
    }

    /**
     * Gets query for [[EventoCalendarios]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEventoCalendarios()
    {
        return $this->hasMany(EventoCalendario::class, ['idUsuario' => 'idUsuario']);
    }

    /**
     * Gets query for [[GastoMovimientos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGastoMovimientos()
    {
        return $this->hasMany(GastoMovimiento::class, ['idUsuario' => 'idUsuario']);
    }

    /**
     * Gets query for [[HiloComunicacions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHiloComunicacions()
    {
        return $this->hasMany(HiloComunicacion::class, ['idUsuario' => 'idUsuario']);
    }

    /**
     * Gets query for [[IdCustodias]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdCustodias()
    {
        return $this->hasMany(AcuerdoCustodia::class, ['idCustodia' => 'idCustodia'])->viaTable('Usuario_Custodia', ['idUsuario' => 'idUsuario']);
    }

    /**
     * Gets query for [[Mensajes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMensajes()
    {
        return $this->hasMany(Mensaje::class, ['emisor' => 'idUsuario']);
    }

    /**
     * Gets query for [[UsuarioCustodia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsuarioCustodia()
    {
        return $this->hasMany(UsuarioCustodia::class, ['idUsuario' => 'idUsuario']);
    }

}
