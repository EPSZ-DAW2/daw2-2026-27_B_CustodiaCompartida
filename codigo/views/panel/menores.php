<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $agreement */
/** @var list<array> $children */
/** @var list<array> $members */
/** @var bool $canManage */
/** @var list<string> $bloodGroups */

$this->title = 'Menores y responsables';
$bloodOptions = ['' => 'Sin indicar'] + array_combine($bloodGroups, $bloodGroups);
// Ficha vacía para el formulario de alta de un menor.
$emptyChild = [
    'idMenor' => '', 'nombre' => '', 'apellidos' => '', 'fNacimiento' => '', 'gSanguineo' => '',
    'espMedicas' => '', 'dEscolares' => '', 'cntEmergencia' => '',
];
?>

<header class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="small text-body-secondary mb-2">
            <?= Html::encode($agreement['name']) ?>
            <?php if ($agreement['code'] !== null): ?>
                · Código de invitación <code><?= Html::encode($agreement['code']) ?></code>
            <?php endif; ?>
            <?php if ($agreement['account'] && $agreement['iban'] !== null): ?>
                · Cuenta conjunta <span class="font-monospace"><?= Html::encode($agreement['iban']) ?></span>
            <?php endif; ?>
                · Estado: <?= Html::encode(ucfirst((string) $agreement['estado'])) ?>
        </p>
        <h1 class="h2 fw-bold mb-1">Menores y responsables</h1>
    </div>
    <?= Html::a('Ver acuerdos', ['site/grupo'], ['class' => 'btn btn-outline-primary']) ?>
</header>

<?php if (!$canManage): ?>
    <p class="alert alert-info">Solo los progenitores del acuerdo pueden crear o editar fichas.</p>
<?php endif; ?>

