<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\EventoCalendario;
use app\models\Menor;
use app\models\Organizador;
use app\models\Usuario;
use app\models\Vacaciones;
use app\models\Turno;
use app\models\Intercambio;
use app\models\Cita;
use app\models\Actividad;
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
                    'editar' => ['post'],
                    'eliminar' => ['post'],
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

    private function esProgenitor(?int $idCustodia): bool
    {
        return $idCustodia !== null && Organizador::rolEnAcuerdo((int) Yii::$app->user->id, $idCustodia) === 'progenitor';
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
        $vista = (string) $req->get('vista', 'mensual');
        $semana = (string) $req->get('semana', date('Y-m-d', strtotime('monday this week')));
        $idMenor = $req->get('idMenor');
        $tipo = $req->get('tipo');
        $idUsuarioFiltro = $req->get('idUsuario');

        $desde = $req->get('desde', sprintf('%04d-%02d-01', $anio, $mes));
        $hasta = $req->get('hasta', date('Y-m-t', strtotime($desde)));
        
        // si el usuario filtra manualmente por desde, mover la cuadrícula a ese mes y año
        if ($req->get('desde') && ($tsDesde = strtotime((string) $desde)) !== false) {
            $mes = (int) date('n', $tsDesde);
            $anio = (int) date('Y', $tsDesde);
        }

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
            ->andWhere(['usuario_custodia.rol' => 'progenitor'])
            ->all();

        return $this->render('//site/calendario', [
            'eventos' => $eventos,
            'pendientes' => $pendientes,
            'proximos' => $proximos,
            'menores' => $menores,
            'usuarios' => $usuarios,
            'idCustodia' => $idCustodia,
            'puedeEditar' => $this->esProgenitor($idCustodia),
            'mes' => $mes,
            'anio' => $anio,
            'vista' => $vista,
            'semana' => $semana,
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

        if (!$this->esProgenitor($idCustodia)) {
            Yii::$app->session->setFlash('error', 'Solo los progenitores del acuerdo pueden proponer eventos.');
            return $this->redirect(['index']);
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

        $fFin = !empty($post['fFin']) ? date('Y-m-d H:i:s', strtotime($post['fFin'])) : null;

        if ($model->save()) {
            switch ($model->tipo) {
                case EventoCalendario::TIPO_VACACIONES:
                    $detalle = new Vacaciones();
                    $detalle->idEvento = $model->idEvento;
                    $detalle->fFin = $fFin;
                    $detalle->lugar = trim((string) ($post['lugar_vacaciones'] ?? ''));
                    $detalle->save(false);
                    break;

                case EventoCalendario::TIPO_TURNO:
                    $detalle = new Turno();
                    $detalle->idEvento = $model->idEvento;
                    $detalle->fFin = $fFin;
                    $detalle->encargado = trim((string) ($post['encargado'] ?? ''));
                    $detalle->save(false);
                    break;

                case EventoCalendario::TIPO_INTERCAMBIO:
                    $detalle = new Intercambio();
                    $detalle->idEvento = $model->idEvento;
                    $detalle->receptor = trim((string) ($post['receptor'] ?? ''));
                    $detalle->lista = trim((string) ($post['lista'] ?? ''));
                    $detalle->save(false);
                    break;

                case EventoCalendario::TIPO_CITA:
                    $detalle = new Cita();
                    $detalle->idEvento = $model->idEvento;
                    $detalle->lugar = trim((string) ($post['lugar_cita'] ?? ''));
                    $detalle->descripcion = trim((string) ($post['descripcion_cita'] ?? ''));
                    $detalle->save(false);
                    break;

                case EventoCalendario::TIPO_ACTIVIDAD:
                    $detalle = new Actividad();
                    $detalle->idEvento = $model->idEvento;
                    $detalle->tipo = trim((string) ($post['tipo_actividad'] ?? ''));
                    $detalle->fFin = $fFin;
                    $detalle->save(false);
                    break;
            }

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

        if (!$this->esProgenitor($idCustodia)) {
            Yii::$app->session->setFlash('error', 'Solo los progenitores del acuerdo pueden aprobar o rechazar eventos.');
            return $this->redirect(['index']);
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

    /**
     * funcion para editar un evento existente (solo para su creador o si sigue en espera)
     */
    public function actionEditar(int $id): Response
    {
        $idCustodia = $this->getActiveCustodiaId();
        $model = EventoCalendario::findOne(['idEvento' => $id, 'idCustodia' => $idCustodia]);

        if (!$model) {
            throw new NotFoundHttpException('El evento solicitado no existe.');
        }

        if (!$this->esProgenitor($idCustodia)) {
            Yii::$app->session->setFlash('error', 'Solo los progenitores del acuerdo pueden editar eventos.');
            return $this->redirect(['index']);
        }

        if ((int) $model->idUsuario !== (int) Yii::$app->user->id) {
            Yii::$app->session->setFlash('warning', 'Solo puedes editar los eventos que tú has propuesto.');
            return $this->redirect(['index']);
        }

        $post = $this->request->post();
        $model->idMenor = (int) ($post['idMenor'] ?? $model->idMenor);

        if (!empty($post['fInicio'])) {
            $model->fInicio = date('Y-m-d H:i:s', strtotime($post['fInicio']));
        }

        // Si estaba aprobado y se modifica, vuelve a estado "espera" para que lo apruebe el otro progenitor
        $model->aprobacion = EventoCalendario::APROBACION_ESPERA;
        $model->fAprobacion = null;

        $fFin = !empty($post['fFin']) ? date('Y-m-d H:i:s', strtotime($post['fFin'])) : null;

        if ($model->save()) {
            switch ($model->tipo) {
                case EventoCalendario::TIPO_VACACIONES:
                    $detalle = Vacaciones::findOne($model->idEvento) ?? new Vacaciones(['idEvento' => $model->idEvento]);
                    $detalle->fFin = $fFin;
                    $detalle->lugar = trim((string) ($post['lugar_vacaciones'] ?? ''));
                    $detalle->save(false);
                    break;

                case EventoCalendario::TIPO_TURNO:
                    $detalle = Turno::findOne($model->idEvento) ?? new Turno(['idEvento' => $model->idEvento]);
                    $detalle->fFin = $fFin;
                    $detalle->encargado = trim((string) ($post['encargado'] ?? ''));
                    $detalle->save(false);
                    break;

                case EventoCalendario::TIPO_INTERCAMBIO:
                    $detalle = Intercambio::findOne($model->idEvento) ?? new Intercambio(['idEvento' => $model->idEvento]);
                    $detalle->receptor = trim((string) ($post['receptor'] ?? ''));
                    $detalle->lista = trim((string) ($post['lista'] ?? ''));
                    $detalle->save(false);
                    break;

                case EventoCalendario::TIPO_CITA:
                    $detalle = Cita::findOne($model->idEvento) ?? new Cita(['idEvento' => $model->idEvento]);
                    $detalle->lugar = trim((string) ($post['lugar_cita'] ?? ''));
                    $detalle->descripcion = trim((string) ($post['descripcion_cita'] ?? ''));
                    $detalle->save(false);
                    break;

                case EventoCalendario::TIPO_ACTIVIDAD:
                    $detalle = Actividad::findOne($model->idEvento) ?? new Actividad(['idEvento' => $model->idEvento]);
                    $detalle->tipo = trim((string) ($post['tipo_actividad'] ?? ''));
                    $detalle->fFin = $fFin;
                    $detalle->save(false);
                    break;
            }

            Yii::$app->session->setFlash('success', 'Evento actualizado y reenviado para aprobación.');
        } else {
            Yii::$app->session->setFlash('error', 'No se pudo actualizar el evento: ' . implode(' ', $model->getFirstErrors()));
        }

        return $this->redirect(['index']);
    }

    /**
     * funcion que elimina un evento propuesto por el usuario (actual)
     */
    public function actionEliminar(int $id): Response
    {
        $idCustodia = $this->getActiveCustodiaId();
        $evento = EventoCalendario::findOne(['idEvento' => $id, 'idCustodia' => $idCustodia]);

        if (!$evento) {
            throw new NotFoundHttpException('El evento solicitado no existe.');
        }

        if (!$this->esProgenitor($idCustodia)) {
            Yii::$app->session->setFlash('error', 'Solo los progenitores del acuerdo pueden eliminar eventos.');
            return $this->redirect(['index']);
        }

        if ((int) $evento->idUsuario !== (int) Yii::$app->user->id) {
            Yii::$app->session->setFlash('warning', 'Solo puedes eliminar los eventos que tú has propuesto.');
            return $this->redirect(['index']);
        }

        if ($evento->delete()) {
            Yii::$app->session->setFlash('success', 'Evento eliminado correctamente.');
        } else {
            Yii::$app->session->setFlash('error', 'No se pudo eliminar el evento.');
        }

        return $this->redirect(['index']);
    }
}