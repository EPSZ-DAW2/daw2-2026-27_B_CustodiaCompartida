<?php
/** @var yii\web\View $this */
/** @var app\models\Documento[] $documentos */
/** @var array $conteoCategorias */
/** @var app\models\Usuario[] $usuarios */
/** @var array $filtros */
/** @var bool $puedeEditar */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Documentos';

// Mapa de colores y etiquetas por categoría
$categoriaMeta = [
    'medico' => ['label' => 'Médico', 'colorClass' => 'text-danger', 'style' => ''],
    'escolar' => ['label' => 'Escolar', 'colorClass' => 'text-primary', 'style' => ''],
    'legal' => ['label' => 'Legal', 'colorClass' => 'text-dark', 'style' => ''],
    'financiero' => ['label' => 'Financiero', 'colorClass' => 'text-success', 'style' => ''],
    'otro' => ['label' => 'Otro', 'colorClass' => '', 'style' => 'color: #E67E22;'],
];

// Función rápida para elegir icono según extensión
$obtenerIconoArchivo = static function (string $ext): string {
    return match ($ext) {
        'pdf' => 'bi-file-earmark-pdf text-danger',
        'jpg', 'jpeg', 'png', 'gif', 'webp' => 'bi-file-earmark-image text-success',
        'xls', 'xlsx' => 'bi-file-earmark-excel text-success',
        'doc', 'docx' => 'bi-file-earmark-word text-primary',
        default => 'bi-file-earmark-text text-secondary',
    };
};
?>

<!-- Cabecera de la vista de documentos -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold mb-0">Documentos</h1>
        </div>
        <p class="text-muted small mb-0">Archivos compartidos del acuerdo activo</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <?php if ($puedeEditar): ?>
            <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalSubirDocumento">
                <i class="bi bi-cloud-upload me-1"></i> Subir documento
            </button>
        <?php else: ?>
            <span class="badge text-bg-light border">Solo lectura: eres responsable del acuerdo</span>
        <?php endif; ?>        
    </div>
</div>