<div class="row g-4">
    <section class="col-lg-6" aria-labelledby="menor-heading">
        <div class="card card-soft p-4 h-100">
            <h2 class="h5 fw-bold mb-3" id="menor-heading">Menores</h2>
            <?php if ($children === []): ?>
                <p class="text-body-secondary small">Todavía no hay fichas en este acuerdo.</p>
            <?php endif; ?>

            <?php $entries = $canManage ? array_merge($children, [$emptyChild]) : $children; ?>
            <?php foreach ($entries as $child): ?>
                <?php
                $id = (string) $child['idMenor'];
                $prefix = 'menor-' . ($id === '' ? 'nuevo' : $id);
                $fullName = trim($child['nombre'] . ' ' . $child['apellidos']);
                ?>
                <details class="border-top py-3">
                    <summary class="fw-semibold">
                        <?= Html::encode($fullName !== '' ? $fullName : 'Añadir menor') ?>
                        <?php if ($fullName !== '' && $canManage): ?>
                            <span class="text-body-secondary fw-normal small ms-1">Editar ficha</span>
                        <?php endif; ?>
                    </summary>
                    <?php if (!$canManage): ?>
                        <dl class="row small pt-3 mb-0">
                            <dt class="col-5">Nacimiento</dt>
                            <dd class="col-7"><?= Html::encode($child['fNacimiento'] ?: 'Sin indicar') ?></dd>
                            <dt class="col-5">Grupo sanguíneo</dt>
                            <dd class="col-7"><?= Html::encode($child['gSanguineo'] ?: 'Sin indicar') ?></dd>
                            <dt class="col-5">Especificaciones médicas</dt>
                            <dd class="col-7"><?= Html::encode($child['espMedicas'] ?: 'Sin indicar') ?></dd>
                            <dt class="col-5">Datos escolares</dt>
                            <dd class="col-7"><?= Html::encode($child['dEscolares'] ?: 'Sin indicar') ?></dd>
                            <dt class="col-5">Contacto de emergencia</dt>
                            <dd class="col-7 mb-0"><?= Html::encode($child['cntEmergencia'] ?: 'Sin indicar') ?></dd>
                        </dl>
                    <?php else: ?>
                        <?= Html::beginForm(['panel/menores'], 'post', ['class' => 'pt-3']) ?>
                        <?= Html::hiddenInput('tipo', 'menor') ?>
                        <?= Html::hiddenInput('id', $id) ?>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-5">
                                <?= Html::label('Nombre', $prefix . '-nombre', ['class' => 'form-label']) ?>
                                <?= Html::textInput('nombre', $child['nombre'], [
                                    'id' => $prefix . '-nombre', 'class' => 'form-control', 'required' => true, 'maxlength' => 50,
                                ]) ?>
                            </div>
                            <div class="col-sm-7">
                                <?= Html::label('Apellidos', $prefix . '-apellidos', ['class' => 'form-label']) ?>
                                <?= Html::textInput('apellidos', $child['apellidos'], [
                                    'id' => $prefix . '-apellidos', 'class' => 'form-control', 'required' => true, 'maxlength' => 100,
                                ]) ?>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-7">
                                <?= Html::label('Fecha de nacimiento', $prefix . '-nacimiento', ['class' => 'form-label']) ?>
                                <?= Html::input('date', 'fNacimiento', (string) $child['fNacimiento'], [
                                    'id' => $prefix . '-nacimiento', 'class' => 'form-control',
                                ]) ?>
                            </div>
                            <div class="col-sm-5">
                                <?= Html::label('Grupo sanguíneo', $prefix . '-grupo', ['class' => 'form-label']) ?>
                                <?= Html::dropDownList('gSanguineo', (string) $child['gSanguineo'], $bloodOptions, [
                                    'id' => $prefix . '-grupo', 'class' => 'form-select',
                                ]) ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <?= Html::label('Especificaciones médicas', $prefix . '-medicas', ['class' => 'form-label']) ?>
                            <?= Html::textarea('espMedicas', (string) $child['espMedicas'], [
                                'id' => $prefix . '-medicas', 'class' => 'form-control', 'rows' => 2,
                            ]) ?>
                        </div>
                        <div class="mb-3">
                            <?= Html::label('Datos escolares (opcional)', $prefix . '-escolares', ['class' => 'form-label']) ?>
                            <?= Html::textarea('dEscolares', (string) $child['dEscolares'], [
                                'id' => $prefix . '-escolares', 'class' => 'form-control', 'rows' => 2,
                            ]) ?>
                        </div>
                        <div class="mb-3">
                            <?= Html::label('Contactos de emergencia', $prefix . '-contacto', ['class' => 'form-label']) ?>
                            <?= Html::textarea('cntEmergencia', (string) $child['cntEmergencia'], [
                                'id' => $prefix . '-contacto', 'class' => 'form-control', 'rows' => 2,
                            ]) ?>
                        </div>
                        <?= Html::submitButton('Guardar ficha', ['class' => 'btn btn-sm btn-primary']) ?>
                        <?= Html::endForm() ?>
                    <?php endif; ?>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="col-lg-6" aria-labelledby="miembros-heading">
        <div class="card card-soft p-4 h-100">
            <h2 class="h5 fw-bold mb-3" id="miembros-heading">Miembros del acuerdo</h2>

            <?php foreach ($members as $member): ?>
                <?php
                $id = (string) $member['idUsuario'];
                $isParent = $member['rol'] === 'progenitor';
                ?>
                <div class="border-top py-3">
                    <div class="fw-semibold">
                        <?= Html::encode(trim($member['nombre'] . ' ' . $member['apellidos'])) ?>
                        <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis ms-1"><?= Html::encode(ucfirst((string) $member['rol'])) ?></span>
                    </div>
                    <p class="small text-body-secondary mb-2"><?= Html::encode($member['email']) ?></p>

                    <?php if ($isParent && $canManage): ?>
                        <?= Html::beginForm(['panel/menores'], 'post') ?>
                        <?= Html::hiddenInput('tipo', 'porcentaje') ?>
                        <?= Html::hiddenInput('id', $id) ?>
                        <?= Html::label('Porcentaje de gastos', 'porcentaje-' . $id, ['class' => 'form-label small']) ?>
                        <div class="d-flex gap-2">
                            <div class="input-group input-group-sm" style="max-width: 130px;">
                                <?= Html::input('number', 'porcentaje', (string) ($member['porcentajeGastos'] ?? ''), [
                                    'id' => 'porcentaje-' . $id, 'class' => 'form-control', 'min' => 0, 'max' => 100, 'step' => '0.01', 'required' => true,
                                ]) ?>
                                <span class="input-group-text">%</span>
                            </div>
                            <?= Html::submitButton('Guardar', ['class' => 'btn btn-sm btn-primary']) ?>
                        </div>
                        <?= Html::endForm() ?>
                    <?php elseif ($isParent): ?>
                        <p class="small mb-0">
                            Porcentaje de gastos: <?= Html::encode($member['porcentajeGastos'] !== null ? $member['porcentajeGastos'] . ' %' : 'Sin indicar') ?>
                        </p>
                    <?php else: ?>
                        <p class="small mb-0">Solo puede consultar la información.</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <?php if ($canManage): ?>
                <p class="small text-body-secondary border-top pt-3 mb-0">
                    Al cambiar un porcentaje, el del otro progenitor se ajusta para sumar 100. Para añadir a alguien, comparte el código de invitación.
                </p>
            <?php endif; ?>
        </div>
    </section>
</div>
