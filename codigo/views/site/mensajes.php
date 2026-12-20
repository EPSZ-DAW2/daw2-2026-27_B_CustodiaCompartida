<?php
/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = 'Mensajería por Temas';
?>

<!-- Cabecera de la página -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold mb-0">Mensajería por Temas</h1>
        </div>
        <p class="text-muted small mb-0">Comunicaciones del acuerdo de <strong>Pepio Nieto Ramos</strong></p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalNuevoHilo">
            <i class="bi bi-plus-circle me-1"></i> Nuevo hilo
        </button>
    </div>
</div>

<!-- Filtros de hilos: búsqueda, tema, menor y estado -->
<div class="card card-soft p-3 mb-4">
    <form action="<?= Url::to(['site/mensajes']) ?>" method="get">
        <input type="hidden" name="r" value="site/mensajes">
        <div class="row g-2 align-items-end small">
            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold text-muted mb-1">Buscar hilo</label>
                <div class="input-group input-group-sm">
                    <input type="text" name="q" class="form-control form-control-sm" placeholder="Ej: pediatra, excursión, recibo...">
                    <button class="btn btn-outline-secondary" type="submit" title="Buscar">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label fw-semibold text-muted mb-1">Tema</label>
                <select name="tipo" class="form-select form-select-sm">
                    <option value="" selected>Todos los temas</option>
                    <option value="salud">Salud</option>
                    <option value="educacion">Educación</option>
                    <option value="actividades">Actividades</option>
                    <option value="calendario">Calendario / Cambios</option>
                    <option value="gastos">Gastos</option>
                    <option value="general">General</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label fw-semibold text-muted mb-1">Menor en hilo</label>
                <select name="menor" class="form-select form-select-sm">
                    <option value="" selected>Todos</option>
                    <option value="1">Sí (Pepio)</option>
                    <option value="0">No</option>
                </select>
            </div>

            <div class="col-8 col-md-2">
                <label class="form-label fw-semibold text-muted mb-1">Estado</label>
                <select name="estado" class="form-select form-select-sm">
                    <option value="" selected>Todos</option>
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>

            <div class="col-4 col-md-1 text-end">
                <a href="<?= Url::to(['site/mensajes']) ?>" class="btn btn-sm btn-light border w-100" title="Limpiar filtros" aria-label="Limpiar filtros">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-soft p-3 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <h2 class="h6 fw-bold mb-0">Hilos de conversación</h2>
                <span class="badge bg-light text-muted border rounded-pill">4 hilos</span>
            </div>

            <div class="d-flex flex-column gap-2 flex-grow-1 small">
                <a href="#" class="text-decoration-none text-dark p-3 rounded border border-primary bg-primary-subtle bg-opacity-10">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <span class="fw-bold text-truncate">
                            <i class="bi bi-square-fill text-danger me-1" title="Salud"></i>Revisión pediatra 16 Dic
                        </span>
                        <span class="badge bg-success-subtle text-success flex-shrink-0">Activo</span>
                    </div>
                    <div class="text-muted text-truncate mb-1">Manuel: Perfecto, llevo la cartilla de vacunas.</div>
                    <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 0.72rem;">
                        <span><i class="bi bi-person-fill me-1"></i>Incluye menor</span>
                        <span>19 Dic · 18:15 h</span>
                    </div>
                </a>

                <a href="#" class="text-decoration-none text-dark p-3 rounded border bg-light">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <span class="fw-bold text-truncate">
                            <i class="bi bi-square-fill text-primary me-1" title="Educación"></i>Excursión del colegio
                        </span>
                        <span class="badge bg-success-subtle text-success flex-shrink-0">Activo</span>
                    </div>
                    <div class="text-muted text-truncate mb-1">Lucía: Ya he subido la autorización a Documentos.</div>
                    <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 0.72rem;">
                        <span><i class="bi bi-person-fill me-1"></i>Incluye menor</span>
                        <span>17 Dic · 11:40 h</span>
                    </div>
                </a>

                <a href="#" class="text-decoration-none text-dark p-3 rounded border bg-light">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <span class="fw-bold text-truncate">
                            <i class="bi bi-square-fill text-success me-1" title="Gastos"></i>Cuota baloncesto diciembre
                        </span>
                        <span class="badge bg-success-subtle text-success flex-shrink-0">Activo</span>
                    </div>
                    <div class="text-muted text-truncate mb-1">Manuel: Ya he subido el recibo a Gastos.</div>
                    <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 0.72rem;">
                        <span>Solo progenitores</span>
                        <span>14 Dic · 09:20 h</span>
                    </div>
                </a>

                <a href="#" class="text-decoration-none text-dark p-3 rounded border bg-light opacity-75">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <span class="fw-bold text-truncate">
                            <i class="bi bi-square-fill text-info me-1" title="Calendario"></i>Cambio turno puente de diciembre
                        </span>
                        <span class="badge bg-secondary-subtle text-secondary flex-shrink-0">Inactivo</span>
                    </div>
                    <div class="text-muted text-truncate mb-1">Lucía: Todo ok, ya está actualizado.</div>
                    <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 0.72rem;">
                        <span>Solo progenitores</span>
                        <span>02 Dic · 20:05 h</span>
                    </div>
                </a>
            </div>

            <!-- Leyenda de temas -->
            <div class="d-flex flex-wrap align-items-center gap-1 border-top pt-3 mt-3" style="font-size: 0.75rem;">
                <span class="badge bg-light text-dark border"><i class="bi bi-square-fill text-danger me-1"></i>Salud</span>
                <span class="badge bg-light text-dark border"><i class="bi bi-square-fill text-primary me-1"></i>Educación</span>
                <span class="badge bg-light text-dark border"><i class="bi bi-square-fill me-1" style="color: #E67E22;"></i>Actividades</span>
                <span class="badge bg-light text-dark border"><i class="bi bi-square-fill text-info me-1"></i>Calendario</span>
                <span class="badge bg-light text-dark border"><i class="bi bi-square-fill text-success me-1"></i>Gastos</span>
                <span class="badge bg-light text-dark border"><i class="bi bi-square-fill text-secondary me-1"></i>General</span>
            </div>

            <!-- Paginación de los hilos -->
            <nav aria-label="Paginación de hilos" class="mt-3 pt-2 border-top">
                <ul class="pagination pagination-sm justify-content-center mb-0">
                    <li class="page-item disabled"><a class="page-link" href="#">Anterior</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">Siguiente</a></li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Vista del hilo seleccionado -->
    <div class="col-lg-8">
        <div class="card card-soft d-flex flex-column h-100">
            <!-- Cabecera del hilo activo -->
            <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-square-fill text-danger" title="Salud"></i>
                        <h2 class="h6 fw-bold mb-0">Revisión pediatra 16 Dic</h2>
                        <span class="badge bg-success-subtle text-success">Activo</span>
                    </div>
                    <div class="text-muted small mt-1">
                        Creado por <strong>Lucía Ramos Carrión</strong> | Incluye al menor: <strong>Pepio Nieto Ramos</strong>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-light border" title="Cerrar hilo">
                    <i class="bi bi-archive me-1"></i> Cerrar hilo
                </button>
            </div>

            <!-- Aviso -->
            <div class="px-3 py-2 bg-light border-bottom small text-muted">
                <i class="bi bi-shield-lock me-1"></i>Para evitar malentendidos y garantizar la integridad del historial, los mensajes enviados no se podrán editar ni borrar una vez publicados (pudiendo únicamente añadir mensajes aclaratorios posteriores)
            </div>

            <!-- Listado de mensajes del hilo -->
            <div class="p-4 d-flex flex-column gap-3 flex-grow-1 small" style="max-height: 460px; overflow-y: auto;">
                <div class="p-3 border bg-light" style="max-width: 85%;">
                    <div class="d-flex justify-content-between align-items-center gap-3 mb-1">
                        <span class="fw-bold text-dark">Lucía Ramos Carrión</span>
                        <span class="text-muted" style="font-size: 0.72rem;">15 Dic 2026 · 10:12 h</span>
                    </div>
                    <p class="mb-2 text-dark">
                        Hola Manuel, mañana miércoles 16 tenemos la revisión del pediatra a las 09:30 h en el Centro de salud. ¿Puedes llevar la cartilla de vacunación?
                    </p>
                    <div class="text-muted text-end" style="font-size: 0.72rem;">
                        <i class="bi bi-check2-all text-primary me-1"></i>Visto el 15 Dic 2026 a las 10:45 h
                    </div>
                </div>

                <div class="p-3 border border-primary-subtle bg-primary-subtle bg-opacity-10 align-self-end" style="max-width: 85%;">
                    <div class="d-flex justify-content-between align-items-center gap-3 mb-1">
                        <span class="fw-bold text-dark">Manuel Nieto Prieto (Tú)</span>
                        <span class="text-muted" style="font-size: 0.72rem;">15 Dic 2026 · 10:47 h</span>
                    </div>
                    <p class="mb-2 text-dark">
                        Sí, perfecto. La tengo guardada en la mochila de Pepio y allí estaré a las 09:20 h.
                    </p>
                    <div class="text-muted text-end" style="font-size: 0.72rem;">
                        <i class="bi bi-check2-all text-primary me-1"></i>Visto el 15 Dic 2026 a las 11:02 h
                    </div>
                </div>

                <div class="p-3 border border-primary-subtle bg-primary-subtle bg-opacity-10 align-self-end" style="max-width: 85%;">
                    <div class="d-flex justify-content-between align-items-center gap-3 mb-1">
                        <span class="fw-bold text-dark">Manuel Nieto Prieto (Tú)</span>
                        <span class="text-muted" style="font-size: 0.72rem;">19 Dic 2026 · 18:15 h</span>
                    </div>
                    <p class="mb-2 text-dark">
                        He añadido el informe del pediatra a la sección de documentos médicos.
                    </p>
                    <div class="text-muted text-end" style="font-size: 0.72rem;">
                        <i class="bi bi-check2 me-1"></i>Enviado (pendiente de lectura)
                    </div>
                </div>
            </div>

            <!-- Formulario para enviar nuevo mensaje -->
            <div class="p-3 border-top bg-light">
                <form action="<?= Url::to(['site/mensajes']) ?>" method="post">
                    <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                    <input type="hidden" name="Mensaje[idHilo]" value="1">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Nuevo mensaje</label>
                        <textarea name="Mensaje[contenido]" class="form-control form-control-sm" rows="2" placeholder="Escribe un mensaje en este hilo..." required></textarea>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-send me-1"></i> Enviar mensaje
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal para crear un nuevo hilo de comunicación -->
<div class="modal fade" id="modalNuevoHilo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Nuevo Hilo de Comunicación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="<?= Url::to(['site/mensajes']) ?>" method="post">
                <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tema / Categoría *</label>
                            <select name="HiloComunicacion[tipo]" class="form-select" required>
                                <option value="salud">Salud</option>
                                <option value="educacion">Educación</option>
                                <option value="actividades">Actividades</option>
                                <option value="calendario">Calendario / Cambios</option>
                                <option value="gastos">Gastos</option>
                                <option value="general" selected>General</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="HiloComunicacion[menor]" value="1" id="checkMenorHilo" checked>
                                <label class="form-check-label small fw-semibold" for="checkMenorHilo">
                                    Asociar al menor (Pepio)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Primer mensaje *</label>
                        <textarea name="Mensaje[contenido]" class="form-control" rows="3" placeholder="Escribe el motivo o primer mensaje del hilo..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear hilo</button>
                </div>
            </form>
        </div>
    </div>
</div>