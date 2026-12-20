<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $agreements */
/** @var int|null $active */

$this->title = 'Acuerdos de custodia';
?>

<header class="mb-4">
    <h1 class="h2 fw-bold mb-1">Acuerdos de custodia</h1>
    <p class="text-body-secondary mb-0">Crea un acuerdo o únete a uno con su código de invitación.</p>
</header>

<?php if ($agreements !== []): ?>
    <section class="card card-soft p-4 mb-4" aria-labelledby="your-agreements">
        <h2 class="h5 fw-bold mb-3" id="your-agreements">Tus acuerdos</h2>
        <ul class="list-group list-group-flush">
            <?php foreach ($agreements as $agreement): ?>
                <li class="list-group-item px-0 py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="fw-semibold"><?= Html::encode($agreement['name']) ?></span>
                        <?php if ($agreement['id'] === $active): ?>
                            <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis ms-1">Activo</span>
                        <?php endif; ?>
                        <div class="small text-body-secondary">
                            Código <code><?= Html::encode($agreement['code'] ?? '—') ?></code>
                            <span class="mx-1">·</span><?= Html::encode(ucfirst((string) $agreement['rol'])) ?>
                            <span class="mx-1">·</span><?= Html::encode(ucfirst((string) $agreement['estado'])) ?>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php if ($agreement['id'] !== $active): ?>
                            <?= Html::beginForm(['panel/seleccionar']) ?>
                            <?= Html::hiddenInput('idCustodia', (string) $agreement['id']) ?>
                            <?= Html::submitButton('Seleccionar', ['class' => 'btn btn-sm btn-outline-primary']) ?>
                            <?= Html::endForm() ?>
                        <?php else: ?>
                            <?= Html::a('Menores y responsables', ['panel/menores'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                            <?= Html::a('Ver listas', ['panel/listas'], ['class' => 'btn btn-sm btn-primary']) ?>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<div class="row g-4">
    <section class="col-lg-6" aria-labelledby="create-agreement">
        <div class="card card-soft h-100 p-4">
            <h2 class="h5 fw-bold mb-3" id="create-agreement">Crear un acuerdo</h2>
            <p class="small text-body-secondary">Se generará un código de invitación para compartirlo con el otro progenitor.</p>
            <?= Html::beginForm(['panel/grupo']) ?>
            <?= Html::hiddenInput('operacion', 'crear') ?>
            <div class="mb-3">
                <?= Html::label('Tu porcentaje de gastos', 'porcentaje-acuerdo', ['class' => 'form-label']) ?>
                <div class="input-group">
                    <?= Html::input('number', 'porcentaje', '50', [
                        'id' => 'porcentaje-acuerdo', 'class' => 'form-control', 'min' => 0, 'max' => 100, 'step' => '0.01', 'required' => true,
                    ]) ?>
                    <span class="input-group-text">%</span>
                </div>
            </div>
            <div class="form-check mb-3">
                <?= Html::checkbox('cuenta', false, ['id' => 'cuenta-conjunta', 'class' => 'form-check-input', 'value' => '1']) ?>
                <?= Html::label('Disponemos de una cuenta conjunta', 'cuenta-conjunta', ['class' => 'form-check-label']) ?>
            </div>
            <div class="mb-4">
                <?= Html::label('IBAN de la cuenta conjunta', 'iban-acuerdo', ['class' => 'form-label']) ?>
                <?= Html::textInput('iban', '', [
                    'id' => 'iban-acuerdo', 'class' => 'form-control', 'maxlength' => 40, 'autocomplete' => 'off',
                    'placeholder' => 'ES00 0000 0000 00 0000000000', 'aria-describedby' => 'ayuda-iban',
                ]) ?>
                <div class="form-text" id="ayuda-iban">Obligatorio si marcas la cuenta conjunta.</div>
            </div>
            <?= Html::submitButton('Crear y seleccionar', ['class' => 'btn btn-primary']) ?>
            <?= Html::endForm() ?>
        </div>
    </section>

    <section class="col-lg-6" aria-labelledby="join-agreement">
        <div class="card card-soft h-100 p-4">
            <h2 class="h5 fw-bold mb-3" id="join-agreement">Unirse con un código</h2>
            <p class="small text-body-secondary">Si ya perteneces al acuerdo, el código solo lo selecciona.</p>
            <?= Html::beginForm(['panel/grupo']) ?>
            <?= Html::hiddenInput('operacion', 'unir') ?>
            <div class="mb-3">
                <?= Html::label('Código de invitación', 'codigo-acuerdo', ['class' => 'form-label']) ?>
                <?= Html::textInput('codigo', '', [
                    'id' => 'codigo-acuerdo', 'class' => 'form-control text-uppercase', 'required' => true, 'maxlength' => 20,
                    'autocomplete' => 'off',
                ]) ?>
            </div>
            <div class="mb-4">
                <?= Html::label('Mi papel en el acuerdo', 'rol-acuerdo', ['class' => 'form-label']) ?>
                <?= Html::dropDownList('rol', 'progenitor', ['progenitor' => 'Progenitor', 'responsable' => 'Responsable'], [
                    'id' => 'rol-acuerdo', 'class' => 'form-select',
                ]) ?>
            </div>
            <?= Html::submitButton('Unirme o seleccionar', ['class' => 'btn btn-outline-primary']) ?>
            <?= Html::endForm() ?>
        </div>
    </section>
</div>
