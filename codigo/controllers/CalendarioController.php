<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\EventoCalendario;
use app\models\Menor;
use app\models\Usuario;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class CalendarioController extends Controller
{
    /**
     * {@inheritdoc}
     */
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
                    'crear' => ['post'],
                    'responder' => ['post'],
                ],
            ],
        ];
    }

    /**
     * función para obtener el idCustodia activo de la sesión o el primero del usuario logueado
     */
    private function getActiveCustodiaId(): ?int
    {
        $idCustodia = Yii::$app->session->get('idCustodia');
        if ($idCustodia !== null) {
            return (int) $idCustodia;
        }

        /** @var Usuario|null $user */
        $user = Yii::$app->user->identity;
        if ($user && !empty($user->idCustodias)) {
            $firstId = (int) $user->idCustodias[0]->idCustodia;
            Yii::$app->session->set('idCustodia', $firstId);
            return $firstId;
        }

        return null;
    }

    /**
     * vista principal del calendario (mensual, semanal, diaria, pendientes y proximos)
     */
    public function actionIndex(): string|Response
    {
        $idCustodia = $this->getActiveCustodiaId();

        if ($idCustodia === null) {
            Yii::$app->session->setFlash('warning', 'Primero debes crear o unirte a un acuerdo de custodia.');
            return $this->redirect(['site/grupo']);
        }

        $req = $this->request;
        $mes = (int) $req->get('mes', date('n'));
        $anio = (int) $req->get('anio', date('Y'));
        $idMenor = $req->get('idMenor');
        $tipo = $req->get('tipo');
        $idUsuarioFiltro = $req->get('idUsuario');

        $desde = $req->get('desde', sprintf('%04d-%02d-01', $anio, $mes));
        $hasta = $req->get('hasta', date('Y-m-t', strtotime($desde)));

        // Consulta base de eventos del acuerdo (excluyendo los denegados)
        $query = EventoCalendario::find()
            ->with(['menor', 'usuario', 'turno', 'intercambio', 'vacaciones', 'cita', 'actividad'])
            ->where(['idCustodia' => $idCustodia])
            ->andWhere(['!=', 'aprobacion', EventoCalendario::APROBACION_DENEGADO])
            ->andWhere(['between', 'fInicio', $desde . ' 00:00:00', $hasta . ' 23:59:59'])
            ->orderBy(['fInicio' => SORT_ASC]);

        if (!empty($idMenor)) {
            $query->andWhere(['idMenor' => (int) $idMenor]);
        }
        if (!empty($tipo)) {
            $query->andWhere(['tipo' => $tipo]);
        }
        if (!empty($idUsuarioFiltro)) {
            $query->andWhere(['idUsuario' => (int) $idUsuarioFiltro]);
        }

        $eventos = $query->all();

        // propuestas pendientes de aprobación
        $pendientes = EventoCalendario::find()
            ->with(['menor', 'usuario'])
            ->where([
                'idCustodia' => $idCustodia,
                'aprobacion' => EventoCalendario::APROBACION_ESPERA,
            ])
            ->orderBy(['fInicio' => SORT_ASC])
            ->all();

        // próximos eventos aprobados a partir de hoy
        $proximos = EventoCalendario::find()
            ->with(['menor', 'usuario'])
            ->where(['idCustodia' => $idCustodia])
            ->andWhere(['aprobacion' => EventoCalendario::APROBACION_APROBADO])
            ->andWhere(['>=', 'fInicio', date('Y-m-d H:i:s')])
            ->orderBy(['fInicio' => SORT_ASC])
            ->limit(5)
            ->all();

        // listas para los select
        $menores = Menor::find()->where(['idCustodia' => $idCustodia])->all();
        $usuarios = Usuario::find()
            ->innerJoin('usuario_custodia', 'usuario_custodia.idUsuario = usuario.idUsuario')
            ->where(['usuario_custodia.idCustodia' => $idCustodia])
            ->all();

        return $this->render('//site/calendario', [
            'eventos' => $eventos,
            'pendientes' => $pendientes,
            'proximos' => $proximos,
            'menores' => $menores,
            'usuarios' => $usuarios,
            'idCustodia' => $idCustodia,
            'mes' => $mes,
            'anio' => $anio,
            'filtros' => [
                'idMenor' => $idMenor,
                'tipo' => $tipo,
                'desde' => $desde,
                'hasta' => $hasta,
                'idUsuario' => $idUsuarioFiltro,
            ],
        ]);
    }

    /**
     * funcon para crear una nueva propuesta de evento en estado "espera".
     */
    public function actionCrear(): Response
    {
        $idCustodia = $this->getActiveCustodiaId();
        if ($idCustodia === null) {
            return $this->redirect(['site/grupo']);
        }

        $model = new EventoCalendario();
        $model->idCustodia = $idCustodia;
        $model->idUsuario = (int) Yii::$app->user->id;
        $model->aprobacion = EventoCalendario::APROBACION_ESPERA;
        $model->fCreacion = date('Y-m-d H:i:s');

        $post = $this->request->post();
        $model->tipo = $post['tipo'] ?? '';
        $model->idMenor = (int) ($post['idMenor'] ?? 0);

        if (!empty($post['fInicio'])) {
            $model->fInicio = date('Y-m-d H:i:s', strtotime($post['fInicio']));
        }

        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Propuesta de evento enviada correctamente.');
        } else {
            Yii::$app->session->setFlash('error', 'No se pudo guardar el evento: ' . implode(' ', $model->getFirstErrors()));
        }

        return $this->redirect(['index']);
    }

    /**
     * funcion para aprobar o rechazar una propuesta pendiente
     */
    public function actionResponder(int $id, string $accion): Response
    {
        $idCustodia = $this->getActiveCustodiaId();
        $evento = EventoCalendario::findOne(['idEvento' => $id, 'idCustodia' => $idCustodia]);

        if (!$evento) {
            throw new NotFoundHttpException('El evento solicitado no existe.');
        }

        // el mismo usuario que propuso el evento no debe poder aprobarlo o rechazarlo
        if ((int) $evento->idUsuario === (int) Yii::$app->user->id) {
            Yii::$app->session->setFlash('warning', 'No puedes aprobar ni rechazar tu propia propuesta. Debe hacerlo el otro progenitor.');
            return $this->redirect(['index']);
        }

        if ($accion === 'aprobar') {
            $evento->aprobacion = EventoCalendario::APROBACION_APROBADO;
            $evento->fAprobacion = date('Y-m-d H:i:s');
            Yii::$app->session->setFlash('success', 'Propuesta aprobada.');
        } elseif ($accion === 'denegar') {
            $evento->aprobacion = EventoCalendario::APROBACION_DENEGADO;
            $evento->fAprobacion = date('Y-m-d H:i:s');
            Yii::$app->session->setFlash('info', 'Propuesta rechazada.');
        }

        $evento->save(false);

        return $this->redirect(['index']);
    }

}