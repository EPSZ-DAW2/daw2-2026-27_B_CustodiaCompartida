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
 * @property Actividad $actividade
 * @property Cita $cita
 * @property Menor $idCustodia0
 * @property Usuario $idUsuario0
 * @property Intercambio $intercambio
 * @property Turno $turno
 * @property Vacaciones $vacacione
 */
class EventoCalendario extends \yii\db\ActiveRecord
{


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
            [['fAprobacion', 'fCreacion', 'fInicio'], 'safe'],
            [['tipo', 'aprobacion'], 'string', 'max' => 25],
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
            'idCustodia' => 'Id Custodia',
            'idMenor' => 'Id Menor',
            'idUsuario' => 'Id Usuario',
            'tipo' => 'Tipo',
            'aprobacion' => 'Aprobacion',
            'fAprobacion' => 'F Aprobacion',
            'fCreacion' => 'F Creacion',
            'fInicio' => 'F Inicio',
        ];
    }

    /**
     * Gets query for [[Actividade]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActividade()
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
     * Gets query for [[IdCustodia0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdCustodia0()
    {
        return $this->hasOne(Menor::class, ['idCustodia' => 'idCustodia', 'idMenor' => 'idMenor']);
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
     * Gets query for [[Vacacione]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVacacione()
    {
        return $this->hasOne(Vacaciones::class, ['idEvento' => 'idEvento']);
    }

}
