<?php
/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = 'Documentos';
?>

<!-- Cabecera de la vista de documentos -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold mb-0">Documentos</h1>
        </div>
        <p class="text-muted small mb-0">Archivos del acuerdo de <strong>Pepio Nieto Ramos</strong></p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalSubirDocumento">
            <i class="bi bi-cloud-upload me-1"></i> Subir documento
        </button>
    </div>
</div>

<!-- Búsqueda y filtro de documentos -->
<div class="card card-soft p-3 mb-4">
    <div class="row g-2 align-items-end small">
        <div class="col-12 col-md-4">
            <label class="form-label fw-semibold text-muted mb-1">Buscar por nombre</label>
            <div class="input-group input-group-sm">
                <input type="text" class="form-control form-control-sm" placeholder="Ej: matrícula, calendario...">
                <button class="btn btn-outline-secondary" type="submit" title="Buscar">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <label class="form-label fw-semibold text-muted mb-1">Categoría</label>
            <select class="form-select form-select-sm">
                <option selected>Todas las categorías</option>
                <option value="medico">Médico</option>
                <option value="escolar">Escolar</option>
                <option value="legal">Legal</option>
                <option value="financiero">Financiero</option>
                <option value="otro">Otro</option>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Tipo de archivo</label>
            <select class="form-select form-select-sm">
                <option selected>Todos</option>
                <option value="pdf">PDF</option>
                <option value="imagen">JPG</option>
                <option value="doc">DOCX</option>
                <option value="doc">XLSX</option>
            </select>
        </div>

        <div class="col-8 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Subido por</label>
            <select class="form-select form-select-sm">
                <option selected>Todos</option>
                <option>Lucía Ramos Carrión</option>
                <option>Manuel Nieto Prieto</option>
                <option>Susana Carrión (Responsable)</option>
            </select>
        </div>

        <div class="col-4 col-md-1 text-end">
            <a href="<?= Url::to(['site/documentos']) ?>" class="btn btn-sm btn-light border w-100" title="Limpiar filtros" aria-label="Limpiar filtros">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Listado principal de documentos -->
    <div class="col-lg-8">
        <div class="card card-soft p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h6 fw-bold mb-0">Archivos guardados</h2>
                <span class="badge bg-light text-muted border rounded-pill">5 documentos</span>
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
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-pdf text-danger fs-5"></i>
                                    <div>
                                        <div class="fw-semibold text-dark">Informe_pediatra_diciembre_2026.pdf</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-square-fill text-danger me-1" title="Médico"></i>
                                </span>
                            </td>
                            <td class="text-muted">PDF</td>
                            <td>Lucía Ramos Carrión</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-light border" title="Ver documento" aria-label="Ver documento">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-light border" title="Descargar" aria-label="Descargar">
                                    <i class="bi bi-download"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Eliminar" aria-label="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-pdf text-danger fs-5"></i>
                                    <div>
                                        <div class="fw-semibold text-dark">Calendario_escolar_2026_2027.pdf</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-square-fill text-primary me-1" title="Escolar"></i>
                                </span>
                            </td>
                            <td class="text-muted">PDF</td>
                            <td>Manuel Nieto Prieto</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-light border" title="Ver documento" aria-label="Ver documento">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-light border" title="Descargar" aria-label="Descargar">
                                    <i class="bi bi-download"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Eliminar" aria-label="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-pdf text-danger fs-5"></i>
                                    <div>
                                        <div class="fw-semibold text-dark">Convenio_regulador.pdf</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-square-fill text-dark me-1" title="Legal"></i>
                                </span>
                            </td>
                            <td class="text-muted">PDF</td>
                            <td>Lucía Ramos Carrión</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-light border" title="Ver documento" aria-label="Ver documento">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-light border" title="Descargar" aria-label="Descargar">
                                    <i class="bi bi-download"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Eliminar" aria-label="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-image text-success fs-5"></i>
                                    <div>
                                        <div class="fw-semibold text-dark">Recibo_baloncesto_diciembre.jpg</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-square-fill text-success me-1" title="Financiero"></i>
                                </span>
                            </td>
                            <td class="text-muted">JPG</td>
                            <td>Manuel Nieto Prieto</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-light border" title="Ver documento" aria-label="Ver documento">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-light border" title="Descargar" aria-label="Descargar">
                                    <i class="bi bi-download"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Eliminar" aria-label="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-text text-secondary fs-5"></i>
                                    <div>
                                        <div class="fw-semibold text-dark">Autorizacion_viaje_Valencia.docx</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-square-fill me-1" style="color: #E67E22;" title="Otro"></i>
                                </span>
                            </td>
                            <td class="text-muted">DOCX</td>
                            <td>Susana Carrión</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-light border" title="Descargar" aria-label="Descargar">
                                    <i class="bi bi-download"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Eliminar" aria-label="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Leyenda de tipos de documentos -->
            <div class="d-flex flex-wrap align-items-center gap-2 border-top pt-3 mt-3 small">
                <span class="text-muted fw-semibold me-1">Leyenda:</span>
                <span class="badge bg-light text-dark border px-2 py-1">
                    <i class="bi bi-square-fill text-danger me-1"></i> Médico
                </span>
                <span class="badge bg-light text-dark border px-2 py-1">
                    <i class="bi bi-square-fill text-primary me-1"></i> Escolar
                </span>
                <span class="badge bg-light text-dark border px-2 py-1">
                    <i class="bi bi-square-fill text-dark me-1"></i> Legal
                </span>
                <span class="badge bg-light text-dark border px-2 py-1">
                    <i class="bi bi-square-fill text-success me-1"></i> Financiero
                </span>
                <span class="badge bg-light text-dark border px-2 py-1">
                    <i class="bi bi-square-fill me-1" style="color: #E67E22;"></i> Otro
                </span>
            </div>
        </div>
    </div>

    <!-- Resumen de número de documentos por categoría -->
    <div class="col-lg-4">
        <div class="d-flex flex-column gap-4">
            <div class="card card-soft p-4">
                <h2 class="h6 fw-bold mb-3">Documentos por categoría</h2>

                <div class="d-flex flex-column gap-2 small">
                    <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                        <span><i class="bi bi-square-fill text-danger me-2"></i>Médico</span>
                        <span class="badge bg-white text-dark border rounded-pill">1</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                        <span><i class="bi bi-square-fill text-primary me-2"></i>Escolar</span>
                        <span class="badge bg-white text-dark border rounded-pill">1</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                        <span><i class="bi bi-square-fill text-dark me-2"></i>Legal</span>
                        <span class="badge bg-white text-dark border rounded-pill">1</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                        <span><i class="bi bi-square-fill text-success me-2"></i>Financiero</span>
                        <span class="badge bg-white text-dark border rounded-pill">1</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                        <span><i class="bi bi-square-fill me-2" style="color: #E67E22;"></i>Otro</span>
                        <span class="badge bg-white text-dark border rounded-pill">1</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para subir un nuevo documento -->
<div class="modal fade" id="modalSubirDocumento" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Subir Nuevo Documento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="<?= Url::to(['site/documentos']) ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nombre del documento *</label>
                        <input type="text" name="Documento[nombre]" class="form-control" maxlength="255" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Categoría</label>
                        <select name="Documento[categoria]" class="form-select">
                            <option value="">Sin categoría</option>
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
            </form>
        </div>
    </div>
</div>