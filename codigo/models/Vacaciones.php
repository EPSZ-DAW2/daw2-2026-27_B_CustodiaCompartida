<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Vacaciones".
 *
 * @property int $idEvento
 * @property string|null $fFin
 * @property string|null $lugar
 *
 * @property EventoCalendario $idEvento0
 */
class Vacaciones extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Vacaciones';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fFin', 'lugar'], 'default', 'value' => null],
            [['idEvento'], 'required'],
            [['idEvento'], 'integer'],
            [['fFin'], 'safe'],
            [['lugar'], 'string', 'max' => 255],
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
            'lugar' => 'Lugar',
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
