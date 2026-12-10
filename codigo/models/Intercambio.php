<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Intercambio".
 *
 * @property int $idEvento
 * @property string|null $receptor
 * @property string|null $lista
 *
 * @property EventoCalendario $idEvento0
 */
class Intercambio extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Intercambio';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['receptor', 'lista'], 'default', 'value' => null],
            [['idEvento'], 'required'],
            [['idEvento'], 'integer'],
            [['lista'], 'string'],
            [['receptor'], 'string', 'max' => 100],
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
            'receptor' => 'Receptor',
            'lista' => 'Lista',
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
