<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Consejo".
 *
 * @property int $idConsejo
 * @property string|null $texto
 * @property string|null $imagen
 */
class Consejo extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Consejo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['texto', 'imagen'], 'default', 'value' => null],
            [['texto'], 'string'],
            [['imagen'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idConsejo' => 'Id Consejo',
            'texto' => 'Texto',
            'imagen' => 'Imagen',
        ];
    }

}