<!-- Búsqueda y filtro de documentos -->
<div class="card card-soft p-3 mb-4">
    <form method="get" action="<?= Url::to(['documento/index']) ?>" class="row g-2 align-items-end small">
        <input type="hidden" name="r" value="documento/index">

        <div class="col-12 col-md-4">
            <label class="form-label fw-semibold text-muted mb-1">Buscar por nombre</label>
            <div class="input-group input-group-sm">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Ej: matrícula, calendario..." value="<?= Html::encode($filtros['q'] ?? '') ?>">
                <button class="btn btn-outline-secondary" type="submit" title="Buscar">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <label class="form-label fw-semibold text-muted mb-1">Categoría</label>
            <select name="categoria" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Todas las categorías</option>
                <?php foreach ($categoriaMeta as $clave => $meta): ?>
                    <option value="<?= $clave ?>" <?= (($filtros['categoria'] ?? '') === $clave) ? 'selected' : '' ?>>
                        <?= Html::encode($meta['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Tipo de archivo</label>
            <select name="tipo" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Todos</option>
                <option value="pdf" <?= (($filtros['tipo'] ?? '') === 'pdf') ? 'selected' : '' ?>>PDF</option>
                <option value="jpg" <?= (($filtros['tipo'] ?? '') === 'jpg') ? 'selected' : '' ?>>JPG</option>
                <option value="png" <?= (($filtros['tipo'] ?? '') === 'png') ? 'selected' : '' ?>>PNG</option>
                <option value="docx" <?= (($filtros['tipo'] ?? '') === 'docx') ? 'selected' : '' ?>>DOCX</option>
                <option value="xlsx" <?= (($filtros['tipo'] ?? '') === 'xlsx') ? 'selected' : '' ?>>XLSX</option>
            </select>
        </div>

        <div class="col-8 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Subido por</label>
            <select name="idUsuario" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Todos</option>
                <?php foreach ($usuarios as $u): ?>
                    <option value="<?= $u->idUsuario ?>" <?= (($filtros['idUsuario'] ?? '') == $u->idUsuario) ? 'selected' : '' ?>>
                        <?= Html::encode($u->nombre . ' ' . $u->apellidos) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-4 col-md-1 text-end">
            <a href="<?= Url::to(['documento/index']) ?>" class="btn btn-sm btn-light border w-100" title="Limpiar filtros" aria-label="Limpiar filtros">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>
    </form>
</div>

<div class="row g-4">
    <!-- Listado principal de documentos -->
    <div class="col-lg-8">
        <div class="card card-soft p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h6 fw-bold mb-0">Archivos guardados</h2>
                <span class="badge bg-light text-muted border rounded-pill">
                    <?= count($documentos) ?> <?= count($documentos) === 1 ? 'documento' : 'documentos' ?>
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-muted">
                        <tr>
                            <th>Nombre del Documento</th>
                            <th>Categoría</th>
                            <th>Tipo</th>
                            <th>Subido por</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($documentos)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No se encontraron documentos con los filtros actuales.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($documentos as $doc):
                                $catKey = $doc->categoria ?: 'otro';
                                $meta = $categoriaMeta[$catKey] ?? $categoriaMeta['otro'];
                                $ext = strtolower(pathinfo((string) $doc->ruta, PATHINFO_EXTENSION));
                                $esPrevisualizable = in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp'], true);
                                $icono = $obtenerIconoArchivo($ext);
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi <?= $icono ?> fs-5"></i>
                                            <div>
                                                <div class="fw-semibold text-dark"><?= Html::encode($doc->nombre) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border" title="<?= Html::encode($meta['label']) ?>">
                                            <i class="bi bi-square-fill <?= $meta['colorClass'] ?>" style="<?= $meta['style'] ?>"></i>
                                        </span>
                                    </td>
                                    <td class="text-muted text-uppercase"><?= Html::encode($ext ?: '-') ?></td>
                                    <td><?= $doc->usuario ? Html::encode($doc->usuario->nombre . ' ' . $doc->usuario->apellidos) : '-' ?></td>
                                    <td class="text-end text-nowrap">
                                        <?php if ($esPrevisualizable): ?>
                                            <a href="<?= Url::to(['documento/ver', 'id' => $doc->idDocumento]) ?>" target="_blank" class="btn btn-sm btn-light border" title="Ver documento" aria-label="Ver documento">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        <?php endif; ?>

                                        <a href="<?= Url::to(['documento/descargar', 'id' => $doc->idDocumento]) ?>" class="btn btn-sm btn-light border" title="Descargar" aria-label="Descargar">
                                            <i class="bi bi-download"></i>
                                        </a>

                                        <?php if ($puedeEditar): ?>
                                            <?= Html::beginForm(['documento/eliminar', 'id' => $doc->idDocumento], 'post', [
                                                'class' => 'd-inline',
                                                'onsubmit' => "return confirm('¿Seguro que deseas eliminar este documento?');",
                                            ]) ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar" aria-label="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            <?= Html::endForm() ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Leyenda de tipos de documentos -->
            <div class="d-flex flex-wrap align-items-center gap-2 border-top pt-3 mt-3 small">
                <span class="text-muted fw-semibold me-1">Leyenda:</span>
                <?php foreach ($categoriaMeta as $meta): ?>
                    <span class="badge bg-light text-dark border px-2 py-1">
                        <i class="bi bi-square-fill <?= $meta['colorClass'] ?> me-1" style="<?= $meta['style'] ?>"></i>
                        <?= Html::encode($meta['label']) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Resumen de número de documentos por categoría -->
    <div class="col-lg-4">
        <div class="d-flex flex-column gap-4">
            <div class="card card-soft p-4">
                <h2 class="h6 fw-bold mb-3">Documentos por categoría</h2>

                <div class="d-flex flex-column gap-2 small">
                    <?php foreach ($categoriaMeta as $clave => $meta): ?>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                            <span>
                                <i class="bi bi-square-fill <?= $meta['colorClass'] ?> me-2" style="<?= $meta['style'] ?>"></i>
                                <?= Html::encode($meta['label']) ?>
                            </span>
                            <span class="badge bg-white text-dark border rounded-pill">
                                <?= (int) ($conteoCategorias[$clave] ?? 0) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($puedeEditar): ?>
    <!-- Modal para subir un nuevo documento -->
    <div class="modal fade" id="modalSubirDocumento" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Subir Nuevo Documento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <?= Html::beginForm(['documento/subir'], 'post', ['enctype' => 'multipart/form-data']) ?>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nombre del documento *</label>
                            <input type="text" name="Documento[nombre]" class="form-control" maxlength="255" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Categoría</label>
                            <select name="Documento[categoria]" class="form-select">
                                <option value="otro">Sin categoría</option>
                                <option value="medico">Médico</option>
                                <option value="escolar">Escolar</option>
                                <option value="legal">Legal</option>
                                <option value="financiero">Financiero</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Archivo *</label>
                            <input type="file" name="archivo" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar documento</button>
                    </div>
                <?= Html::endForm() ?>
            </div>
        </div>
    </div>
<?php endif; ?>