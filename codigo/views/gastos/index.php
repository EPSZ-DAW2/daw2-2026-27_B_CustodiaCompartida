<?php
/** @var yii\web\View $this */
/** @var app\models\GastoCompartido[] $movimientos */
/** @var yii\data\Pagination $paginacion */
/** @var array<string,string> $filtros */
/** @var bool $filtrosActivos */
/** @var array<int, array{id:int,nombre:string,pct:float}> $progenitores */
/** @var array{activa:bool,iban:?string} $cuenta */
/** @var array|null $saldoCuenta */
/** @var array $reembolso */
/** @var array $resumen */
/** @var bool $esProgenitor */
/** @var int $idUsuario */
/** @var app\models\GastoCompartido $nuevo */
/** @var bool $abrirFormulario */

use app\models\GastoCompartido;
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Gastos';

$eur = static fn (float $v): string => number_format($v, 2, ',', '.') . ' €';
$nombre = static fn (int $id): string => $progenitores[$id]['nombre'] ?? ('Usuario ' . $id);
$fecha = static fn (?string $f): string => $f ? date('d/m/Y', (int) strtotime($f)) : '—';
$colorEstado = [
    GastoCompartido::EST_PENDIENTE => 'warning',
    GastoCompartido::EST_APROBADO => 'success',
    GastoCompartido::EST_DISPUTADO => 'danger',
    GastoCompartido::EST_LIQUIDADO => 'secondary',
];
$error = static fn (string $attr): string => $nuevo->hasErrors($attr)
    ? '<div class="invalid-feedback d-block">' . Html::encode($nuevo->getFirstError($attr)) . '</div>'
    : '';
$esAcreedor = ($reembolso['neto'][$idUsuario] ?? 0) > 0;
$todoAlDia = $reembolso['transferencias'] === [];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Gastos</h1>
        <p class="text-body-secondary small mb-0">Gastos y movimientos del acuerdo activo, con validación, disputa y liquidación.</p>
    </div>
    <?php if ($esProgenitor): ?>
        <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#form-movimiento"
                aria-expanded="<?= $abrirFormulario ? 'true' : 'false' ?>" aria-controls="form-movimiento">
            <i class="bi bi-plus-circle me-1"></i>Registrar movimiento
        </button>
    <?php else: ?>
        <span class="badge text-bg-light border">Solo lectura: eres responsable del acuerdo</span>
    <?php endif; ?>
</div>

