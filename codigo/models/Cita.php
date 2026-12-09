<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Citas".
 *
 * @property int $idEvento
 * @property string|null $descripcion
 * @property string|null $lugar
 *
 * @property EventoCalendario $idEvento0
 */
class Cita extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Citas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descripcion', 'lugar'], 'default', 'value' => null],
            [['idEvento'], 'required'],
            [['idEvento'], 'integer'],
            [['descripcion'], 'string'],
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
            'descripcion' => 'Descripcion',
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
