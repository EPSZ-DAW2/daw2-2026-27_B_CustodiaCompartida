<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Evento_Calendario".
 *
 * @property int $idEvento
 * @property int $idCustodia
 * @property int $idMenor
 * @property int $idUsuario
 * @property string $tipo
 * @property string|null $aprobacion
 * @property string|null $fAprobacion
 * @property string $fCreacion
 * @property string|null $fInicio
 *
 * @property Actividad $actividad
 * @property Cita $cita
 * @property Menor $menor
 * @property Usuario $usuario
 * @property Intercambio $intercambio
 * @property Turno $turno
 * @property Vacaciones $vacaciones
 */
class EventoCalendario extends \yii\db\ActiveRecord
{
    const TIPO_VACACIONES = 'vacaciones';
    const TIPO_TURNO = 'turno';
    const TIPO_INTERCAMBIO = 'intercambio';
    const TIPO_CITA = 'cita';
    const TIPO_ACTIVIDAD = 'actividad';

    const APROBACION_APROBADO = 'aprobado';
    const APROBACION_DENEGADO = 'denegado';
    const APROBACION_ESPERA = 'espera';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Evento_Calendario';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['aprobacion', 'fAprobacion', 'fInicio'], 'default', 'value' => null],
            [['idCustodia', 'idMenor', 'idUsuario', 'tipo'], 'required'],
            [['idCustodia', 'idMenor', 'idUsuario'], 'integer'],
            [['fAprobacion', 'fCreacion', 'fInicio'], 'datetime', 'format' => 'php:Y-m-d H:i:s'],
            [['tipo', 'aprobacion'], 'string', 'max' => 25],
            [['tipo'], 'in', 'range' => [
                self::TIPO_VACACIONES,
                self::TIPO_TURNO,
                self::TIPO_INTERCAMBIO,
                self::TIPO_CITA,
                self::TIPO_ACTIVIDAD,
            ]],
            [['aprobacion'], 'in', 'range' => [
                self::APROBACION_APROBADO,
                self::APROBACION_DENEGADO,
                self::APROBACION_ESPERA,
            ]],
            [['idCustodia', 'idMenor'], 'exist', 'skipOnError' => true, 'targetClass' => Menor::class, 'targetAttribute' => ['idCustodia' => 'idCustodia', 'idMenor' => 'idMenor']],
            [['idUsuario'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::class, 'targetAttribute' => ['idUsuario' => 'idUsuario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idEvento' => 'Id Evento',
            'idCustodia' => 'Acuerdo de Custodia',
            'idMenor' => 'Menor',
            'idUsuario' => 'Creado por',
            'tipo' => 'Tipo de Evento',
            'aprobacion' => 'Estado de Aprobación',
            'fAprobacion' => 'Fecha de Aprobación',
            'fCreacion' => 'Fecha de Creación',
            'fInicio' => 'Fecha de Inicio',
        ];
    }

    /**
     * Gets query for [[Actividad]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActividad()
    {
        return $this->hasOne(Actividad::class, ['idEvento' => 'idEvento']);
    }

    /**
     * Gets query for [[Cita]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCita()
    {
        return $this->hasOne(Cita::class, ['idEvento' => 'idEvento']);
    }

    /**
     * Gets query for [[Menor]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMenor()
    {
        return $this->hasOne(Menor::class, ['idCustodia' => 'idCustodia', 'idMenor' => 'idMenor']);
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
     * Gets query for [[Intercambio]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIntercambio()
    {
        return $this->hasOne(Intercambio::class, ['idEvento' => 'idEvento']);
    }

    /**
     * Gets query for [[Turno]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTurno()
    {
        return $this->hasOne(Turno::class, ['idEvento' => 'idEvento']);
    }

    /**
     * Gets query for [[Vacaciones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVacaciones()
    {
        return $this->hasOne(Vacaciones::class, ['idEvento' => 'idEvento']);
    }
}