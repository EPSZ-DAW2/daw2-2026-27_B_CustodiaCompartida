<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Turnos".
 *
 * @property int $idEvento
 * @property string|null $fFin
 * @property string|null $encargado
 *
 * @property EventoCalendario $idEvento0
 */
class Turno extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Turnos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fFin', 'encargado'], 'default', 'value' => null],
            [['idEvento'], 'required'],
            [['idEvento'], 'integer'],
            [['fFin'], 'safe'],
            [['encargado'], 'string', 'max' => 255],
            [['idEvento'], 'unique'],
            [['idEvento'], 'exist', 'skipOnError' => true, 'targetClass' => EventoCalendario::class, 'targetAttribute' => ['idEvento' => 'idEvento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idEvento' => 'Id Evento',
            'fFin' => 'F Fin',
            'encargado' => 'Encargado',
        ];
    }

    /**
     * Gets query for [[IdEvento0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdEvento0()
    {
        return $this->hasOne(EventoCalendario::class, ['idEvento' => 'idEvento']);
    }

}
