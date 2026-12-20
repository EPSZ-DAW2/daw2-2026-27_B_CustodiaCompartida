<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\ListaElemento;
use app\models\Menor;
use app\models\Organizador;
use DateTimeImmutable;
use DateTimeZone;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\Html;
use yii\web\Controller;
use yii\web\Response;

/**
 * Panel, Entregas, Listas, Acuerdos (crear y unirse con código), Menores y
 * responsables, Perfil y Ayuda/FAQ.
 *
 * Trabaja con el usuario conectado (`Yii::$app->user`) y con el acuerdo activo
 * guardado en la sesión (`idCustodia`), igual que el resto de controladores.
 * La Ayuda se puede abrir sin iniciar sesión.
 */
class PanelController extends Controller
{
    /** Acuerdo de custodia activo del usuario (se calcula en beforeAction). */
    private ?int $idCustodia = null;

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'actions' => ['ayuda'], 'roles' => ['?', '@']],
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['seleccionar' => ['post']],
            ],
        ];
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (!Yii::$app->user->isGuest) {
            $this->idCustodia = Organizador::custodiaActiva(
                (int) Yii::$app->user->id,
                Yii::$app->session->get('idCustodia'),
            );
            if ($this->idCustodia !== null) {
                Yii::$app->session->set('idCustodia', $this->idCustodia);
            }

            // Estas páginas necesitan un acuerdo: sin él se envía a crear uno o a unirse a uno.
            if ($this->idCustodia === null && in_array($action->id, ['index', 'entregas', 'listas', 'menores'], true)) {
                Yii::$app->session->setFlash('warning', 'Primero debes crear un acuerdo de custodia o unirte a uno.');
                $this->redirect(['panel/grupo']);

                return false;
            }
        }

        return true;
    }

    // ---------------------------------------------------------------------
    // Panel y entregas
    // ---------------------------------------------------------------------

    public function actionIndex(): string
    {
        $ahora = $this->ahora();
        $entregas = Organizador::entregas($this->idCustodia, $ahora);

        return $this->render('index', [
            'agreement' => Organizador::acuerdo($this->idCustodia),
            'agenda' => Organizador::agenda($this->idCustodia, $ahora),
            'nextDelivery' => Organizador::proximaEntrega($entregas, $ahora),
            'pendingCount' => Organizador::pendientesDeConfirmar($entregas),
            'today' => $ahora,
        ]);
    }

    public function actionEntregas(string $estado = 'todas'): string
    {
        $filtro = in_array($estado, ['pendiente', 'confirmada', 'realizada'], true) ? $estado : 'todas';
        $entregas = Organizador::entregas($this->idCustodia, $this->ahora());

        return $this->render('entregas', [
            'agreement' => Organizador::acuerdo($this->idCustodia),
            'deliveries' => Organizador::entregasPorEstado($entregas, $filtro),
            'filter' => $filtro,
        ]);
    }

    // ---------------------------------------------------------------------
    // Listas
    // ---------------------------------------------------------------------

    public function actionListas(): string|Response
    {
        if ($this->request->isPost) {
            $post = $this->request->post();
            $correcto = Organizador::operarLista(
                $this->idCustodia,
                (string) ($post['lista'] ?? ''),
                (string) ($post['operacion'] ?? ''),
                (int) ($post['id'] ?? 0),
                (string) ($post['nombre'] ?? ''),
            );

            if (!$correcto) {
                Yii::$app->session->setFlash('danger', 'No se pudo actualizar la lista. Revisa los datos e inténtalo de nuevo.');
            }

            return $this->redirect(['panel/listas']);
        }

        $agreement = Organizador::acuerdo($this->idCustodia);
        $agreement['lists'] = ListaElemento::obtenerPorCustodia($this->idCustodia);

        return $this->render('listas', ['agreement' => $agreement]);
    }

    // ---------------------------------------------------------------------
    // Acuerdos: crear, unirse con código y seleccionar
    // ---------------------------------------------------------------------

    public function actionGrupo(): string|Response
    {
        $idUsuario = (int) Yii::$app->user->id;

        if ($this->request->isPost) {
            $post = $this->request->post();

            if (($post['operacion'] ?? '') === 'crear') {
                [$id, $error] = Organizador::crearAcuerdo(
                    $idUsuario,
                    (string) ($post['porcentaje'] ?? ''),
                    ($post['cuenta'] ?? '') === '1',
                    (string) ($post['iban'] ?? ''),
                );
                $exito = 'Acuerdo creado y seleccionado. Comparte su código de invitación con el otro progenitor.';
            } else {
                [$id, $error] = Organizador::unirse(
                    $idUsuario,
                    (string) ($post['codigo'] ?? ''),
                    (string) ($post['rol'] ?? 'progenitor'),
                );
                $exito = 'Acuerdo seleccionado.';
            }

            if ($error !== null) {
                Yii::$app->session->setFlash('danger', Html::encode($error));

                return $this->redirect(['panel/grupo']);
            }

            Yii::$app->session->set('idCustodia', $id);
            Yii::$app->session->setFlash('success', $exito);

            return $this->redirect(['panel/index']);
        }

        return $this->render('grupo', [
            'agreements' => Organizador::acuerdosDelUsuario($idUsuario),
            'active' => $this->idCustodia,
        ]);
    }

    /** Selecciona uno de los acuerdos del usuario (el id debe pertenecer a un acuerdo suyo). */
    public function actionSeleccionar(): Response
    {
        $id = (int) $this->request->post('idCustodia', 0);

        if ($id > 0 && Organizador::rolEnAcuerdo((int) Yii::$app->user->id, $id) !== null) {
            Yii::$app->session->set('idCustodia', $id);
            Yii::$app->session->setFlash('success', 'Acuerdo seleccionado.');

            return $this->redirect(['panel/index']);
        }

        Yii::$app->session->setFlash('danger', 'No perteneces a ese acuerdo.');

        return $this->redirect(['panel/grupo']);
    }

    // ---------------------------------------------------------------------
    // Menores y responsables
    // ---------------------------------------------------------------------

    public function actionMenores(): string|Response
    {
        $idUsuario = (int) Yii::$app->user->id;
        // Solo los progenitores del acuerdo pueden crear o editar fichas.
        $puedeGestionar = Organizador::rolEnAcuerdo($idUsuario, $this->idCustodia) === 'progenitor';

        if ($this->request->isPost) {
            if (!$puedeGestionar) {
                Yii::$app->session->setFlash('danger', 'Solo los progenitores del acuerdo pueden cambiar las fichas.');

                return $this->redirect(['panel/menores']);
            }

            $post = $this->request->post();
            $tipo = (string) ($post['tipo'] ?? '');
            $id = (int) ($post['id'] ?? 0);

            if ($tipo === 'menor') {
                $error = Organizador::guardarMenor($this->idCustodia, $id, $post);
            } elseif ($tipo === 'responsable' && $id > 0) {
                $error = Organizador::guardarMiembro(
                    $this->idCustodia,
                    $id,
                    (string) ($post['permisos'] ?? ''),
                    (string) ($post['porcentaje'] ?? ''),
                );
            } elseif ($tipo === 'responsable') {
                $error = Organizador::anadirResponsable(
                    $this->idCustodia,
                    (string) ($post['email'] ?? ''),
                    (string) ($post['permisos'] ?? ''),
                );
            } else {
                $error = 'No se pudo guardar la ficha.';
            }

            if ($error === null) {
                Yii::$app->session->setFlash('success', 'Ficha guardada.');
            } else {
                Yii::$app->session->setFlash('danger', Html::encode($error));
            }

            return $this->redirect(['panel/menores']);
        }

        return $this->render('menores', [
            'agreement' => Organizador::acuerdo($this->idCustodia),
            'children' => Organizador::menores($this->idCustodia),
            'members' => Organizador::miembros($this->idCustodia),
            'canManage' => $puedeGestionar,
            'bloodGroups' => Menor::GRUPOS_SANGUINEOS,
        ]);
    }

    // ---------------------------------------------------------------------
    // Perfil
    // ---------------------------------------------------------------------

    public function actionPerfil(): string|Response
    {
        /** @var \app\models\Usuario $usuario */
        $usuario = Yii::$app->user->identity;
        $perfil = [
            'nombre' => (string) $usuario->nombre,
            'apellidos' => (string) $usuario->apellidos,
            'email' => (string) $usuario->email,
        ];
        $error = null;

        if ($this->request->isPost) {
            $post = $this->request->post();
            $error = Organizador::guardarPerfil((int) $usuario->idUsuario, $post);

            if ($error === null) {
                Yii::$app->session->setFlash('success', 'Perfil guardado.');

                return $this->redirect(['panel/perfil']);
            }

            foreach (array_keys($perfil) as $campo) {
                $perfil[$campo] = is_string($post[$campo] ?? null) ? (string) $post[$campo] : '';
            }
        }

        return $this->render('perfil', ['profile' => $perfil, 'error' => $error]);
    }

    // ---------------------------------------------------------------------
    // Ayuda/FAQ (pública)
    // ---------------------------------------------------------------------

    public function actionAyuda(): string
    {
        return $this->render('ayuda');
    }

    private function ahora(): DateTimeImmutable
    {
        return new DateTimeImmutable('now', new DateTimeZone(Yii::$app->timeZone));
    }
}
