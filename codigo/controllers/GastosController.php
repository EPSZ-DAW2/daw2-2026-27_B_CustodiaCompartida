<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\GastoCompartido;
use app\models\GestorGastos;
use Yii;
use yii\data\Pagination;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\Html;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * Gastos y movimientos del acuerdo activo: registro con recibo, validación o disputa
 * (con motivo) por el otro progenitor, liquidación, reembolso automático y cuenta conjunta.
 *
 * Usa el acuerdo activo guardado en la sesión (`idCustodia`), igual que el resto de
 * controladores. Los responsables del acuerdo pueden consultar pero no escribir.
 */
class GastosController extends Controller
{
    private ?int $idCustodia = null;
    private bool $esProgenitor = false;

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'crear' => ['post'],
                    'aprobar' => ['post'],
                    'disputar' => ['post'],
                    'liquidar' => ['post'],
                    'eliminar' => ['post'],
                ],
            ],
        ];
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $idUsuario = (int) Yii::$app->user->id;
        $this->idCustodia = GestorGastos::custodiaActiva($idUsuario, Yii::$app->session->get('idCustodia'));
        if ($this->idCustodia === null) {
            Yii::$app->session->setFlash('warning', 'Primero debes crear o unirte a un acuerdo de custodia.');
            $this->redirect(['site/grupo']);

            return false;
        }
        Yii::$app->session->set('idCustodia', $this->idCustodia);
        $this->esProgenitor = GestorGastos::esProgenitor($idUsuario, $this->idCustodia);

        return true;
    }

    // ---------------------------------------------------------------------
    // Listado, resumen y reembolso
    // ---------------------------------------------------------------------

    public function actionIndex(): string
    {
        return $this->render('index', $this->datosIndex($this->modeloNuevo(), false));
    }

    /**
     * Datos de la página principal.
     *
     * @return array<string, mixed>
     */
    private function datosIndex(GastoCompartido $nuevo, bool $abrirFormulario): array
    {
        $filtros = GestorGastos::filtros($this->request->get());
        $consulta = GestorGastos::consulta($this->idCustodia, $filtros);
        // Ruta y parámetros fijos: los enlaces de página funcionan también tras un POST con errores.
        $params = array_filter($filtros, static fn (string $v): bool => $v !== '');
        $pagina = $this->request->get('page');
        if (is_scalar($pagina)) {
            $params['page'] = $pagina;
        }
        $paginacion = new Pagination([
            'totalCount' => (int) (clone $consulta)->count(),
            'pageSize' => 12,
            'route' => 'gastos/index',
            'params' => $params,
        ]);
        $movimientos = $consulta->offset($paginacion->offset)->limit($paginacion->limit)->all();

        $progenitores = GestorGastos::progenitores($this->idCustodia);
        $cuenta = GestorGastos::cuenta($this->idCustodia);

        return [
            'movimientos' => $movimientos,
            'paginacion' => $paginacion,
            'filtros' => $filtros,
            'filtrosActivos' => array_filter($filtros, static fn (string $v): bool => $v !== '') !== [],
            'progenitores' => $progenitores,
            'cuenta' => $cuenta,
            'saldoCuenta' => $cuenta['activa'] ? GestorGastos::saldoCuenta($this->idCustodia) : null,
            'reembolso' => GestorGastos::reembolso($this->idCustodia),
            'resumen' => GestorGastos::resumen($this->idCustodia),
            'esProgenitor' => $this->esProgenitor,
            'idUsuario' => (int) Yii::$app->user->id,
            'nuevo' => $nuevo,
            'abrirFormulario' => $abrirFormulario,
        ];
    }

    private function modeloNuevo(): GastoCompartido
    {
        $m = new GastoCompartido(['scenario' => GastoCompartido::SCENARIO_GUARDAR]);
        $m->fecha = date('Y-m-d');
        $m->tipo = GastoCompartido::TIPO_INDIVIDUAL;

        return $m;
    }

    // ---------------------------------------------------------------------
    // Registro, edición y borrado
    // ---------------------------------------------------------------------

    public function actionCrear(): string|Response
    {
        [$modelo, $guardado] = GestorGastos::crear(
            $this->idCustodia,
            (int) Yii::$app->user->id,
            $this->request->post(),
            UploadedFile::getInstanceByName('archivo'),
        );

        if ($guardado) {
            Yii::$app->session->setFlash('success', 'Movimiento registrado. Queda pendiente de que lo revise el otro progenitor.');

            return $this->redirect(['gastos/index']);
        }

        // Con errores se vuelve a mostrar el formulario con lo escrito y los avisos.
        return $this->render('index', $this->datosIndex($modelo, true));
    }

    public function actionEditar(int $id): string|Response
    {
        $idUsuario = (int) Yii::$app->user->id;
        $modelo = GestorGastos::buscar($this->idCustodia, $id);
        if ($modelo === null) {
            throw new NotFoundHttpException('El movimiento solicitado no existe.');
        }

        if ($this->request->isPost) {
            [$editado, $guardado, $error] = GestorGastos::editar(
                $this->idCustodia,
                $idUsuario,
                $id,
                $this->request->post(),
                UploadedFile::getInstanceByName('archivo'),
            );
            if ($guardado) {
                Yii::$app->session->setFlash('success', 'Movimiento actualizado y enviado de nuevo a revisión.');

                return $this->redirect(['gastos/index']);
            }
            if ($error !== null) {
                Yii::$app->session->setFlash('danger', Html::encode($error));

                return $this->redirect(['gastos/index']);
            }
            $modelo = $editado ?? $modelo;
        } elseif ((int) $modelo->idUsuario !== $idUsuario || !$modelo->esEditable() || !$this->esProgenitor) {
            Yii::$app->session->setFlash('danger', 'Solo puedes editar tus movimientos pendientes o disputados.');

            return $this->redirect(['gastos/index']);
        }

        $modelo->scenario = GastoCompartido::SCENARIO_GUARDAR;

        return $this->render('editar', [
            'modelo' => $modelo,
            'cuenta' => GestorGastos::cuenta($this->idCustodia),
        ]);
    }

    public function actionEliminar(): Response
    {
        $error = GestorGastos::eliminar($this->idCustodia, (int) Yii::$app->user->id, (int) $this->request->post('id', 0));
        $this->avisar($error, 'Movimiento eliminado.');

        return $this->redirect(['gastos/index']);
    }

    // ---------------------------------------------------------------------
    // Validación, disputa y liquidación
    // ---------------------------------------------------------------------

    public function actionAprobar(): Response
    {
        $error = GestorGastos::aprobar($this->idCustodia, (int) Yii::$app->user->id, (int) $this->request->post('id', 0));
        $this->avisar($error, 'Movimiento aprobado.');

        return $this->redirect(['gastos/index']);
    }

    public function actionDisputar(): Response
    {
        $error = GestorGastos::disputar(
            $this->idCustodia,
            (int) Yii::$app->user->id,
            (int) $this->request->post('id', 0),
            (string) $this->request->post('motivo', ''),
        );
        $this->avisar($error, 'Disputa registrada. Quien lo creó podrá corregirlo y reenviarlo a revisión.');

        return $this->redirect(['gastos/index']);
    }

    public function actionLiquidar(): Response
    {
        $ids = $this->request->post('ids', []);
        $error = GestorGastos::liquidar($this->idCustodia, (int) Yii::$app->user->id, is_array($ids) ? $ids : []);
        $this->avisar($error, 'Reembolso liquidado: los gastos quedan marcados como liquidados.');

        return $this->redirect(['gastos/index']);
    }

    private function avisar(?string $error, string $exito): void
    {
        if ($error === null) {
            Yii::$app->session->setFlash('success', $exito);
        } else {
            Yii::$app->session->setFlash('danger', Html::encode($error));
        }
    }

    // ---------------------------------------------------------------------
    // Recibos
    // ---------------------------------------------------------------------

    public function actionRecibo(int $id): Response
    {
        $m = GestorGastos::buscar($this->idCustodia, $id);
        $ruta = $m !== null ? GestorGastos::rutaRecibo($m->ruta) : null;
        if ($ruta === null) {
            throw new NotFoundHttpException('El recibo solicitado no existe.');
        }

        $ext = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));

        return Yii::$app->response->sendFile($ruta, 'recibo-' . $m->idMovimiento . '.' . $ext, ['inline' => true]);
    }
}
