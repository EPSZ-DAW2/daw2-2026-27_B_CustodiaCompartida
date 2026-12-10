<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Actividades".
 *
 * @property int $idEvento
 * @property string|null $tipo
 * @property string|null $fFin
 *
 * @property EventoCalendario $idEvento0
 */
class Actividad extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Actividades';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tipo', 'fFin'], 'default', 'value' => null],
            [['idEvento'], 'required'],
            [['idEvento'], 'integer'],
            [['fFin'], 'safe'],
            [['tipo'], 'string', 'max' => 25],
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
            'tipo' => 'Tipo',
            'fFin' => 'F Fin',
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
