<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Menor".
 *
 * @property int $idMenor
 * @property int $idCustodia
 * @property string $nombre
 * @property string $apellidos
 * @property string|null $fNacimiento
 * @property string|null $gSanguineo
 * @property string|null $espMedicas
 * @property string|null $dEscolares
 * @property int $activo
 * @property string|null $cntEmergencia
 *
 * @property EventoCalendario[] $eventoCalendarios
 * @property AcuerdoCustodia $idCustodia0
 */
class Menor extends \yii\db\ActiveRecord
{
    const GRUPOS_SANGUINEOS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Menor';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fNacimiento', 'gSanguineo', 'espMedicas', 'dEscolares', 'cntEmergencia'], 'default', 'value' => null],
            [['activo'], 'default', 'value' => 1],
            [['idCustodia', 'nombre', 'apellidos'], 'required'],
            [['idCustodia'], 'integer'],
            [['activo'], 'boolean'],
            [['fNacimiento'], 'date', 'format' => 'php:Y-m-d'],
            [['espMedicas', 'dEscolares', 'cntEmergencia'], 'string'],
            [['nombre'], 'string', 'max' => 50],
            [['apellidos'], 'string', 'max' => 100],
            [['gSanguineo'], 'string', 'max' => 5],
            [['gSanguineo'], 'in', 'range' => self::GRUPOS_SANGUINEOS],
            [['idCustodia'], 'exist', 'skipOnError' => true, 'targetClass' => AcuerdoCustodia::class, 'targetAttribute' => ['idCustodia' => 'idCustodia']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idMenor' => 'Id Menor',
            'idCustodia' => 'Acuerdo de Custodia',
            'nombre' => 'Nombre',
            'apellidos' => 'Apellidos',
            'fNacimiento' => 'Fecha de Nacimiento',
            'gSanguineo' => 'Grupo Sanguíneo',
            'espMedicas' => 'Especificaciones Médicas',
            'dEscolares' => 'Datos Escolares',
            'activo' => 'Activo',
            'cntEmergencia' => 'Contacto de Emergencia',
        ];
    }

    /**
     * Gets query for [[EventoCalendarios]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEventoCalendarios()
    {
        return $this->hasMany(EventoCalendario::class, ['idCustodia' => 'idCustodia', 'idMenor' => 'idMenor']);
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

    public static function obtenerPorCustodias( $idCustodia):array{
        //comprobamos si el usuario tiene alguna custodia
        if($idCustodia===0){
            return [];
        }

        //en caso de que exista, devolvemos la información
        return self::find()
            ->where(['idCustodia' => $idCustodia])
            ->indexBy('idMenor')
            ->asArray()
            ->all();
    }

    public static function obtenerMenorPorId($idMenor){
        return self::find()
            ->select(['nombre','apellidos'])
            ->where(['idMenor'=>$idMenor])
            ->one();
    }
}