<?php
/** @var yii\web\View $this */
use yii\helpers\Url;
use yii\helpers\Html;

$idHijoActual = Yii::$app->session->get('idHijo');
$idHilo=Yii::$app->request->get('idHilo');

$this->title = 'Mensajería por Temas';

$coloresTema = [
    'salud'       => 'class="bi bi-square-fill text-danger me-1"',
    'educacion'   => 'class="bi bi-square-fill text-primary me-1"',
    'actividades' => 'class="bi bi-square-fill me-1" style="color: #E67E22;"',
    'calendario'  => 'class="bi bi-square-fill text-info me-1"',
    'gastos'      => 'class="bi bi-square-fill text-success me-1"',
    'general'     => 'class="bi bi-square-fill text-secondary me-1"',
];
?>

<!-- Cabecera de la página -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold mb-0">Mensajería por Temas</h1>
        </div>
        <p class="text-muted small mb-0">Comunicaciones del acuerdo de: 
            <strong>
                <?php if (!empty($idHijoActual) && isset($hijos[$idHijoActual])): ?>
                    <?= Html::encode($hijos[$idHijoActual]['nombre'] . ' ' . $hijos[$idHijoActual]['apellidos']) ?>
                <?php else: ?>
                    Todos los menores
                <?php endif; ?>
            </strong>
        </p>
            <?= Html::beginForm(['site/cambiar-hijo-mensaje'],'post',['class' => 'd-flex align-items-center'])?>  
                <?php if(!empty($hijos)):?>
                    <select name="idHijo" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="0" <?= empty($idHijoActual) ? 'selected' : '' ?>>Todos los hilos</option>
                        <?php foreach($hijos as $hijo): ?>
                            <option value="<?= $hijo['idMenor'] ?>" <?= ($idHijoActual == $hijo['idMenor']) ? 'selected' : '' ?>>
                                <?= Html::encode($hijo['nombre'].' '.$hijo['apellidos']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                <?php endif?>
            <?= Html::endForm()?>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalNuevoHilo">
            <i class="bi bi-plus-circle me-1"></i> Nuevo hilo
        </button>
    </div>
</div>

<!-- Filtros de hilos: búsqueda, tema, menor y estado -->
<div class="card card-soft p-3 mb-4">
    <form action="<?= Url::to(['mensaje/mensajes']) ?>" method="get">
        <input type="hidden" name="r" value="mensaje/mensajes">
        <div class="row g-2 align-items-end small">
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
                    <option value="1">Sí</option>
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
            <div class="col-4 col-md-2 d-flex gap-2">
                <a href="<?= Url::to(['mensaje/mensajes']) ?>" class="btn btn-sm btn-light border w-100" title="Limpiar filtros" aria-label="Limpiar filtros">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
                <button type="submit" class="btn btn-sm btn-primary w-100" title="Aplicar filtros" aria-label="Aplicar filtros">
                    Filtrar
                </button>
            </div>
        </div>
    </form>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-soft p-3 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <h2 class="h6 fw-bold mb-0">Hilos de conversación</h2>
                <?php $numHilos = count($hilos); ?>
                <span class="badge bg-light text-muted border rounded-pill">
                    <?= $numHilos ?> <?= $numHilos === 1 ? 'hilo' : 'hilos' ?>
                </span>
            </div>

            <div class="d-flex flex-column gap-2 flex-grow-1 small">
                <?php if (!empty($hilos)): ?>
                    <?php foreach ($hilos as $hilo): ?>
                        <?php
                        $iconoTema = $coloresTema[strtolower($hilo['tipo'])] ?? $coloresTema['general'];
                        $ultimo = $hilo->ultimoMensaje;
                        ?>
                        <a href="<?= Url::to(['/mensaje/mensajes', 'idHilo' => $hilo['idHilo']]) ?>" class="text-decoration-none text-dark p-3 rounded border border-primary bg-primary-subtle bg-opacity-10">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                <span class="fw-bold text-truncate">
                                    <i <?= $iconoTema ?> title="<?= Html::encode($hilo['tipo']) ?>"></i><?= Html::encode(ucfirst($hilo['tipo'])) ?>
                                </span>
                                <?php $claseEstado = $hilo['estado'] === 'activo' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'; ?>
                                <span class="badge <?= $claseEstado ?> flex-shrink-0"><?= Html::encode(ucfirst($hilo['estado'])) ?></span>
                            </div>
                            <div class="text-muted text-truncate mb-1">
                                <?= $ultimo ? Html::encode($ultimo->contenido) : 'Sin mensajes todavía' ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 0.72rem;">
                                <span><i class="bi bi-person-fill me-1"></i><?= !empty($hilo['menor']) ? 'Incluye menor' : 'No incluye menor' ?></span>
                                <span>
                                    <?= $ultimo ? Yii::$app->formatter->asDatetime($ultimo->fecha, 'php:d M · H:i \h') : '—' ?>
                                </span>
                            </div>
                        </a>
                    <?php endforeach ?>
                <?php endif ?>
                <?php if(empty($hilos)):?>
                    <p>Inicia una conversación.</p>
                <?php endif?>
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
        <?php if(!empty($mensajes)):?>
        <div class="card card-soft d-flex flex-column h-100">
            <!-- Cabecera del hilo activo -->
            <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <?php $iconoTemaActivo = $coloresTema[strtolower($hilos[$idHilo]['tipo'])] ?? $coloresTema['general']; ?>
                        <i <?= $iconoTemaActivo ?> title="<?= Html::encode($hilos[$idHilo]['tipo']) ?>"></i>
                        <h2 class="h6 fw-bold mb-0"><?= Html::encode(ucfirst($hilos[$idHilo]['tipo'])) ?></h2>
                        <?php $claseEstadoActivo = $hilos[$idHilo]['estado'] === 'activo' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'; ?>
                        <span class="badge <?= $claseEstadoActivo ?> flex-shrink-0"><?= Html::encode(ucfirst($hilos[$idHilo]['estado'])) ?></span>
                    </div>
                    <div class="text-muted small mt-1">
                        <?php if($hilos[$idHilo]['menor']):?>
                            Incluye al menor
                        <?php else: ?>
                            No incluye al menor
                        <?php endif?>
                    </div>
                </div>
            <?php if ($hilos[$idHilo]['estado'] === 'activo'): ?>
                <a href="<?= Url::to(['mensaje/cerrar', 'idHilo' => $idHilo]) ?>" class="btn btn-sm btn-light border" title="Cerrar hilo">
                    <i class="bi bi-archive me-1"></i> Cerrar hilo
                </a>
            <?php endif ?>
            </div>

            <!-- Aviso -->
            <div class="px-3 py-2 bg-light border-bottom small text-muted">
                <i class="bi bi-shield-lock me-1"></i>Para evitar malentendidos y garantizar la integridad del historial, los mensajes enviados no se podrán editar ni borrar una vez publicados (pudiendo únicamente añadir mensajes aclaratorios posteriores)
            </div>

            <!-- Listado de mensajes del hilo -->
                <div class="p-4 d-flex flex-column gap-3 flex-grow-1 small" style="max-height: 460px; overflow-y: auto;">
                    <?php foreach($mensajes as $mensaje):?>
                        <?php if($mensaje['emisor']!=Yii::$app->user->id):?>
                            <div class="p-3 border bg-light" style="max-width: 85%;">
                                <div class="d-flex justify-content-between align-items-center gap-3 mb-1">
                                    <?php
                                    $nombreEmisor = $mensaje->emisor0
                                        ? trim($mensaje->emisor0->nombre . ' ' . ($mensaje->emisor0->apellidos ?? ''))
                                        : 'Usuario';
                                    ?>
                                    <span class="fw-bold text-dark"><?= Html::encode($nombreEmisor) ?></span>
                                    <span class="text-muted" style="font-size: 0.72rem;"><?= Yii::$app->formatter->asDatetime($mensaje['fecha'], 'php:d M · H:i \h') ?></span>
                                </div>
                                <p class="mb-2 text-dark">
                                    <?= Html::encode($mensaje['contenido'])?>
                                </p>
                            </div>
                        <?php else:?>
                            <div class="p-3 border border-primary-subtle bg-primary-subtle bg-opacity-10 align-self-end" style="max-width: 85%;">
                                <div class="d-flex justify-content-between align-items-center gap-3 mb-1">
                                    <?php
                                    $miUsuario = Yii::$app->user->identity;
                                    $miNombre = $miUsuario
                                        ? trim($miUsuario->nombre . ' ' . ($miUsuario->apellidos ?? '')) . ' (Tú)'
                                        : 'Tú';
                                    ?>
                                    <span class="fw-bold text-dark"><?= Html::encode($miNombre) ?></span>
                                    <span class="text-muted" style="font-size: 0.72rem;"><?= Yii::$app->formatter->asDatetime($mensaje['fecha'], 'php:d M · H:i \h') ?></span>
                                </div>
                                <p class="mb-2 text-dark">
                                    <?= Html::encode($mensaje['contenido']) ?>
                                </p>
                                <div class="text-muted text-end" style="font-size: 0.72rem;">
                                    <?php if (!empty($mensaje['fVisto'])): ?>
                                        <i class="bi bi-check2-all text-primary me-1"></i>
                                        Visto el <?= Yii::$app->formatter->asDatetime($mensaje['fVisto'], 'php:d M Y \a \l\a\s H:i') ?> h
                                    <?php else: ?>
                                        <i class="bi bi-check2 me-1"></i>Enviado
                                    <?php endif ?>
                                </div>
                            </div>
                        <?php endif?>
                    <?php endforeach ?>
                </div>

            <?php if ($hilos[$idHilo]['estado'] === 'activo'): ?>
                <!-- Formulario para enviar nuevo mensaje -->
                <div class="p-3 border-top bg-light">
                    <form action="<?= Url::to(['mensaje/enviar']) ?>" method="post">
                        <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                        <input type="hidden" name="Mensaje[idHilo]" value="<?= $idHilo ?>">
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
            <?php else: ?>
                <div class="p-3 border-top bg-light text-center text-muted small">
                    <i class="bi bi-lock me-1"></i> Este hilo está cerrado y no admite nuevos mensajes.
                </div>
            <?php endif; ?>
        </div>
        <?php else: ?>
            <div class="d-flex flex-column justify-content-center align-items-center text-center h-100 p-5 text-muted bg-light rounded border">
                <i class="bi bi-chat-square-text fs-1 mb-3 opacity-50"></i>
                <h6 class="fw-semibold mb-1">Ningún hilo seleccionado</h6>
                <p class="small mb-0">
                    Selecciona una conversación de la lista para ver los mensajes o crea un nuevo hilo.
                </p>
            </div>
        <?php endif; ?>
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
            <form action="<?= Url::to(['/mensaje/crear']) ?>" method="post">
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
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Asociar menor *</label>
                                <?php if(!empty($hijos)):?>
                                    <select name="HiloComunicacion[idMenor]" class="form-select form-select-sm">
                                        <?php foreach($hijos as $hijo): ?>
                                            <option value="<?= $hijo['idMenor'] ?>">
                                                <?= Html::encode($hijo['nombre'].' '.$hijo['apellidos']) ?>
                                            </option>
                                        <?php endforeach ?>
                                    </select>
                                <?php endif?>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="HiloComunicacion[menor]" value="1" id="checkMenorHilo" checked>
                                <label class="form-check-label small fw-semibold" for="checkMenorHilo">
                                    Asociar al menor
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