<?php
/** @var yii\web\View $this */
/** @var app\models\EventoCalendario[] $eventos */
/** @var app\models\EventoCalendario[] $pendientes */
/** @var app\models\EventoCalendario[] $proximos */
/** @var app\models\Menor[] $menores */
/** @var app\models\Usuario[] $usuarios */
/** @var int $idCustodia */
/** @var int $mes */
/** @var int $anio */
/** @var array $filtros */

use app\models\EventoCalendario;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Calendario Compartido';

// colores y etiquetas por tipo de evento
$tipoMeta = [
    EventoCalendario::TIPO_TURNO => ['label' => 'Turno', 'colorClass' => 'text-primary', 'style' => ''],
    EventoCalendario::TIPO_INTERCAMBIO => ['label' => 'Intercambio', 'colorClass' => 'text-success', 'style' => ''],
    EventoCalendario::TIPO_VACACIONES => ['label' => 'Vacaciones', 'colorClass' => 'text-info', 'style' => ''],
    EventoCalendario::TIPO_CITA => ['label' => 'Cita', 'colorClass' => 'text-danger', 'style' => ''],
    EventoCalendario::TIPO_ACTIVIDAD => ['label' => 'Actividad', 'colorClass' => '', 'style' => 'color: #E67E22;'],
];

// Agrupar eventos por día (año-mes-dia)
$eventosPorDia = [];
foreach ($eventos as $ev) {
    if ($ev->fInicio) {
        $fechaKey = date('Y-m-d', strtotime($ev->fInicio));
        $eventosPorDia[$fechaKey][] = $ev;
    }
}

// calculos de mes actual para la cuadricula
$mesesEs = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];
$primerDiaMes = sprintf('%04d-%02d-01', $anio, $mes);
$timestampInicio = strtotime($primerDiaMes);
$diasEnMes = (int) date('t', $timestampInicio);
$diaSemanaInicio = (int) date('N', $timestampInicio); // 1 (lunes) .. 7 (domingo)
$hoy = date('Y-m-d');

$mesAnt = $mes - 1;
$anioAnt = $anio;
if ($mesAnt < 1) {
    $mesAnt = 12;
    $anioAnt--;
}
$mesSig = $mes + 1;
$anioSig = $anio;
if ($mesSig > 12) {
    $mesSig = 1;
    $anioSig++;
}
$diasMesAnt = (int) date('t', strtotime(sprintf('%04d-%02d-01', $anioAnt, $mesAnt)));
?>

<!-- Formato del PDF -->
<style>
@media print {
    @page {
        size: landscape;
        margin: 8mm;
    }

    body {
        zoom: 0.95;
    }

    header, footer, .modal, .breadcrumb, .btn-group, #tabsVistaCalendario, .d-print-none {
        display: none !important;
    }

    .table-responsive {
        overflow: visible !important;
    }

    table {
        min-width: 0 !important;
        width: 100% !important;
    }

    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>
<!-- Cabecera de la página -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 d-print-none">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold mb-0">Calendario Compartido</h1>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-danger btn-sm px-3" title="Exportar vista filtrada a PDF" onclick="window.print()">
            <i class="bi bi-file-earmark-pdf me-1"></i> Exportar calendario a PDF
        </button>
        <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalProponerCambio">
            <i class="bi bi-plus-circle me-1"></i> Proponer cambio / evento
        </button>
    </div>
</div>

