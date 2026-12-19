<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\AcuerdoCustodia;
use app\models\CrearAcuerdoForm;
use app\models\UnirseAcuerdoForm;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;


class AcuerdoCustodiaController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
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
                    'crear' => ['POST'],
                    'unirse' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->mostrar(new CrearAcuerdoForm(), new UnirseAcuerdoForm());
    }

    public function actionCrear(): Response|string
    {
        $crear = new CrearAcuerdoForm();

        if($crear->load($this->request->post())) {
            $acuerdo = $crear->crear((int) Yii::$app->user->id);
            
            if($acuerdo !== null) {
                return $this->entrar($acuerdo, 'Acuerdo creado. Comparte este código: ' . $acuerdo->codInvitacion);
            }
        }

        return $this->mostrar($crear, new UnirseAcuerdoForm());
    }

    public function actionUnirse(): Response|string
    {
        $unirse = new UnirseAcuerdoForm();

        if($unirse->load($this->request->post())) {
            $acuerdo = $unirse->unirse((int) Yii::$app->user->id);

            if($acuerdo !== null) {
                return $this->entrar($acuerdo, 'Te has unido al acuerdo con éxito.');
            }
        }

        return $this->mostrar(new CrearAcuerdoForm(), $unirse);
    }

    private function mostrar(CrearAcuerdoForm $crear, UnirseAcuerdoForm $unirse): string
    {
        return $this->render('/site/grupo', [
            'crear' => $crear,
            'unirse' => $unirse,
        ]);
    }

    private function entrar(AcuerdoCustodia $acuerdo, string $mensaje): Response
    {
        Yii::$app->session->set('idCustodia', (int) $acuerdo->idCustodia);
        Yii::$app->session->setFlash('success', $mensaje);

        return $this->redirect(['/menor/menores']);
    }
}