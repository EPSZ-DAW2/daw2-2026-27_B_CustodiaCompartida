<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Mensaje".
 *
 * @property int $idHilo
 * @property string|null $estado
 * @property string|null $fVisto
 * @property int $emisor
 * @property string|null $contenido
 * @property int $indice
 * @property string $fecha
 *
 * @property Usuario $emisor0
 * @property HiloComunicacion $idHilo0
 */
class Mensaje extends \yii\db\ActiveRecord
{
    const ESTADO_ENVIADO = 'enviado';
    const ESTADO_RECIBIDO = 'recibido';
    const ESTADO_VISTO = 'visto';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Mensaje';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fVisto', 'contenido'], 'default', 'value' => null],
            [['estado'], 'default', 'value' => self::ESTADO_ENVIADO],
            [['idHilo', 'emisor'], 'required'],
            [['idHilo', 'emisor', 'indice'], 'integer'],
            [['fVisto', 'fecha'], 'datetime', 'format' => 'php:Y-m-d H:i:s'],
            [['contenido'], 'string'],
            [['estado'], 'string', 'max' => 25],
            [['estado'], 'in', 'range' => [
                self::ESTADO_ENVIADO,
                self::ESTADO_RECIBIDO,
                self::ESTADO_VISTO,
            ]],
            [['idHilo', 'indice'], 'unique', 'targetAttribute' => ['idHilo', 'indice']],
            [['emisor'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::class, 'targetAttribute' => ['emisor' => 'idUsuario']],
            [['idHilo'], 'exist', 'skipOnError' => true, 'targetClass' => HiloComunicacion::class, 'targetAttribute' => ['idHilo' => 'idHilo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idHilo' => 'Hilo de Comunicación',
            'estado' => 'Estado',
            'fVisto' => 'Fecha de Lectura',
            'emisor' => 'Emisor',
            'contenido' => 'Mensaje',
            'indice' => 'Índice',
            'fecha' => 'Fecha de Envío',
        ];
    }

    /**
     * Gets query for [[Emisor0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmisor0()
    {
        return $this->hasOne(Usuario::class, ['idUsuario' => 'emisor']);
    }

    /**
     * Gets query for [[IdHilo0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdHilo0()
    {
        return $this->hasOne(HiloComunicacion::class, ['idHilo' => 'idHilo']);
    }

    public static function obtenerMensajes(int $idHilo, int $idUsuario){
        $mensajes=self::find()
            ->where(['idHilo'=>$idHilo])
            ->with('emisor0')
            ->orderBy(['indice'=>SORT_ASC, 'fecha'=>SORT_ASC])
            ->all();

            self::updateAll(
        ['estado' => self::ESTADO_VISTO,
        'fVisto' => date('Y-m-d H:i:s'),],
        [
            'and',
            ['idHilo' => $idHilo],
            ['<>', 'emisor', $idUsuario],
            ['fVisto' => null],
        ]
    );

    return $mensajes;
    }
}