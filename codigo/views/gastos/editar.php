<?php
/** @var yii\web\View $this */
/** @var app\models\GastoCompartido $modelo */
/** @var array{activa:bool,iban:?string} $cuenta */

use app\models\GastoCompartido;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Editar movimiento';

$error = static fn (string $attr): string => $modelo->hasErrors($attr)
    ? '<div class="invalid-feedback d-block">' . Html::encode($modelo->getFirstError($attr)) . '</div>'
    : '';
?>

<div class="mb-4">
    <a href="<?= Html::encode(Url::to(['gastos/index'])) ?>" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Volver a Gastos</a>
    <h1 class="h3 fw-bold mt-2 mb-1">Editar movimiento</h1>
    <p class="text-body-secondary small mb-0">Al guardar, el movimiento vuelve a quedar pendiente de revisión por el otro progenitor.</p>
</div>

<?php if ($modelo->estado === GastoCompartido::EST_DISPUTADO && $modelo->motivoDisputa): ?>
    <div class="alert alert-danger">
        <strong>Motivo de la disputa:</strong> <?= Html::encode($modelo->motivoDisputa) ?>
    </div>
<?php endif; ?>

<div class="card card-soft">
    <div class="card-body">
        <?= Html::beginForm(['gastos/editar', 'id' => $modelo->idMovimiento], 'post', ['enctype' => 'multipart/form-data', 'novalidate' => true]) ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="e-tipo">Tipo de movimiento</label>
                <select name="GastoCompartido[tipo]" id="e-tipo" class="form-select" required>
                    <?php foreach (GastoCompartido::TIPOS as $valor => $etiqueta): ?>
                        <?php $bloqueado = $valor !== GastoCompartido::TIPO_INDIVIDUAL && !$cuenta['activa']; ?>
                        <option value="<?= Html::encode($valor) ?>" <?= $modelo->tipo === $valor ? 'selected' : '' ?> <?= $bloqueado ? 'disabled' : '' ?>>
                            <?= Html::encode($etiqueta . ($bloqueado ? ' (el acuerdo no tiene cuenta conjunta)' : '')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= $error('tipo') ?>
            </div>
            <div class="col-md-4" id="e-categoria-box">
                <label class="form-label" for="e-categoria">Categoría</label>
                <select name="GastoCompartido[categoria]" id="e-categoria" class="form-select">
                    <option value="">Elige una categoría…</option>
                    <?php foreach (GastoCompartido::CATEGORIAS as $valor => $etiqueta): ?>
                        <option value="<?= Html::encode($valor) ?>" <?= $modelo->categoria === $valor ? 'selected' : '' ?>><?= Html::encode($etiqueta) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $error('categoria') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="e-fecha">Fecha</label>
                <input type="date" name="GastoCompartido[fecha]" id="e-fecha" class="form-control"
                       value="<?= Html::encode((string) $modelo->fecha) ?>" max="<?= date('Y-m-d') ?>" required>
                <?= $error('fecha') ?>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="e-concepto">Concepto</label>
                <input type="text" name="GastoCompartido[concepto]" id="e-concepto" class="form-control" maxlength="150"
                       value="<?= Html::encode((string) $modelo->concepto) ?>" required>
                <?= $error('concepto') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="e-cantidad">Importe (€)</label>
                <input type="text" inputmode="decimal" name="GastoCompartido[cantidad]" id="e-cantidad" class="form-control"
                       value="<?= Html::encode(is_numeric($modelo->cantidad) ? number_format((float) $modelo->cantidad, 2, ',', '') : (string) $modelo->cantidad) ?>" required>
                <?= $error('cantidad') ?>
            </div>
            <div class="col-12">
                <label class="form-label" for="e-archivo">Recibo o factura <span class="text-body-secondary">(PDF, JPG o PNG, máx. 5 MB)</span></label>
                <?php if ($modelo->ruta): ?>
                    <p class="small mb-1">
                        Recibo actual:
                        <a href="<?= Html::encode(Url::to(['gastos/recibo', 'id' => $modelo->idMovimiento])) ?>" target="_blank" rel="noopener">ver</a>.
                        Si subes otro archivo, sustituirá al actual.
                    </p>
                <?php endif; ?>
                <input type="file" name="archivo" id="e-archivo" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <?= $error('ruta') ?>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Guardar y enviar a revisión</button>
            <a href="<?= Html::encode(Url::to(['gastos/index'])) ?>" class="btn btn-outline-secondary">Cancelar</a>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>
<script>
    (function () {
        var tipo = document.getElementById('e-tipo'), caja = document.getElementById('e-categoria-box');
        if (!tipo || !caja) { return; }
        function ajustar() { caja.style.display = tipo.value === 'Ingreso_Aportacion' ? 'none' : ''; }
        tipo.addEventListener('change', ajustar); ajustar();
    })();
</script>
