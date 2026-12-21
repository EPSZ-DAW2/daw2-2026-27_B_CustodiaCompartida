<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\Consejo;
use app\models\ContactForm;
use app\models\LoginForm;
use app\models\Usuario;
use app\models\UsuarioCustodia;
use yii\base\Security; 
/*Se usará el hasheo de contraseñas mediante Bcrypt, que implementa Yii para gestionar las credenciales*/
use yii\captcha\CaptchaAction;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'grupo'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $consejos = Consejo::find()->select('texto')->where(['not', ['texto' => null]])->column();
        shuffle($consejos);

        return $this->render('index', ['consejos' => $consejos]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['site/grupo']);
        }

        $model = new LoginForm($this->security);

        if ($model->load($this->request->post()) && $model->login()) {
            return $this->redirect(['site/grupo']);
        }

        $model->password = '';

        return $this->render('login', ['model' => $model]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Registrarse.
     *
     * @return Response|string
     */

    public function actionRegistro(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['site/grupo']);
        }

        $model = new Usuario();

        if ($model->load($this->request->post())) {
            $model->rol = Usuario::ROL_PROGENITOR;
            $model->activo = 1;
            $model->intentos = 0;

            if (!empty($model->password1)) {
                $model->setPassword($model->password1);
            }

            if ($model->save()) {
                Yii::$app->user->login($model, 3600 * 24 * 30);
                Yii::$app->session->setFlash('success', '¡Cuenta creada correctamente!');
                return $this->redirect(['site/grupo']);
            }
        }

        $model->password1 = '';
        $model->password2 = '';

        return $this->render('registro', ['model' => $model]);
    }



    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    
    public function actionContact(): Response|string
    {
        $model = new ContactForm();

        $contact = $model->load($this->request->post()) && $model->contact(
            $this->mailer,
            Yii::$app->params['adminEmail'],
            Yii::$app->params['senderEmail'],
            Yii::$app->params['senderName'],
        );

        if ($contact) {
            Yii::$app->session->setFlash(
                'success',
                'Gracias por contactar con nosotros. Te responderemos lo antes posible.',
            );

            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    public function actionContacto(): Response|string
    {
        $model = new ContactForm();

        $contact = $model->load($this->request->post()) && $model->contact(
            $this->mailer,
            Yii::$app->params['adminEmail'],
            Yii::$app->params['senderEmail'],
            Yii::$app->params['senderName'],
        );

        if ($contact) {
            Yii::$app->session->setFlash(
                'success',
                'Gracias por contactar con nosotros. Te responderemos lo antes posible.',
            );

            return $this->refresh();
        }

        return $this->render('contacto', ['model' => $model]);
    }

    public function actionCambiarAcuerdo(){
        //obtenemos la opcion del cuestionario
        $idCustodia=Yii::$app->request->post('idCustodia');

        if(!Yii::$app->user->isGuest && UsuarioCustodia::esMiembro((int)$idCustodia, (int)Yii::$app->user->id)){
            //en caso de que exista guardamos en sesion
            Yii::$app->session->set('idCustodia',(int)$idCustodia);
        } else {
            Yii::$app->session->setFlash('error', 'No tienes permiso para acceder a este acuerdo.');
        }

        //redirigimos a la misma página
        return $this->redirect(Yii::$app->request->referrer ?: ['panel/index']);
    }

    public function actionCambiarHijoMensaje(){
        $idHijo=Yii::$app->request->post('idHijo');

        if($idHijo!==null){
            Yii::$app->session->set('idHijo',(int)$idHijo);
        }else{
            Yii::$app->session->set('idHijo',(int)0);
        }
        
        return $this->redirect(Yii::$app->request->referrer ?: ['menor/obtener-menores']);
    }

    public function actionGrupo(): Response
    {
        return $this->redirect(['acuerdo-custodia/index']);
    }

    /**
     * Página pública: Funcionalidades.
     */
    public function actionFuncionalidades(): string
    {
        return $this->render('funcionalidades');
    }

    /**
     * Página pública: Seguridad y Privacidad.
     */
    public function actionSeguridad(): string
    {
        return $this->render('seguridad');
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }

    public function actionMensajes(): string
    {
        return $this->render('mensajes');
    }
}