<?php if ($esProgenitor): ?>
<div class="collapse <?= $abrirFormulario ? 'show' : '' ?> mb-4" id="form-movimiento">
    <div class="card card-soft">
        <div class="card-body">
            <h2 class="h5 fw-bold mb-3">Nuevo movimiento</h2>
            <?= Html::beginForm(['gastos/crear'], 'post', ['enctype' => 'multipart/form-data', 'novalidate' => true]) ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="g-tipo">Tipo de movimiento</label>
                    <select name="GastoCompartido[tipo]" id="g-tipo" class="form-select" required>
                        <?php foreach (GastoCompartido::TIPOS as $valor => $etiqueta): ?>
                            <?php $bloqueado = $valor !== GastoCompartido::TIPO_INDIVIDUAL && !$cuenta['activa']; ?>
                            <option value="<?= Html::encode($valor) ?>" <?= $nuevo->tipo === $valor ? 'selected' : '' ?> <?= $bloqueado ? 'disabled' : '' ?>>
                                <?= Html::encode($etiqueta . ($bloqueado ? ' (el acuerdo no tiene cuenta conjunta)' : '')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?= $error('tipo') ?>
                </div>
                <div class="col-md-4" id="g-categoria-box">
                    <label class="form-label" for="g-categoria">Categoría</label>
                    <select name="GastoCompartido[categoria]" id="g-categoria" class="form-select">
                        <option value="">Elige una categoría…</option>
                        <?php foreach (GastoCompartido::CATEGORIAS as $valor => $etiqueta): ?>
                            <option value="<?= Html::encode($valor) ?>" <?= $nuevo->categoria === $valor ? 'selected' : '' ?>><?= Html::encode($etiqueta) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= $error('categoria') ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="g-fecha">Fecha</label>
                    <input type="date" name="GastoCompartido[fecha]" id="g-fecha" class="form-control"
                           value="<?= Html::encode((string) $nuevo->fecha) ?>" max="<?= date('Y-m-d') ?>" required>
                    <?= $error('fecha') ?>
                </div>
                <div class="col-md-8">
                    <label class="form-label" for="g-concepto">Concepto</label>
                    <input type="text" name="GastoCompartido[concepto]" id="g-concepto" class="form-control" maxlength="150"
                           value="<?= Html::encode((string) $nuevo->concepto) ?>" placeholder="Ej.: Libros de texto" required>
                    <?= $error('concepto') ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="g-cantidad">Importe (€)</label>
                    <input type="text" inputmode="decimal" name="GastoCompartido[cantidad]" id="g-cantidad" class="form-control"
                           value="<?= Html::encode((string) $nuevo->cantidad) ?>" placeholder="0,00" required>
                    <?= $error('cantidad') ?>
                </div>
                <div class="col-12">
                    <label class="form-label" for="g-archivo">Recibo o factura <span class="text-body-secondary">(PDF, JPG o PNG, máx. 5 MB; opcional)</span></label>
                    <input type="file" name="archivo" id="g-archivo" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <?= $error('ruta') ?>
                </div>
            </div>
            <p class="small text-body-secondary mt-3 mb-3">
                El movimiento queda <strong>pendiente de revisión</strong>: lo aprueba o lo disputa otro progenitor del acuerdo.
            </p>
            <button type="submit" class="btn btn-primary">Guardar movimiento</button>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>
<script>
    // Las aportaciones a la cuenta conjunta no llevan categoría.
    (function () {
        var tipo = document.getElementById('g-tipo'), caja = document.getElementById('g-categoria-box');
        if (!tipo || !caja) { return; }
        function ajustar() { caja.style.display = tipo.value === 'Ingreso_Aportacion' ? 'none' : ''; }
        tipo.addEventListener('change', ajustar); ajustar();
    })();
</script>
<?php endif; ?>

<div class="row g-3 mb-4">
    <!-- Reembolso automático -->
    <div class="col-lg-4">
        <div class="card card-soft h-100">
            <div class="card-body">
                <h2 class="h6 fw-bold text-uppercase text-body-secondary mb-3"><i class="bi bi-arrow-left-right me-1"></i>Reembolso entre progenitores</h2>
                <?php if ($todoAlDia): ?>
                    <p class="mb-1 fw-semibold">Estáis al día</p>
                    <p class="small text-body-secondary mb-0">No hay reembolsos pendientes de gastos aprobados.</p>
                <?php else: ?>
                    <?php foreach ($reembolso['transferencias'] as $t): ?>
                        <p class="mb-2">
                            <strong><?= Html::encode($nombre($t['de'])) ?></strong> debe
                            <span class="fs-5 fw-bold"><?= Html::encode($eur($t['importe'])) ?></span>
                            a <strong><?= Html::encode($nombre($t['a'])) ?></strong>
                        </p>
                    <?php endforeach; ?>
                    <p class="small text-body-secondary mb-3">
                        Calculado con <?= count($reembolso['ids']) ?> gasto(s) individual(es) aprobado(s) por <?= Html::encode($eur($reembolso['total'])) ?>,
                        repartidos así:
                        <?= Html::encode(implode(' · ', array_map(static fn (array $p): string => $p['nombre'] . ' ' . rtrim(rtrim(number_format($p['pct'], 2, ',', ''), '0'), ',') . ' %', $progenitores))) ?>.
                    </p>
                    <?php if ($esProgenitor && $esAcreedor): ?>
                        <?= Html::beginForm(['gastos/liquidar'], 'post', ['onsubmit' => "return confirm('¿Confirmas que has recibido el reembolso? Los gastos quedarán marcados como liquidados.');"]) ?>
                        <?php foreach ($reembolso['ids'] as $idGasto): ?>
                            <?= Html::hiddenInput('ids[]', (string) $idGasto) ?>
                        <?php endforeach; ?>
                        <button class="btn btn-sm btn-success" type="submit"><i class="bi bi-check2-circle me-1"></i>Confirmar liquidación</button>
                        <?= Html::endForm() ?>
                    <?php elseif ($esProgenitor): ?>
                        <p class="small text-body-secondary mb-0">La liquidación la confirma quien recibe el reembolso.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Cuenta conjunta -->
    <div class="col-lg-4">
        <div class="card card-soft h-100">
            <div class="card-body">
                <h2 class="h6 fw-bold text-uppercase text-body-secondary mb-3"><i class="bi bi-bank me-1"></i>Cuenta conjunta</h2>
                <?php if ($saldoCuenta !== null): ?>
                    <p class="fs-3 fw-bold mb-1 <?= $saldoCuenta['saldo'] < 0 ? 'text-danger' : '' ?>"><?= Html::encode($eur($saldoCuenta['saldo'])) ?></p>
                    <p class="small text-body-secondary mb-2">Saldo = aportaciones aprobadas − cargos aprobados</p>
                    <ul class="list-unstyled small mb-0">
                        <li>Aportaciones: <strong><?= Html::encode($eur($saldoCuenta['aportaciones'])) ?></strong></li>
                        <li>Cargos: <strong><?= Html::encode($eur($saldoCuenta['cargos'])) ?></strong></li>
                        <li>Pendiente de revisar: <strong><?= Html::encode($eur($saldoCuenta['pendiente'])) ?></strong></li>
                        <?php if ($cuenta['iban']): ?><li class="mt-1">IBAN: <span class="font-monospace"><?= Html::encode($cuenta['iban']) ?></span></li><?php endif; ?>
                    </ul>
                <?php else: ?>
                    <p class="mb-1 fw-semibold">Sin cuenta conjunta</p>
                    <p class="small text-body-secondary mb-0">Este acuerdo no tiene cuenta conjunta, así que solo se registran gastos individuales.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Estado de la revisión -->
    <div class="col-lg-4">
        <div class="card card-soft h-100">
            <div class="card-body">
                <h2 class="h6 fw-bold text-uppercase text-body-secondary mb-3"><i class="bi bi-clipboard-check me-1"></i>Revisión de movimientos</h2>
                <ul class="list-unstyled mb-3">
                    <?php foreach (GastoCompartido::ESTADOS as $codigo => $etiqueta): ?>
                        <li class="d-flex justify-content-between align-items-center mb-1">
                            <a class="text-decoration-none" href="<?= Html::encode(\yii\helpers\Url::to(['gastos/index', 'estado' => $codigo])) ?>"><?= Html::encode($etiqueta) ?></a>
                            <span class="badge rounded-pill text-bg-<?= $colorEstado[$codigo] ?>"><?= (int) $resumen['porEstado'][$codigo] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="small mb-0">Gastado (aprobado o liquidado): <strong><?= Html::encode($eur($resumen['totalGastado'])) ?></strong></p>
            </div>
        </div>
    </div>
</div>

<?php if ($resumen['totalGastado'] > 0): ?>
<details class="card card-soft mb-4">
    <summary class="card-body py-2 fw-semibold" style="cursor:pointer">Gasto por categoría</summary>
    <div class="card-body border-top pt-3">
        <div class="row g-2">
            <?php foreach (GastoCompartido::CATEGORIAS as $codigo => $etiqueta): ?>
                <?php if ($resumen['porCategoria'][$codigo] > 0): ?>
                    <div class="col-6 col-md-3">
                        <div class="small text-body-secondary"><?= Html::encode($etiqueta) ?></div>
                        <div class="fw-semibold"><?= Html::encode($eur($resumen['porCategoria'][$codigo])) ?></div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</details>
<?php endif; ?>

<!-- Filtros -->
<div class="card card-soft mb-3">
    <div class="card-body">
        <?= Html::beginForm(['gastos/index'], 'get', ['class' => 'row g-2 align-items-end']) ?>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1" for="f-tipo">Tipo</label>
            <select name="tipo" id="f-tipo" class="form-select form-select-sm">
                <option value="">Todos</option>
                <?php foreach (GastoCompartido::TIPOS as $v => $e): ?>
                    <option value="<?= Html::encode($v) ?>" <?= $filtros['tipo'] === $v ? 'selected' : '' ?>><?= Html::encode($e) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1" for="f-cat">Categoría</label>
            <select name="categoria" id="f-cat" class="form-select form-select-sm">
                <option value="">Todas</option>
                <?php foreach (GastoCompartido::CATEGORIAS as $v => $e): ?>
                    <option value="<?= Html::encode($v) ?>" <?= $filtros['categoria'] === $v ? 'selected' : '' ?>><?= Html::encode($e) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1" for="f-estado">Estado</label>
            <select name="estado" id="f-estado" class="form-select form-select-sm">
                <option value="">Todos</option>
                <?php foreach (GastoCompartido::ESTADOS as $v => $e): ?>
                    <option value="<?= Html::encode($v) ?>" <?= $filtros['estado'] === $v ? 'selected' : '' ?>><?= Html::encode($e) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1" for="f-desde">Desde</label>
            <input type="date" name="desde" id="f-desde" class="form-control form-control-sm" value="<?= Html::encode($filtros['desde']) ?>">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1" for="f-hasta">Hasta</label>
            <input type="date" name="hasta" id="f-hasta" class="form-control form-control-sm" value="<?= Html::encode($filtros['hasta']) ?>">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1" for="f-q">Concepto</label>
            <input type="text" name="q" id="f-q" class="form-control form-control-sm" maxlength="100" value="<?= Html::encode($filtros['q']) ?>">
        </div>
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" type="submit"><i class="bi bi-funnel me-1"></i>Filtrar</button>
            <?php if ($filtrosActivos): ?>
                <a class="btn btn-sm btn-link" href="<?= Html::encode(\yii\helpers\Url::to(['gastos/index'])) ?>">Quitar filtros</a>
            <?php endif; ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<!-- Listado -->
<div class="card card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Concepto</th>
                    <th>Tipo</th>
                    <th>Categoría</th>
                    <th class="text-end">Importe</th>
                    <th>Pagado por</th>
                    <th>Estado</th>
                    <?php if ($esProgenitor): ?><th>Acciones</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php if ($movimientos === []): ?>
                <tr><td colspan="<?= $esProgenitor ? 8 : 7 ?>" class="text-center text-body-secondary py-4">
                    <?= $filtrosActivos ? 'Ningún movimiento coincide con los filtros.' : 'Todavía no hay movimientos registrados en este acuerdo.' ?>
                </td></tr>
            <?php endif; ?>
            <?php foreach ($movimientos as $m): ?>
                <?php
                $propio = (int) $m->idUsuario === $idUsuario;
                $signo = match ($m->tipo) {
                    GastoCompartido::TIPO_APORTACION => '+',
                    GastoCompartido::TIPO_CONJUNTA => '−',
                    default => '',
                };
                ?>
                <tr>
                    <td class="text-nowrap"><?= Html::encode($fecha($m->fecha)) ?></td>
                    <td>
                        <div class="fw-semibold"><?= Html::encode($m->concepto) ?></div>
                        <?php if ($m->ruta): ?>
                            <a class="small" href="<?= Html::encode(\yii\helpers\Url::to(['gastos/recibo', 'id' => $m->idMovimiento])) ?>" target="_blank" rel="noopener">
                                <i class="bi bi-paperclip"></i>Ver recibo
                            </a>
                        <?php endif; ?>
                        <?php if ($m->estado === GastoCompartido::EST_DISPUTADO && $m->motivoDisputa): ?>
                            <div class="small text-danger mt-1">
                                <i class="bi bi-exclamation-triangle me-1"></i>Motivo de la disputa<?= $m->revisor ? ' (' . Html::encode($m->revisor->nombre) . ')' : '' ?>:
                                <?= Html::encode($m->motivoDisputa) ?>
                            </div>
                        <?php elseif ($m->revisor && $m->estado !== GastoCompartido::EST_PENDIENTE): ?>
                            <div class="small text-body-secondary">Revisado por <?= Html::encode($m->revisor->nombre) ?> el <?= Html::encode($fecha($m->fRevision)) ?></div>
                        <?php endif; ?>
                        <?php if ($m->estado === GastoCompartido::EST_LIQUIDADO && $m->fLiquidacion): ?>
                            <div class="small text-body-secondary">Liquidado el <?= Html::encode($fecha($m->fLiquidacion)) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="small"><?= Html::encode($m->etiquetaTipo()) ?></td>
                    <td class="small"><?= Html::encode($m->etiquetaCategoria()) ?></td>
                    <td class="text-end text-nowrap fw-semibold <?= $m->tipo === GastoCompartido::TIPO_APORTACION ? 'text-success' : '' ?>">
                        <?= $signo ?><?= Html::encode($eur((float) $m->cantidad)) ?>
                    </td>
                    <td class="small"><?= Html::encode($m->usuario ? trim($m->usuario->nombre . ' ' . $m->usuario->apellidos) : '—') ?></td>
                    <td><span class="badge rounded-pill text-bg-<?= $colorEstado[$m->estado] ?? 'light' ?>"><?= Html::encode($m->etiquetaEstado()) ?></span></td>
                    <?php if ($esProgenitor): ?>
                    <td style="min-width: 12rem">
                        <?php if (!$propio && $m->estado === GastoCompartido::EST_PENDIENTE): ?>
                            <div class="d-flex flex-wrap gap-1 align-items-start">
                                <?= Html::beginForm(['gastos/aprobar'], 'post', ['class' => 'd-inline']) ?>
                                <?= Html::hiddenInput('id', (string) $m->idMovimiento) ?>
                                <button class="btn btn-sm btn-success" type="submit">Aprobar</button>
                                <?= Html::endForm() ?>
                                <details class="d-inline">
                                    <summary class="btn btn-sm btn-outline-danger">Disputar</summary>
                                    <?= Html::beginForm(['gastos/disputar'], 'post', ['class' => 'mt-2']) ?>
                                    <?= Html::hiddenInput('id', (string) $m->idMovimiento) ?>
                                    <textarea name="motivo" class="form-control form-control-sm mb-1" rows="2" minlength="5" maxlength="255"
                                              placeholder="Motivo de la disputa" required></textarea>
                                    <button class="btn btn-sm btn-danger" type="submit">Enviar disputa</button>
                                    <?= Html::endForm() ?>
                                </details>
                            </div>
                        <?php elseif ($propio && $m->esEditable()): ?>
                            <div class="d-flex flex-wrap gap-1">
                                <a class="btn btn-sm btn-outline-primary" href="<?= Html::encode(\yii\helpers\Url::to(['gastos/editar', 'id' => $m->idMovimiento])) ?>">
                                    <?= $m->estado === GastoCompartido::EST_DISPUTADO ? 'Corregir y reenviar' : 'Editar' ?>
                                </a>
                                <?= Html::beginForm(['gastos/eliminar'], 'post', ['class' => 'd-inline', 'onsubmit' => "return confirm('¿Eliminar este movimiento?');"]) ?>
                                <?= Html::hiddenInput('id', (string) $m->idMovimiento) ?>
                                <button class="btn btn-sm btn-outline-secondary" type="submit">Eliminar</button>
                                <?= Html::endForm() ?>
                            </div>
                        <?php else: ?>
                            <span class="text-body-secondary small">—</span>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($paginacion->pageCount > 1): ?>
        <div class="card-body border-top d-flex justify-content-center">
            <?= LinkPager::widget(['pagination' => $paginacion]) ?>
        </div>
    <?php endif; ?>
</div>
