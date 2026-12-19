<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Menor;
use app\models\UsuarioCustodia;
use app\models\AcuerdoCustodia;


class MenorController extends Controller{

    public function actionCrear(){
        //comprobamos la session
        if(Yii::$app->user->isGuest){
            //redirigimos para que inicie sesion
            return $this->redirect(['site/login']);
        }

        //comprobamos y obtenemos los datos del formulario
        if(Yii::$app->request->isPost){
            $request=Yii::$app->request;

            //instanciamos al menor
            $menor=new Menor();
            $menor->nombre=$request->post('nombre');
            $menor->apellidos=$request->post('apellidos');
            $menor->fNacimiento=$request->post('fNacimiento');
            $menor->gSanguineo=$request->post('gSanguineo');
            $menor->espMedicas=$request->post('espMedicas');
            $menor->dEscolares=$request->post('datosEscolares');
            $menor->cntEmergencia=$request->post('contactosEmergencia');

            //asociamos la custodia que está viendo el usuario
            $menor->idCustodia=(int) Yii::$app->session->get('idCustodia');

            //realizamos la insercción 
            if($menor->save()){
                //mensaje de éxito
                Yii::$app->session->setFlash('success', 'Ficha del menor guardada correctamente.');
            }else{
                Yii::$app->session->setFlash('error', 'No se pudo guardar la ficha del menor.');
            }

            return $this->redirect(['/menor/menores']);
        }
    }

    public function obtenerResponsables(){
        //comprobamos la session
        if(Yii::$app->user->isGuest){
            //redirigimos para que inicie sesion
            return $this->redirect(['site/login']);
        }

        $idCustodia=Yii::$app->session->get('idCustodia');
        $idUsuario=Yii::$app->user->id;

        if($idCustodia===null){
            //en caso de que no haya custodia seleccionada
            $idCustodia=UsuarioCustodia::obtenerCustodiasPorUsuario((int)$idUsuario);
        }

        //devolvemos los datos de los responsables de la custodia
        return UsuarioCustodia::responsablesCustodia((int)$idCustodia);
    }

    public function obtenerDatosCustodia(){
        //comprobamos la session
        if(Yii::$app->user->isGuest){
            //redirigimos para que inicie sesion
            return $this->redirect(['site/login']);
        }

        $idCustodia=Yii::$app->session->get('idCustodia');
        $idUsuario=Yii::$app->user->id;

        if($idCustodia===null){
            //en caso de que no haya custodia seleccionada
            $idCustodia=UsuarioCustodia::obtenerCustodiasPorUsuario((int)$idUsuario);
        }

        //obtenemos los datos de la custodia
        $datos=AcuerdoCustodia::obtenerDatosCustodia((int)$idUsuario,(int)$idCustodia);

        //mandamos a la vista lo que nos haya devuelto 
        return $datos;
    }
    

    /**
     * actionObtenerMenores, obtiene la información de los menores
     * asociados al usuario
     *
     * @return $menores, hasmap vacío en caso de que no se tenga ningun
     * menor a cargo o un array de clave=>idMenor valor=>[datos del menor]
     */
    public function ObtenerMenores(){
        //comprobamos la session
        if(Yii::$app->user->isGuest){
            //redirigimos para que inicie sesion
            return $this->redirect(['site/login']);
        }
        $menores=[];
        //cogemos los menores de la custodia elegida
        $idCustodia=Yii::$app->session->get('idCustodia');
        //en caso de que no se haya seleccionado ninguna custodia
        //mostramos la primera que tenga
        if($idCustodia===null){
           $idUsuario=Yii::$app->user->id;
           $idCustodia=UsuarioCustodia::obtenerCustodiasPorUsuario((int)$idUsuario);
        }
        $menores=Menor::obtenerPorCustodias((int)$idCustodia);
        return $menores;
    }

    public function actionMenores(){
        $menores=$this->ObtenerMenores();
        $datosAcuerdo=$this->obtenerDatosCustodia();
        $responsables=$this->obtenerResponsables();

        return $this->render('/site/menores',[
            'menores'=>$menores,
            'datosAcuerdo'=>$datosAcuerdo,
            'responsables'=>$responsables,
        ]);
    }
}
