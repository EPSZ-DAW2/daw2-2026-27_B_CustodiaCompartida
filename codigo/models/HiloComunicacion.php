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
 * @property AcuerdoCustodia $custodia
 * @property Usuario $usuario
 * @property Mensaje[] $mensajes
 */
class HiloComunicacion extends \yii\db\ActiveRecord
{
    const ESTADO_ACTIVO = 'activo';
    const ESTADO_INACTIVO = 'inactivo';

    const TIPO_GENERAL = 'general';
    const TIPO_URGENTE = 'urgente';
    const TIPO_GASTOS = 'gastos';
    const TIPO_CALENDARIO = 'calendario';
    const TIPO_MEDICO = 'medico';
    const TIPO_ESCOLAR = 'escolar';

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
            [['estado'], 'default', 'value' => self::ESTADO_ACTIVO],
            [['idCustodia', 'idUsuario'], 'required'],
            [['idCustodia', 'idUsuario'], 'integer'],
            [['menor'], 'boolean'],
            [['tipo', 'estado'], 'string', 'max' => 25],
            [['estado'], 'in', 'range' => [
                self::ESTADO_ACTIVO,
                self::ESTADO_INACTIVO,
            ]],
            [['tipo'], 'in', 'range' => [
                self::TIPO_GENERAL,
                self::TIPO_URGENTE,
                self::TIPO_GASTOS,
                self::TIPO_CALENDARIO,
                self::TIPO_MEDICO,
                self::TIPO_ESCOLAR,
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
            'idHilo' => 'Id Hilo',
            'idCustodia' => 'Acuerdo de Custodia',
            'idUsuario' => 'Creado por',
            'tipo' => 'Temática / Tipo',
            'menor' => 'Participa el menor',
            'estado' => 'Estado',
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