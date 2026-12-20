<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Mensaje;
use app\models\Menor;
use app\models\UsuarioCustodia;
use app\models\HiloComunicacion;



class MensajeController extends controller{

    public function obtenerHijosCustodia(){
        //ontenemos el id de custodia
        $idCustodia=Yii::$app->session->get('idCustodia');
        if($idCustodia!==null){
            return Menor::obtenerPorCustodias($idCustodia);
        }else{
            //en caso de que no tenga asociada ninguna custodia
            //buscamos las custodias que tiene y nos quedamos con la primera
            $idUsuario=Yii::$app->user->id;
            $idCustodia=UsuarioCustodia::obtenerCustodiasPorUsuario((int)$idUsuario);
            //si nos devuelve alguna custodia devolvemos los menores
            if($idCustodia){
                //guardamos y devolvemos los datos
                Yii::$app->session->set('idCustodia',(int)$idCustodia);
                return Menor::obtenerPorCustodias($idCustodia);
            }
        }
        
        //en caso de que no se encuentre usuario
        return [];
    }

    public function obtenerHilos($idMenor,$tema, $menor, $estado){
        $idCustodia=Yii::$app->session->get('idCustodia');
        $tema   = trim((string)$tema);
        $menor  = ($menor !== null && $menor !== '') ? (int)$menor : null;
        $estado = ($estado !== null && $estado !== '') ? (string)$estado : null;
        if($idCustodia!==null){
            return HiloComunicacion::obtenerHilos((int) $idCustodia,(int)$idMenor,$tema,$menor,$estado);
        }else{
            //en caso de que no este gusradado, cogemos el primero que exista 
            $idUsuario=Yii::$app->user->id;
            $idCustodia=UsuarioCustodia::obtenerCustodiasPorUsuario((int)$idUsuario);

            if($idCustodia){
                //guardamos y devolvemos los datos
                Yii::$app->session->set('idCustodia',(int)$idCustodia);
                return UsuarioCustodia::obtenerHilos((int) $idCustodia,(int)$idMenor,$tema,$menor,$estado);
            }
        }

        return [];
    }

    public function cargarMensajes(){
        //obtenemos idCustodia y el hilo que está en la uri
        $idHilo=Yii::$app->request->get('idHilo');
        $idCustodia=Yii::$app->session->get('idCustodia');
        $idUsuario=Yii::$app->user->id;
        //comprobamos si existe el hilo
        if(!$idHilo){
            return [];
        }

        //comprobamos que pertenezca la custodia en la que está 
        //el usuario al hilo
        if(!HiloComunicacion::perteneceUsuarioHilo($idHilo,$idCustodia)){
            return [];
        }

        //en caso de que si que pertenezca 
        return Mensaje::obtenerMensajes($idHilo,$idUsuario);
    }

    public function actionCerrar(){
        if(Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }
        //cogemos hilo 
        $idHilo=Yii::$app->request->get('idHilo');
        $hilo = HiloComunicacion::findOne($idHilo);

        if($hilo!==null) {
            $hilo->estado='inactivo'; 

            if($hilo->save(false)){
                Yii::$app->session->setFlash('success', 'Hilo cerrado correctamente.');
            }else{
                Yii::$app->session->setFlash('error', 'No se pudo cerrar el hilo.');
            }

            return $this->redirect(['mensaje/mensajes']);
        }
    }

    public function actionCrear(){
        //comprobamos que el usuario exista
        $idUsuario=Yii::$app->user->isGuest;

        if($idUsuario){
            return $this->redirect(['site/login']);
        }

        //recogemos los datos del formulario si existen
        if(Yii::$app->request->isPost){

            $hilo=new HiloComunicacion();
            $hilo->idCustodia=Yii::$app->session->get('idCustodia');
            $hilo->idUsuario=Yii::$app->user->id;

        
            if($hilo->load(Yii::$app->request->post()) && $hilo->save()){
                $mensaje = new Mensaje();
                $mensaje->contenido = Yii::$app->request->post('Mensaje')['contenido'] ?? '';
                $mensaje->idHilo = $hilo->idHilo;
                $mensaje->emisor = (int)Yii::$app->user->id;

                if($mensaje->save()){
                    Yii::$app->session->setFlash('success', 'Hilo creado correctamente.');
                }else{
                    Yii::$app->session->setFlash('error', 'Hilo creado, pero no se pudo guardar el primer mensaje.');
                }
            } else {
                Yii::$app->session->setFlash('error', 'No se pudo crear el hilo.');
            }
        }

        return $this->redirect(['mensaje/mensajes']);
    }

    public function actionEnviar(){
        //comprobamos que el usuario exista
        $idusuario=Yii::$app->user->isGuest;

        if($idusuario){
            return $this->redirect(['site/login']);
        }

        if(Yii::$app->request->isPost){
            $mensaje=New Mensaje();
            $mensaje->emisor=(int)Yii::$app->user->id;

            //metemos los datos pasado desde el formulario
            if(!$mensaje->load(Yii::$app->request->post()) || !$mensaje->save()){
                var_dump($mensaje->errors);
                die();
                Yii::$app->session->setFlash('error', 'No se pudo enviar el mensaje.');
            }
        }

        return $this->redirect(['mensaje/mensajes', 'idHilo' => $mensaje->idHilo]);
    }

    public function actionMensajes(){
        //comprobamos que el usuario exista
        $idUsuario=Yii::$app->user->isGuest;
        $idMenor=Yii::$app->session->get('idHijo');
        if($idUsuario){
            return $this->redirect(['site/login']);
        }
        
        //en caso de que esté cargamos los datos de la página 
        $hijos=$this->obtenerHijosCustodia();

        //cogemos los posibles filtros de la uri
        $tema=Yii::$app->request->get('tipo');
        $menor=Yii::$app->request->get('menor');
        $estado=Yii::$app->request->get('estado');
        $hilos=$this->obtenerHilos($idMenor,$tema,$menor,$estado);

        //cogemos los mensajes si se puede
        $mensajes=$this->cargarMensajes();
        //mandamos los datos cargados a la vista
        return $this->render('/site/mensajes', [
            'hijos'=>$hijos,
            'hilos'=>$hilos,
            'mensajes'=>$mensajes,
        ]);
    }
}