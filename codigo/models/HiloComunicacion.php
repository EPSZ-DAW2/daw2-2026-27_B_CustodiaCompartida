<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Hilo_Comunicacion".
 *
 * @property int $idHilo
 * @property int $idCustodia
 * @property int $idUsuario
 * @property string|null $tipo
 * @property int $menor 1 está el menor en el hilo 0 no
 * @property string|null $estado
 *
 * @property AcuerdoCustodia $custodia
 * @property Usuario $usuario
 * @property Mensaje[] $mensajes
 */
class HiloComunicacion extends \yii\db\ActiveRecord
{
    const ESTADO_ACTIVO = 'activo';
    const ESTADO_INACTIVO = 'inactivo';

    const TIPO_GENERAL = 'general';
    const TIPO_GASTOS = 'gastos';
    const TIPO_CALENDARIO = 'calendario';
    const TIPO_MEDICO = 'salud';
    const TIPO_ESCOLAR = 'educacion';
    const TIPO_ACTIVIDADES = 'actividades';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Hilo_Comunicacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tipo'], 'default', 'value' => null],
            [['menor'], 'default', 'value' => 0],
            [['estado'], 'default', 'value' => self::ESTADO_ACTIVO],
            [['idCustodia', 'idUsuario','idMenor'], 'required'],
            [['idCustodia', 'idUsuario','idMenor'], 'integer'],
            [['menor'], 'boolean'],
            [['tipo', 'estado'], 'string', 'max' => 25],
            [['estado'], 'in', 'range' => [
                self::ESTADO_ACTIVO,
                self::ESTADO_INACTIVO,
            ]],
            [['tipo'], 'in', 'range' => [
                self::TIPO_GENERAL,
                self::TIPO_GASTOS,
                self::TIPO_CALENDARIO,
                self::TIPO_MEDICO,
                self::TIPO_ESCOLAR,
                self::TIPO_ACTIVIDADES,
            ]],
            [['idCustodia'], 'exist', 'skipOnError' => true, 'targetClass' => AcuerdoCustodia::class, 'targetAttribute' => ['idCustodia' => 'idCustodia']],
            [['idUsuario'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::class, 'targetAttribute' => ['idUsuario' => 'idUsuario']],
            [['idMenor'], 'exist', 'skipOnError' => true, 'targetClass' => Menor::class, 'targetAttribute' => ['idMenor' => 'idMenor']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idHilo' => 'Id Hilo',
            'idCustodia' => 'Acuerdo de Custodia',
            'idUsuario' => 'Creado por',
            'tipo' => 'Temática / Tipo',
            'menor' => 'Participa el menor',
            'estado' => 'Estado',
        ];
    }

    /**
     * Gets query for [[Custodia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustodia()
    {
        return $this->hasOne(AcuerdoCustodia::class, ['idCustodia' => 'idCustodia']);
    }

    /**
     * Gets query for [[Usuario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsuario()
    {
        return $this->hasOne(Usuario::class, ['idUsuario' => 'idUsuario']);
    }

    /**
     * Gets query for [[Mensajes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMensajes()
    {
        return $this->hasMany(Mensaje::class, ['idHilo' => 'idHilo']);
    }

    public function getUltimoMensaje()
    {
        return $this->hasOne(Mensaje::class, ['idHilo' => 'idHilo'])
            ->orderBy(['indice' => SORT_DESC, 'fecha' => SORT_DESC]);
    }

    public static function obtenerHilos(
        int $idCustodia, 
        int $idMenor,
        string $tema='', 
        ?int $menor=null, 
        ?string $estado=null){
        //comprobamos la custodia
        if(!$idCustodia){
            return [];
        }

        //en funcion de los filtros vamos creadon la consulta
        if($idMenor==0){
            //si están seleccionados todos los menores
            // no filtramos por menor 
            $query=self::find()
            ->select(['idHilo','tipo','estado','menor','idUsuario'])
            ->where(['idCustodia'=>$idCustodia]);
        }else{
            $query=self::find()
            ->select(['idHilo','tipo','estado','menor','idUsuario'])
            ->where(['idCustodia'=>$idCustodia,
                     'idMenor'=>$idMenor]);
        }

        if($tema!==''){
            $query->andWhere(['like','tipo',$tema]);
        }

        if($menor!==null){
            $query->andWhere(['menor'=>$menor]);
        }

        if($estado!==null && $estado!==''){
            $query->andWhere(['estado'=>$estado]);
        }

        return $query
            ->with('ultimoMensaje')
            ->indexBy('idHilo')
            ->all();
    }

    public static function perteneceUsuarioHilo($idHilo, $idCustodia){
        $resultado=self::find()
            ->select(['idCustodia'])
            ->where(['idHilo'=>$idHilo])
            ->scalar();

        if((int)$resultado===$idCustodia){
            return true;
        }

        return false;
    }
}