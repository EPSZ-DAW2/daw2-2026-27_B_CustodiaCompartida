<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\Documento;
use app\models\Organizador;
use app\models\Usuario;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

class DocumentoController extends Controller
{
    private const UPLOAD_DIR = '@app/uploads/documentos';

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
                    'subir' => ['post'],
                    'eliminar' => ['post'],
                ],
            ],
        ];
    }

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

    private function esProgenitor(int $idCustodia): bool
    {
        return Organizador::rolEnAcuerdo((int) Yii::$app->user->id, $idCustodia) === 'progenitor';
    }

    public function actionIndex(): string|Response
    {
        $idCustodia = $this->getActiveCustodiaId();
        if ($idCustodia === null) {
            Yii::$app->session->setFlash('warning', 'Primero debes crear o unirte a un acuerdo de custodia.');
            return $this->redirect(['site/grupo']);
        }

        $req = $this->request;
        $q = trim((string) $req->get('q', ''));
        $categoria = (string) $req->get('categoria', '');
        $tipo = strtolower(trim((string) $req->get('tipo', '')));
        $idUsuarioFiltro = $req->get('idUsuario', '');

        $query = Documento::find()
            ->with(['usuario'])
            ->where(['idCustodia' => $idCustodia])
            ->orderBy(['idDocumento' => SORT_DESC]);

        if ($q !== '') {
            $query->andWhere(['like', 'nombre', $q]);
        }
        if ($categoria !== '') {
            $query->andWhere(['categoria' => $categoria]);
        }
        if ($tipo !== '') {
            $query->andWhere(['like', 'ruta', '.' . $tipo]);
        }
        if (!empty($idUsuarioFiltro)) {
            $query->andWhere(['idUsuario' => (int) $idUsuarioFiltro]);
        }

        $documentos = $query->all();

        // conteo total de los documetnos por categoria
        $conteoRaw = Documento::find()
            ->select(['categoria', 'COUNT(*) AS total'])
            ->where(['idCustodia' => $idCustodia])
            ->groupBy(['categoria'])
            ->asArray()
            ->all();

        $conteoCategorias = [
            'medico' => 0,
            'escolar' => 0,
            'legal' => 0,
            'financiero' => 0,
            'otro' => 0,
        ];
        foreach ($conteoRaw as $row) {
            $cat = $row['categoria'] ?: 'otro';
            if (isset($conteoCategorias[$cat])) {
                $conteoCategorias[$cat] = (int) $row['total'];
            } else {
                $conteoCategorias['otro'] += (int) $row['total'];
            }
        }

        // usuarios del acuerdo 
        $usuarios = Usuario::find()
            ->innerJoin('usuario_custodia', 'usuario_custodia.idUsuario = usuario.idUsuario')
            ->where(['usuario_custodia.idCustodia' => $idCustodia])
            ->andWhere(['usuario_custodia.rol' => 'progenitor'])
            ->all();

        return $this->render('//site/documentos', [
            'documentos' => $documentos,
            'conteoCategorias' => $conteoCategorias,
            'usuarios' => $usuarios,
            'puedeEditar' => $this->esProgenitor($idCustodia),
            'filtros' => [
                'q' => $q,
                'categoria' => $categoria,
                'tipo' => $tipo,
                'idUsuario' => $idUsuarioFiltro,
            ],
        ]);
    }

    public function actionSubir(): Response
    {
        $idCustodia = $this->getActiveCustodiaId();
        if ($idCustodia === null) {
            return $this->redirect(['site/grupo']);
        }

        if(!$this->esProgenitor($idCustodia)) {
            Yii::$app->session->setFlash('error', 'Solo los progenitores del acuerdo pueden subir documentos.');
            return $this->redirect(['index']);
        }

        $model = new Documento();
        $model->load($this->request->post());
        $model->idCustodia = $idCustodia;
        $model->idUsuario = (int) Yii::$app->user->id;

        $archivo = UploadedFile::getInstanceByName('archivo');
        if ($archivo === null) {
            Yii::$app->session->setFlash('error', 'Debes seleccionar un archivo.');
            return $this->redirect(['index']);
        }

        $extensionesPermitidas = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xls', 'xlsx'];
        $ext = strtolower($archivo->extension);
        if (!in_array($ext, $extensionesPermitidas, true)) {
            Yii::$app->session->setFlash('error', 'Formato de archivo no permitido.');
            return $this->redirect(['index']);
        }

        $dir = Yii::getAlias(self::UPLOAD_DIR);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $nombreFisico = uniqid('doc_' . $idCustodia . '_', true) . '.' . $ext;
        $rutaCompleta = $dir . DIRECTORY_SEPARATOR . $nombreFisico;

        if ($archivo->saveAs($rutaCompleta)) {
            $model->ruta = $nombreFisico;
            if (empty($model->nombre)) {
                $model->nombre = $archivo->baseName . '.' . $ext;
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Documento subido correctamente.');
            } else {
                @unlink($rutaCompleta);
                Yii::$app->session->setFlash('error', 'Error al guardar en base de datos: ' . implode(' ', $model->getFirstErrors()));
            }
        } else {
            Yii::$app->session->setFlash('error', 'No se pudo guardar el archivo en el servidor.');
        }

        return $this->redirect(['index']);
    }

    public function actionVer(int $id): Response
    {
        return $this->servirArchivo($id, true);
    }

    public function actionDescargar(int $id): Response
    {
        return $this->servirArchivo($id, false);
    }

    private function servirArchivo(int $id, bool $inline): Response
    {
        $idCustodia = $this->getActiveCustodiaId();
        $doc = Documento::findOne(['idDocumento' => $id, 'idCustodia' => $idCustodia]);

        if (!$doc || empty($doc->ruta)) {
            throw new NotFoundHttpException('El documento solicitado no existe.');
        }

        $rutaCompleta = Yii::getAlias(self::UPLOAD_DIR) . DIRECTORY_SEPARATOR . basename($doc->ruta);
        if (!is_file($rutaCompleta)) {
            throw new NotFoundHttpException('El archivo físico no se encuentra en el servidor.');
        }

        $ext = strtolower(pathinfo($rutaCompleta, PATHINFO_EXTENSION));
        $nombreDescarga = str_ends_with(strtolower($doc->nombre), '.' . $ext)
            ? $doc->nombre
            : $doc->nombre . '.' . $ext;

        return Yii::$app->response->sendFile($rutaCompleta, $nombreDescarga, [
            'inline' => $inline,
        ]);
    }

    public function actionEliminar(int $id): Response
    {
        $idCustodia = $this->getActiveCustodiaId();
        $doc = Documento::findOne(['idDocumento' => $id, 'idCustodia' => $idCustodia]);

        if (!$doc) {
            throw new NotFoundHttpException('El documento solicitado no existe.');
        }

        if(!$this->esProgenitor($idCustodia)) {
            Yii::$app->session->setFlash('error', 'Solo los progenitores del acuerdo pueden eliminar documentos.');
            return $this->redirect(['index']);
        }

        $rutaCompleta = Yii::getAlias(self::UPLOAD_DIR) . DIRECTORY_SEPARATOR . basename((string) $doc->ruta);
        if ($doc->delete()) {
            if (!empty($doc->ruta) && is_file($rutaCompleta)) {
                @unlink($rutaCompleta);
            }
            Yii::$app->session->setFlash('success', 'Documento eliminado.');
        } else {
            Yii::$app->session->setFlash('error', 'No se pudo eliminar el documento.');
        }

        return $this->redirect(['index']);
    }
}