<!-- Filtro por menor, tipo de evento, rango de fechas y progenitor -->
<div class="card card-soft p-3 mb-4 d-print-none">
    <form method="get" action="<?= Url::to(['calendario/index']) ?>" class="row g-2 align-items-end small">
        <input type="hidden" name="r" value="calendario/index">
        <input type="hidden" name="mes" value="<?= $mes ?>">
        <input type="hidden" name="anio" value="<?= $anio ?>">

        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Menor</label>
            <select name="idMenor" class="form-select form-select-sm">
                <option value="">Todos</option>
                <?php foreach ($menores as $m): ?>
                    <option value="<?= $m->idMenor ?>" <?= ($filtros['idMenor'] == $m->idMenor) ? 'selected' : '' ?>>
                        <?= Html::encode($m->nombre . ' ' . ($m->apellidos ?? '')) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-6 col-md-3">
            <label class="form-label fw-semibold text-muted mb-1">Tipo de evento</label>
            <select name="tipo" class="form-select form-select-sm">
                <option value="">Todos los tipos</option>
                <?php foreach ($tipoMeta as $clave => $meta): ?>
                    <option value="<?= $clave ?>" <?= ($filtros['tipo'] === $clave) ? 'selected' : '' ?>>
                        <?= Html::encode($meta['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Desde</label>
            <input type="date" name="desde" class="form-control form-control-sm" value="<?= Html::encode($filtros['desde']) ?>">
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Hasta</label>
            <input type="date" name="hasta" class="form-control form-control-sm" value="<?= Html::encode($filtros['hasta']) ?>">
        </div>

        <div class="col-8 col-md-2">
            <label class="form-label fw-semibold text-muted mb-1">Progenitor / Responsable</label>
            <select name="idUsuario" class="form-select form-select-sm">
                <option value="">Todos</option>
                <?php foreach ($usuarios as $u): ?>
                    <option value="<?= $u->idUsuario ?>" <?= ($filtros['idUsuario'] == $u->idUsuario) ? 'selected' : '' ?>>
                        <?= Html::encode($u->nombre . ' ' . $u->apellidos) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-4 col-md-1 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary flex-grow-1" title="Filtrar">
                <i class="bi bi-funnel"></i>
            </button>
            <a href="<?= Url::to(['calendario/index']) ?>" class="btn btn-sm btn-light border" title="Limpiar filtros" aria-label="Limpiar filtros">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>
    </form>
</div>

<div class="row g-4">
    <!-- Calendario mensual, semanal y diario -->
    <div class="col-lg-8">
        <div class="card card-soft p-4">
            <!-- Selector de mes y formato temporal -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="btn-group btn-group-sm">
                    <a href="<?= Url::to(['calendario/index', 'mes' => $mesAnt, 'anio' => $anioAnt]) ?>" class="btn btn-light border"><i class="bi bi-chevron-left"></i></a>
                    <a href="<?= Url::to(['calendario/index', 'mes' => (int)date('n'), 'anio' => (int)date('Y')]) ?>" class="btn btn-light border fw-semibold">Este mes</a>
                    <a href="<?= Url::to(['calendario/index', 'mes' => $mesSig, 'anio' => $anioSig]) ?>" class="btn btn-light border"><i class="bi bi-chevron-right"></i></a>
                </div>

                <h2 class="h5 fw-bold mb-0"><?= $mesesEs[$mes] . ' ' . $anio ?></h2>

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
                <!-- Opción de vista Mensual -->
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
                                <?php
                                $diaActual = 1;
                                $diaSig = 1;
                                $totalCeldas = (int) (ceil(($diaSemanaInicio - 1 + $diasEnMes) / 7) * 7);

                                for ($celda = 1; $celda <= $totalCeldas; $celda++):
                                    if ($celda % 7 === 1): ?>
                                        <tr style="height: 86px;">
                                    <?php endif;

                                    $esFinSemana = ($celda % 7 === 6 || $celda % 7 === 0);

                                    if ($celda < $diaSemanaInicio):
                                        $numAnt = $diasMesAnt - ($diaSemanaInicio - $celda - 1); ?>
                                        <td class="bg-light text-muted p-1"><?= $numAnt ?></td>
                                    <?php elseif ($diaActual > $diasEnMes): ?>
                                        <td class="bg-light text-muted p-1"><?= $diaSig++ ?></td>
                                    <?php else:
                                        $fechaStr = sprintf('%04d-%02d-%02d', $anio, $mes, $diaActual);
                                        $esHoy = ($fechaStr === $hoy);
                                        $tdClass = $esHoy
                                            ? 'p-1 border-primary border-2 bg-primary-subtle bg-opacity-10'
                                            : ($esFinSemana ? 'p-1 bg-light-subtle' : 'p-1');
                                        ?>
                                        <td class="<?= $tdClass ?>">
                                            <?php if ($esHoy): ?>
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="badge bg-primary"><?= $diaActual ?></span>
                                                    <span class="text-primary fw-semibold" style="font-size: 0.7rem;">Hoy</span>
                                                </div>
                                            <?php else: ?>
                                                <div class="fw-semibold mb-1"><?= $diaActual ?></div>
                                            <?php endif; ?>

                                            <div class="d-flex flex-column align-items-start gap-1">
                                                <?php if (!empty($eventosPorDia[$fechaStr])): ?>
                                                    <?php foreach ($eventosPorDia[$fechaStr] as $ev):
                                                        $meta = $tipoMeta[$ev->tipo] ?? ['label' => ucfirst($ev->tipo), 'colorClass' => 'text-secondary', 'style' => ''];
                                                        $hora = $ev->fInicio ? date('H:i', strtotime($ev->fInicio)) : '';
                                                        $nombreUsuario = $ev->usuario ? $ev->usuario->nombre : '';
                                                        ?>
                                                        <div class="badge bg-light text-dark border text-start text-wrap text-break mw-100"
                                                             title="<?= Html::encode($hora . ' ' . $meta['label'] . ' - ' . $nombreUsuario) ?>">
                                                            <i class="bi bi-square-fill <?= $meta['colorClass'] ?> me-1" style="<?= $meta['style'] ?>"></i>
                                                            <?= Html::encode(trim($hora . ' ' . $meta['label'])) ?>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <?php $diaActual++;
                                    endif;

                                    if ($celda % 7 === 0): ?>
                                        </tr>
                                    <?php endif;
                                endfor; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Vista Semanal (para ver la lista de eventos del rango filtrado) -->
                <div class="tab-pane fade" id="vista-semanal" role="tabpanel">
                    <div class="d-flex flex-column gap-2 small">
                        <?php if (empty($eventos)): ?>
                            <div class="p-3 border rounded text-muted text-center">No hay eventos en el rango seleccionado.</div>
                        <?php else: ?>
                            <?php foreach ($eventos as $ev):
                                $meta = $tipoMeta[$ev->tipo] ?? ['label' => ucfirst($ev->tipo), 'colorClass' => 'text-secondary', 'style' => ''];
                                ?>
                                <div class="p-3 border rounded bg-light">
                                    <div class="d-flex justify-content-between fw-bold mb-1">
                                        <span><?= $ev->fInicio ? date('d/m/Y H:i', strtotime($ev->fInicio)) : 'Sin fecha' ?></span>
                                        <span class="badge bg-white text-dark border">
                                            <i class="bi bi-square-fill <?= $meta['colorClass'] ?> me-1" style="<?= $meta['style'] ?>"></i>
                                            <?= Html::encode($meta['label']) ?>
                                        </span>
                                    </div>
                                    <div class="text-muted">
                                        Menor: <strong><?= $ev->menor ? Html::encode($ev->menor->nombre) : '-' ?></strong> ·
                                        Creado por: <strong><?= $ev->usuario ? Html::encode($ev->usuario->nombre) : '-' ?></strong> ·
                                        Estado: <strong><?= Html::encode(ucfirst($ev->aprobacion ?? 'espera')) ?></strong>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Vista Diaria (para ver los eventos de hoy) -->
                <div class="tab-pane fade" id="vista-diaria" role="tabpanel">
                    <div class="border rounded p-3 bg-light mb-3 d-flex justify-content-between align-items-center">
                        <div class="fw-bold">Hoy, <?= date('d/m/Y') ?></div>
                    </div>
                    <div class="list-group small">
                        <?php if (empty($eventosPorDia[$hoy])): ?>
                            <div class="list-group-item text-muted text-center py-3">No hay eventos registrados para hoy.</div>
                        <?php else: ?>
                            <?php foreach ($eventosPorDia[$hoy] as $ev):
                                $meta = $tipoMeta[$ev->tipo] ?? ['label' => ucfirst($ev->tipo), 'colorClass' => 'text-secondary', 'style' => ''];
                                ?>
                                <div class="list-group-item d-flex gap-3 py-3">
                                    <div class="fw-bold text-muted" style="min-width: 85px;">
                                        <?= $ev->fInicio ? date('H:i', strtotime($ev->fInicio)) . ' h' : '--:--' ?>
                                    </div>
                                    <div class="flex-fill">
                                        <span class="badge bg-light text-dark border mb-1">
                                            <i class="bi bi-square-fill <?= $meta['colorClass'] ?> me-1" style="<?= $meta['style'] ?>"></i>
                                            <?= Html::encode($meta['label']) ?>
                                        </span>
                                        <div class="fw-semibold">Menor: <?= $ev->menor ? Html::encode($ev->menor->nombre) : '-' ?></div>
                                        <div class="text-muted">Propuesto por: <strong><?= $ev->usuario ? Html::encode($ev->usuario->nombre) : '-' ?></strong></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Leyenda de códigos de colores -->
            <div class="d-flex flex-wrap align-items-center gap-2 border-top pt-3 mt-3 small">
                <span class="text-muted fw-semibold me-1">Leyenda:</span>
                <?php foreach ($tipoMeta as $meta): ?>
                    <span class="badge bg-light text-dark border px-2 py-1">
                        <i class="bi bi-square-fill <?= $meta['colorClass'] ?> me-1" style="<?= $meta['style'] ?>"></i>
                        <?= Html::encode($meta['label']) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Propuestas pendientes y Próximos eventos -->
    <div class="col-lg-4">
        <div class="d-flex flex-column gap-4">

            <!-- Bandeja de propuestas pendientes -->
            <div class="card card-soft p-4 d-print-none">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h2 class="h6 fw-bold mb-0">Propuestas Pendientes</h2>
                    <span class="badge bg-light text-muted border rounded-pill"><?= count($pendientes) ?> en espera</span>
                </div>
                <p class="text-muted small mb-3">Eventos que requieren aprobación</p>

                <div class="d-flex flex-column gap-2">
                    <?php if (empty($pendientes)): ?>
                        <div class="p-3 rounded bg-light border small text-muted text-center">No hay propuestas pendientes.</div>
                    <?php else: ?>
                        <?php foreach ($pendientes as $p):
                            $meta = $tipoMeta[$p->tipo] ?? ['label' => ucfirst($p->tipo), 'colorClass' => 'text-secondary', 'style' => ''];
                            ?>
                            <div class="p-3 rounded bg-light border">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge bg-white text-dark border">
                                        <i class="bi bi-square-fill <?= $meta['colorClass'] ?> me-1" style="<?= $meta['style'] ?>"></i>
                                        <?= Html::encode($meta['label']) ?>
                                    </span>
                                    <span class="text-muted small">
                                        <?= $p->fInicio ? date('d/m/Y H:i', strtotime($p->fInicio)) : 'Sin fecha' ?>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-start gap-2 mt-2">
                                    <div class="small">
                                        <div class="fw-semibold text-dark">
                                            <?= $p->menor ? Html::encode($p->menor->nombre) : 'Menor' ?>
                                        </div>
                                        <div class="text-muted">
                                            Propuesto por <strong><?= $p->usuario ? Html::encode($p->usuario->nombre) : '-' ?></strong>
                                        </div>
                                    </div>
                                    <?php if ((int) $p->idUsuario === (int) Yii::$app->user->id): ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle flex-shrink-0">
                                            Esperando respuesta
                                        </span>
                                    <?php else: ?>
                                        <div class="d-flex gap-1 flex-shrink-0">
                                            <?= Html::beginForm(['calendario/responder', 'id' => $p->idEvento, 'accion' => 'aprobar'], 'post', ['class' => 'd-inline']) ?>
                                            <button type="submit" class="btn btn-sm btn-success" title="Aceptar propuesta">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <?= Html::endForm() ?>

                                            <?= Html::beginForm(['calendario/responder', 'id' => $p->idEvento, 'accion' => 'denegar'], 'post', ['class' => 'd-inline']) ?>
                                            <button type="submit" class="btn btn-sm btn-danger" title="Rechazar propuesta">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                            <?= Html::endForm() ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Proximos eventos aprobados -->
            <div class="card card-soft p-4">
                <h2 class="h6 fw-bold mb-3">Próximos Eventos</h2>

                <div class="d-flex flex-column gap-3 small">
                    <?php if (empty($proximos)): ?>
                        <div class="text-muted text-center">No hay próximos eventos aprobados.</div>
                    <?php else: ?>
                        <?php foreach ($proximos as $pr):
                            $meta = $tipoMeta[$pr->tipo] ?? ['label' => ucfirst($pr->tipo), 'colorClass' => 'text-secondary', 'style' => ''];
                            $ts = $pr->fInicio ? strtotime($pr->fInicio) : time();
                            ?>
                            <div class="d-flex align-items-start gap-3 border-bottom pb-2">
                                <div class="bg-light border rounded p-2 text-center fw-bold text-dark" style="min-width: 48px;">
                                    <div class="text-muted text-uppercase" style="font-size: 0.7rem;"><?= substr($mesesEs[(int)date('n', $ts)], 0, 3) ?></div>
                                    <div class="fs-6 lh-1"><?= date('d', $ts) ?></div>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">
                                        <i class="bi bi-square-fill <?= $meta['colorClass'] ?> me-1" style="<?= $meta['style'] ?>"></i>
                                        <?= Html::encode($meta['label']) ?> (<?= date('H:i', $ts) ?> h)
                                    </div>
                                    <div class="text-muted">
                                        <?= $pr->menor ? Html::encode($pr->menor->nombre) : '-' ?> ·
                                        <?= $pr->usuario ? Html::encode($pr->usuario->nombre) : '-' ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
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
            <?= Html::beginForm(['calendario/crear'], 'post') ?>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tipo de evento *</label>
                            <select name="tipo" class="form-select" required>
                                <option value="<?= EventoCalendario::TIPO_TURNO ?>">Turno de custodia</option>
                                <option value="<?= EventoCalendario::TIPO_INTERCAMBIO ?>">Intercambio / Entrega</option>
                                <option value="<?= EventoCalendario::TIPO_VACACIONES ?>">Vacaciones</option>
                                <option value="<?= EventoCalendario::TIPO_CITA ?>">Cita médica / escolar</option>
                                <option value="<?= EventoCalendario::TIPO_ACTIVIDAD ?>">Actividad extraescolar</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Menor asociado *</label>
                            <select name="idMenor" class="form-select" required>
                                <?php foreach ($menores as $m): ?>
                                    <option value="<?= $m->idMenor ?>">
                                        <?= Html::encode($m->nombre . ' ' . ($m->apellidos ?? '')) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Fecha y hora de inicio *</label>
                            <input type="datetime-local" name="fInicio" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Fecha y hora de fin</label>
                            <input type="datetime-local" name="fFin" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Enviar propuesta</button>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>