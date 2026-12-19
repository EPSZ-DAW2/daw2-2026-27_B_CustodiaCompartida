<?php
/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = 'Calendario Compartido';
?>

<!-- Cabecera de la página -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold mb-0">Calendario Compartido</h1>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-danger btn-sm px-3" title="Exportar vista filtrada a PDF">
            <i class="bi bi-file-earmark-pdf me-1"></i> Exportar calendario a PDF
        </button>
        <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalProponerCambio">
            <i class="bi bi-plus-circle me-1"></i> Proponer cambio / evento
        </button>
    </div>
</div>

<!-- Filtro por menor, tipo de evento, rango de fechas y progenitor -->
<div class="card card-soft p-3 mb-4">
    <div class="row g-2 align-items-end small">
        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Menor</label>
            <select class="form-select form-select-sm">
                <option selected>Pepio Nieto Ramos</option>
            </select>
        </div>

        <div class="col-6 col-md-3">
            <label class="form-label fw-semibold text-muted mb-1">Tipo de evento</label>
            <select class="form-select form-select-sm">
                <option selected>Todos los tipos</option>
                <option>Turno de custodia</option>
                <option>Intercambio / Entrega</option>
                <option>Vacaciones</option>
                <option>Cita médica / escolar</option>
                <option>Actividad extraescolar</option>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Desde</label>
            <input type="date" class="form-control form-control-sm" value="2026-12-01">
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Hasta</label>
            <input type="date" class="form-control form-control-sm" value="2026-12-31">
        </div>

        <div class="col-8 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Progenitor / Responsable</label>
            <select class="form-select form-select-sm">
                <option selected>Todos</option>
                <option>Lucía Ramos Carrión</option>
                <option>Manuel Nieto Prieto</option>
                <option>Susana Carrión (Responsable)</option>
            </select>
        </div>

        <div class="col-4 col-md-1 text-end">
            <a href="<?= Url::to(['site/calendario']) ?>" class="btn btn-sm btn-light border w-100" title="Limpiar filtros" aria-label="Limpiar filtros">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Calendario mensual, semanal y diario mediante código de colores -->
    <div class="col-lg-8">
        <div class="card card-soft p-4">
            <!-- Selector de formato temporal -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-light border"><i class="bi bi-chevron-left"></i></button>
                    <button type="button" class="btn btn-light border fw-semibold">Este mes</button>
                    <button type="button" class="btn btn-light border"><i class="bi bi-chevron-right"></i></button>
                </div>

                <h2 class="h5 fw-bold mb-0">Diciembre 2026</h2>

                <ul class="nav nav-pills nav-fill bg-light p-1 rounded border small" id="tabsVistaCalendario" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active py-1 px-2" id="tab-mensual" data-bs-toggle="pill" data-bs-target="#vista-mensual" type="button" role="tab">Mensual</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-1 px-2" id="tab-semanal" data-bs-toggle="pill" data-bs-target="#vista-semanal" type="button" role="tab">Semanal</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-1 px-2" id="tab-diaria" data-bs-toggle="pill" data-bs-target="#vista-diaria" type="button" role="tab">Diaria</button>
                    </li>
                </ul>
            </div>

            <div class="tab-content">
                <!-- Opción de vista mensual -->
                <div class="tab-pane fade show active" id="vista-mensual" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-bordered align-top mb-0" style="table-layout: fixed; min-width: 600px;">
                            <thead class="table-light text-center small text-muted">
                                <tr>
                                    <th class="py-2">Lunes</th>
                                    <th class="py-2">Martes</th>
                                    <th class="py-2">Miércoles</th>
                                    <th class="py-2">Jueves</th>
                                    <th class="py-2">Viernes</th>
                                    <th class="py-2">Sábado</th>
                                    <th class="py-2">Domingo</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <!-- Semana 1 -->
                                <tr style="height: 86px;">
                                    <td class="bg-light text-muted p-1">30</td>
                                    <td class="p-1"><div class="fw-semibold mb-1">1</div></td>
                                    <td class="p-1"><div class="fw-semibold mb-1">2</div></td>
                                    <td class="p-1"><div class="fw-semibold mb-1">3</div></td>
                                    <td class="p-1"><div class="fw-semibold mb-1">4</div></td>
                                    <td class="p-1 bg-light-subtle"><div class="fw-semibold mb-1">5</div></td>
                                    <td class="p-1 bg-light-subtle"><div class="fw-semibold mb-1">6</div></td>
                                </tr>

                                <!-- Semana 2 -->
                                <tr style="height: 86px;">
                                    <td class="p-1"><div class="fw-semibold mb-1">7</div></td>
                                    <td class="p-1"><div class="fw-semibold mb-1">8</div></td>
                                    <td class="p-1"><div class="fw-semibold mb-1">9</div></td>
                                    <td class="p-1"><div class="fw-semibold mb-1">10</div></td>
                                    <td class="p-1"><div class="fw-semibold mb-1">11</div></td>
                                    <td class="p-1 bg-light-subtle"><div class="fw-semibold mb-1">12</div></td>
                                    <td class="p-1 bg-light-subtle"><div class="fw-semibold mb-1">13</div></td>
                                </tr>

                                <!-- Semana 3 -->
                                <tr style="height: 86px;">
                                    <td class="p-1 border-primary border-2 bg-primary-subtle bg-opacity-10">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge bg-primary">14</span>
                                            <span class="text-primary fw-semibold" style="font-size: 0.7rem;">Hoy</span>
                                        </div>
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <div class="badge bg-light text-dark border text-start text-wrap text-break mw-100" title="17:00 Turno: Manuel Nieto Prieto">
                                                <i class="bi bi-square-fill text-primary me-1"></i>17:00 Turno: Manuel
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-1">
                                        <div class="fw-semibold mb-1">15</div>
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <div class="badge bg-light text-dark border text-start text-wrap text-break mw-100">
                                                <i class="bi bi-square-fill text-primary me-1"></i>Turno: Manuel
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-1">
                                        <div class="fw-semibold mb-1">16</div>
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <div class="badge bg-light text-dark border text-start text-wrap text-break mw-100" title="09:30 Revisión con el pediatra (Centro de salud)">
                                                <i class="bi bi-square-fill text-danger me-1"></i>09:30 Pediatra
                                            </div>
                                            <div class="badge bg-light text-dark border text-start text-wrap text-break mw-100">
                                                <i class="bi bi-square-fill text-primary me-1"></i>Turno: Manuel
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-1">
                                        <div class="fw-semibold mb-1">17</div>
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <div class="badge bg-light text-dark border text-start text-wrap text-break mw-100" title="18:00 - 19:00 Actividad: deporte">
                                                <i class="bi bi-square-fill me-1" style="color: #E67E22;"></i>18:00 Baloncesto
                                            </div>
                                            <div class="badge bg-light text-dark border text-start text-wrap text-break mw-100">
                                                <i class="bi bi-square-fill text-primary me-1"></i>Turno: Manuel
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-1">
                                        <div class="fw-semibold mb-1">18</div>
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <div class="badge bg-light text-dark border text-start text-wrap text-break mw-100" title="Fin turno Manuel 17:00">
                                                <i class="bi bi-square-fill text-primary me-1"></i>Hasta 17:00 Manuel
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-1 bg-light-subtle">
                                        <div class="fw-semibold mb-1">19</div>
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <div class="badge bg-light text-dark border text-start text-wrap text-break mw-100" title="10:00 Intercambio (En espera) - Receptor: Lucía Ramos">
                                                <i class="bi bi-square-fill text-success me-1"></i>10:00 Entrega
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-1 bg-light-subtle"><div class="fw-semibold mb-1">20</div></td>
                                </tr>

                                <!-- Semana 4 -->
                                <tr style="height: 86px;">
                                    <td class="p-1"><div class="fw-semibold mb-1">21</div></td>
                                    <td class="p-1"><div class="fw-semibold mb-1">22</div></td>
                                    <td class="p-1">
                                        <div class="fw-semibold mb-1">23</div>
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <div class="badge bg-light text-dark border text-start text-wrap text-break mw-100" title="10:00 Vacaciones en Zamora">
                                                <i class="bi bi-square-fill text-info me-1"></i>9:00 Vacaciones (Valencia)
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-1">
                                        <div class="fw-semibold mb-1">24</div>
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <div class="badge bg-light text-dark border text-start text-wrap text-break mw-100">
                                                <i class="bi bi-square-fill text-info me-1"></i>22:00 Fin de vacaciones (Valencia)
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-1">
                                        <div class="fw-semibold mb-1">25</div>
                                    </td>
                                    <td class="p-1 bg-light-subtle">
                                        <div class="fw-semibold mb-1">26</div>
                                    </td>
                                    <td class="p-1 bg-light-subtle">
                                        <div class="fw-semibold mb-1">27</div>
                                    </td>
                                </tr>

                                <!-- Semana 5 -->
                                <tr style="height: 86px;">
                                    <td class="p-1">
                                        <div class="fw-semibold mb-1">28</div>
                                    </td>
                                    <td class="p-1">
                                        <div class="fw-semibold mb-1">29</div>
                                    </td>
                                    <td class="p-1">
                                        <div class="fw-semibold mb-1">30</div>
                                    </td>
                                    <td class="p-1"><div class="fw-semibold mb-1">31</div></td>
                                    <td class="bg-light text-muted p-1">1</td>
                                    <td class="bg-light text-muted p-1">2</td>
                                    <td class="bg-light text-muted p-1">3</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Opción de vista semanal -->
                <div class="tab-pane fade" id="vista-semanal" role="tabpanel">
                    <div class="d-flex flex-column gap-2 small">
                        <div class="p-3 border rounded bg-primary-subtle bg-opacity-10 border-primary">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span class="text-primary">Lunes 14 Dic · Hoy</span>
                                <span class="badge bg-light text-dark border"><i class="bi bi-square-fill text-primary me-1"></i>Inicio Turno de Manuel (17:00 h)</span>
                            </div>
                            <div class="text-muted">Encargado: <strong>Manuel</strong></div>
                        </div>

                        <div class="p-3 border rounded bg-light">
                            <div class="d-flex justify-content-between fw-bold mb-1">
                                <span>Martes 15 Dic</span>
                                <span class="badge bg-light text-dark border"><i class="bi bi-square-fill text-primary me-1"></i>Turno de Manuel</span>
                            </div>
                            <div class="text-muted">Sin eventos extraordinarios registrados.</div>
                        </div>

                        <div class="p-3 border rounded">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Miércoles 16 Dic</span>
                                <span class="badge bg-light text-dark border"><i class="bi bi-square-fill text-primary me-1"></i>Turno de Manuel</span>
                            </div>
                            <div class="p-2 rounded bg-light text-dark border d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-square-fill text-danger me-1"></i><strong>09:30 h</strong> · Revisión con el pediatra (Pepio)</span>
                                <span>Lugar: Centro de salud</span>
                            </div>
                        </div>

                        <div class="p-3 border rounded">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Jueves 17 Dic</span>
                                <span class="badge bg-light text-dark border"><i class="bi bi-square-fill text-primary me-1"></i>Turno de Manuel</span>
                            </div>
                            <div class="p-2 rounded bg-light text-dark border d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-square-fill me-1" style="color: #E67E22;"></i><strong>18:00 - 19:00 h</strong> · Actividad: Baloncesto (Pepio)</span>
                            </div>
                        </div>

                        <div class="p-3 border rounded bg-light">
                            <div class="d-flex justify-content-between fw-bold mb-1">
                                <span>Viernes 18 Dic</span>
                                <span class="badge bg-light text-dark border"><i class="bi bi-square-fill text-primary me-1"></i>Inicio Turno de Lucía (17:00 h)</span>
                            </div>
                            <div class="text-muted">Finaliza el turno de Manuel a las 17:00 h.</div>
                        </div>

                        <div class="p-3 border rounded">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Sábado 19 Dic</span>
                                <span class="badge bg-warning text-dark">Pendiente de aprobación</span>
                            </div>
                            <div class="p-2 rounded bg-light text-dark border d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <span><i class="bi bi-square-fill text-success me-1"></i><strong>10:00 h</strong> · Intercambio (Receptor: <strong>Lucía Ramos Carrión</strong>)</span>
                                <span class="text-dark">Lista: <em>Mochila, ropa de abrigo</em></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Opción de vista diaria -->
                <div class="tab-pane fade" id="vista-diaria" role="tabpanel">
                    <div class="border rounded p-3 bg-light mb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">Lunes, 14 de diciembre de 2026</div>
                        </div>
                    </div>

                    <div class="list-group small">
                        <div class="list-group-item d-flex gap-3 py-3">
                            <div class="fw-bold text-muted" style="min-width: 85px;">17:00 h</div>
                            <div class="flex-fill">
                                <span class="badge bg-light text-dark border mb-1"><i class="bi bi-square-fill text-primary me-1"></i>Turno</span>
                                <div class="fw-semibold">Inicio de turno de custodia</div>
                                <div class="text-muted">
                                    Encargado: <strong>Manuel</strong> · Finaliza el viernes 18/12/2026 a las 17:00 h.
                                </div>
                                <span class="badge bg-success-subtle text-success mt-1">Aprobado</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leyenda de códigos de colores -->
            <div class="d-flex flex-wrap align-items-center gap-2 border-top pt-3 mt-3 small">
                <span class="text-muted fw-semibold me-1">Leyenda:</span>
                <span class="badge bg-light text-dark border px-2 py-1">
                    <i class="bi bi-square-fill text-primary me-1"></i> Turno
                </span>
                <span class="badge bg-light text-dark border px-2 py-1">
                    <i class="bi bi-square-fill text-success me-1"></i> Intercambio
                </span>
                <span class="badge bg-light text-dark border px-2 py-1">
                    <i class="bi bi-square-fill text-info me-1"></i> Vacaciones
                </span>
                <span class="badge bg-light text-dark border px-2 py-1">
                    <i class="bi bi-square-fill text-danger me-1"></i> Cita
                </span>
                <span class="badge bg-light text-dark border px-2 py-1">
                    <i class="bi bi-square-fill me-1" style="color: #E67E22;"></i> Actividad
                </span>
            </div>
        </div>
    </div>

    <!-- Propuestas pendientes -->
    <div class="col-lg-4">
        <div class="d-flex flex-column gap-4">

            <!-- Bandeja de propuestas pendientes -->
            <div class="card card-soft p-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h2 class="h6 fw-bold mb-0">Propuestas Pendientes</h2>
                    <span class="badge bg-light text-muted border rounded-pill">1 en espera</span>
                </div>
                <p class="text-muted small mb-3">Eventos que requieren aprobación</p>

                <div class="d-flex flex-column gap-2">
                    <div class="p-3 rounded bg-light border">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-white text-dark border"><i class="bi bi-square-fill text-success me-1"></i>Intercambio</span>
                            <span class="text-muted small">19 Dic 2026 · 10:00 h</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-start gap-2 mt-2">
                            <div class="small">
                                <div class="fw-semibold text-dark">Entrega de Pepio Nieto</div>
                                <div class="text-muted">Propuesto por <strong>Manuel</strong></div>
                                <div class="text-muted mt-1">
                                    <i class="bi bi-backpack me-1"></i>Lista: Mochila, ropa de abrigo
                                </div>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-success" title="Aceptar propuesta" aria-label="Aceptar propuesta">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" title="Rechazar propuesta" aria-label="Rechazar propuesta">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Próximos eventos en el calendario -->
            <div class="card card-soft p-4">
                <h2 class="h6 fw-bold mb-3">Próximos Eventos</h2>

                <div class="d-flex flex-column gap-3 small">
                    <div class="d-flex align-items-start gap-3 border-bottom pb-2">
                        <div class="bg-light border rounded p-2 text-center fw-bold text-dark" style="min-width: 48px;">
                            <div class="text-muted" style="font-size: 0.7rem;">DIC</div>
                            <div class="fs-6 lh-1">16</div>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark">
                                <i class="bi bi-square-fill text-danger me-1"></i>Revisión con el pediatra (09:30 h)
                            </div>
                            <div class="text-muted">Lugar: Centro de salud · Pepio</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 border-bottom pb-2">
                        <div class="bg-light border rounded p-2 text-center fw-bold text-dark" style="min-width: 48px;">
                            <div class="text-muted" style="font-size: 0.7rem;">DIC</div>
                            <div class="fs-6 lh-1">17</div>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark">
                                <i class="bi bi-square-fill me-1" style="color: #E67E22;"></i>Actividad: Baloncesto (18:00 - 19:00 h)
                            </div>
                            <div class="text-muted">Pepio Nieto Ramos</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-light border rounded p-2 text-center fw-bold text-dark" style="min-width: 48px;">
                            <div class="text-muted" style="font-size: 0.7rem;">DIC</div>
                            <div class="fs-6 lh-1">18</div>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark">
                                <i class="bi bi-square-fill text-primary me-1"></i>Inicio Turno de Lucía (17:00 h)
                            </div>
                            <div class="text-muted">Finaliza el turno de Manuel · Pepio</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Formulario para proponer un cambio o un nuevo evento -->
<div class="modal fade" id="modalProponerCambio" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Proponer Cambio o Nuevo Evento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="<?= Url::to(['site/calendario']) ?>" method="get">
                <input type="hidden" name="r" value="site/calendario">
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tipo de evento *</label>
                            <select class="form-select">
                                <option value="turno">Turno de custodia</option>
                                <option value="intercambio">Intercambio / Entrega</option>
                                <option value="vacaciones">Vacaciones</option>
                                <option value="cita">Cita médica / escolar</option>
                                <option value="actividad">Actividad extraescolar</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Menor asociado *</label>
                            <select class="form-select">
                                <option selected>Pepio Nieto Ramos</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Fecha y hora de inicio *</label>
                            <input type="datetime-local" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Fecha y hora de fin</label>
                            <input type="datetime-local" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Encargado / Receptor</label>
                            <select class="form-select">
                                <option>Lucía Ramos Carrión</option>
                                <option>Manuel Nieto Prieto</option>
                                <option>Susana Carrión González (Responsable)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Lugar / Tipo de actividad</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Información adicional</label>
                        <textarea class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Enviar propuesta</button>
                </div>
            </form>
        </div>
    </div>
</div>