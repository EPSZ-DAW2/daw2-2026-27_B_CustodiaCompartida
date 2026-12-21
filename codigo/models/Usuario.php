<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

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
class Usuario extends ActiveRecord implements IdentityInterface
{
    const ROL_ADMIN = 'admin';
    const ROL_PROGENITOR = 'progenitor';
    const ROL_RESPONSABLE = 'responsable';
    const ROL_INVITADO = 'invitado';

    // Atributos para almacenar el control de cambio de la posible contraseña.
    public $password1;
    public $password2;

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
            [['rol'], 'default', 'value' => self::ROL_INVITADO],
            [['activo'], 'default', 'value' => 1],
            [['intentos'], 'default', 'value' => 0],
            [['email', 'password', 'nombre', 'apellidos'], 'required'],
            [['activo'], 'boolean'],
            [['intentos'], 'integer', 'min' => 0],
            [['tBloqueo', 'tRegistro'], 'datetime', 'format' => 'php:Y-m-d H:i:s'],
            [['email', 'password'], 'string', 'max' => 255],
            [['email'], 'email'],
            [['nombre'], 'string', 'max' => 50],
            [['apellidos'], 'string', 'max' => 100],
            [['rol'], 'string', 'max' => 25],
            [['rol'], 'in', 'range' => [
                self::ROL_ADMIN,
                self::ROL_PROGENITOR,
                self::ROL_RESPONSABLE,
                self::ROL_INVITADO,
            ]],
            [['email'], 'unique'],
            // Reglas opcionales para formularios de registro o cambio de contraseña
            [['password1', 'password2'], 'string', 'min' => 6, 'max' => 255],
            [['password2'], 'compare', 'compareAttribute' => 'password1', 'message' => 'Las contraseñas no coinciden.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idUsuario' => 'Id Usuario',
            'email' => 'Correo Electrónico',
            'password' => 'Contraseña',
            'password1' => 'Nueva Contraseña',
            'password2' => 'Repetir Contraseña',
            'nombre' => 'Nombre',
            'apellidos' => 'Apellidos',
            'rol' => 'Rol',
            'activo' => 'Activo',
            'intentos' => 'Intentos Fallidos',
            'tBloqueo' => 'Fecha de Bloqueo',
            'tRegistro' => 'Fecha de Registro',
        ];
    }

    // =========================================================================
    // MÉTODOS DE IdentityInterface
    // =========================================================================

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return !empty($id) ? static::findOne(['idUsuario' => $id, 'activo' => 1]) : null;
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->idUsuario;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return sha1($this->idUsuario . '|' . $this->email);
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    // =========================================================================
    // MÉTODOS AUXILIARES DE LOGIN Y CONTRASEÑA
    // =========================================================================

    /**
     * Busca un usuario activo por su email (o username recibido desde LoginForm).
     *
     * @param string $username Email del usuario
     * @return static|null
     */
    public static function findByUsername($username)
    {
        if (empty($username)) {
            return null;
        }

        return static::findOne([
            'email' => $username,
            'activo' => 1,
        ]);
    }

    /**
     * Valida la contraseña en texto plano contra el hash almacenado en BD.
     *
     * @param string $password
     * @return bool
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }

    /**
     * Genera y asigna el hash seguro de la contraseña antes de guardar.
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password = Yii::$app->security->generatePasswordHash($password);
    }

    // =========================================================================
    // RELACIONES
    // =========================================================================

    public function getCambios()
    {
        return $this->hasMany(Cambio::class, ['idUsuario' => 'idUsuario']);
    }

    public function getDocumentos()
    {
        return $this->hasMany(Documento::class, ['idUsuario' => 'idUsuario']);
    }

    public function getEventoCalendarios()
    {
        return $this->hasMany(EventoCalendario::class, ['idUsuario' => 'idUsuario']);
    }

    public function getGastoMovimientos()
    {
        return $this->hasMany(GastoMovimiento::class, ['idUsuario' => 'idUsuario']);
    }

    public function getHiloComunicacions()
    {
        return $this->hasMany(HiloComunicacion::class, ['idUsuario' => 'idUsuario']);
    }

    public function getIdCustodias()
    {
        return $this->hasMany(AcuerdoCustodia::class, ['idCustodia' => 'idCustodia'])->viaTable('Usuario_Custodia', ['idUsuario' => 'idUsuario']);
    }

    public function getMensajes()
    {
        return $this->hasMany(Mensaje::class, ['emisor' => 'idUsuario']);
    }

    public function getUsuarioCustodia()
    {
        return $this->hasMany(UsuarioCustodia::class, ['idUsuario' => 'idUsuario']);
    }
}