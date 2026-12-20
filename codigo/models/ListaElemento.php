<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Lista_Elemento".
 *
 * @property int $idElemento
 * @property int $idCustodia
 * @property string $lista
 * @property string $nombre
 * @property int $completado
 * @property string $fCreacion
 *
 * @property AcuerdoCustodia $idCustodia0
 */
class ListaElemento extends \yii\db\ActiveRecord
{
    const LISTA_COLEGIO = 'colegio';
    const LISTA_ENTREGA = 'entrega';

    /** Listas que tiene cada acuerdo, con el título que se muestra. */
    const LISTAS = [
        self::LISTA_COLEGIO => 'Material escolar',
        self::LISTA_ENTREGA => 'Bolsa para la entrega',
    ];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Lista_Elemento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['completado'], 'default', 'value' => 0],
            [['idCustodia', 'lista', 'nombre'], 'required'],
            [['idCustodia'], 'integer'],
            [['completado'], 'boolean'],
            [['nombre'], 'trim'],
            [['nombre'], 'string', 'max' => 100],
            [['lista'], 'in', 'range' => array_keys(self::LISTAS)],
            [['idCustodia'], 'exist', 'skipOnError' => true, 'targetClass' => AcuerdoCustodia::class, 'targetAttribute' => ['idCustodia' => 'idCustodia']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idElemento' => 'Id Elemento',
            'idCustodia' => 'Acuerdo de Custodia',
            'lista' => 'Lista',
            'nombre' => 'Nombre',
            'completado' => 'Completado',
            'fCreacion' => 'Fecha de Creación',
        ];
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

    /**
     * Elementos de las listas de un acuerdo, agrupados por lista.
     *
     * @return array<string, array<int, array{name: string, done: bool}>>
     *         lista => [idElemento => ['name' => ..., 'done' => ...]]
     */
    public static function obtenerPorCustodia(int $idCustodia): array
    {
        $listas = array_fill_keys(array_keys(self::LISTAS), []);

        $filas = self::find()
            ->where(['idCustodia' => $idCustodia])
            ->orderBy(['idElemento' => SORT_ASC])
            ->asArray()
            ->all();

        foreach ($filas as $fila) {
            if (isset($listas[$fila['lista']])) {
                $listas[$fila['lista']][(int) $fila['idElemento']] = [
                    'name' => $fila['nombre'],
                    'done' => (bool) $fila['completado'],
                ];
            }
        }

        return $listas;
    }
}
