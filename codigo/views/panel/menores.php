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
        </p>
        <h1 class="h2 fw-bold mb-1">Menores y responsables</h1>
    </div>
    <?= Html::a('Ver acuerdos', ['panel/grupo'], ['class' => 'btn btn-outline-primary']) ?>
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

    <section class="col-lg-6" aria-labelledby="responsable-heading">
        <div class="card card-soft p-4 h-100">
            <h2 class="h5 fw-bold mb-3" id="responsable-heading">Responsables</h2>

            <?php foreach ($members as $member): ?>
                <?php
                $id = (string) $member['idUsuario'];
                $prefix = 'responsable-' . $id;
                $isParent = $member['rol'] === 'progenitor';
                ?>
                <details class="border-top py-3">
                    <summary class="fw-semibold">
                        <?= Html::encode(trim($member['nombre'] . ' ' . $member['apellidos'])) ?>
                        <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis ms-1"><?= Html::encode(ucfirst((string) $member['rol'])) ?></span>
                        <?php if ($canManage): ?>
                            <span class="text-body-secondary fw-normal small ms-1">Editar ficha</span>
                        <?php endif; ?>
                    </summary>
                    <p class="small text-body-secondary pt-3 mb-2"><?= Html::encode($member['email']) ?></p>
                    <?php if (!$canManage): ?>
                        <p class="small mb-0">
                            <?= $isParent
                                ? 'Porcentaje de gastos: ' . Html::encode($member['porcentajeGastos'] !== null ? $member['porcentajeGastos'] . ' %' : 'Sin indicar')
                                : 'Permisos: ' . Html::encode($member['permisos'] ?: 'Sin indicar') ?>
                        </p>
                    <?php else: ?>
                        <?= Html::beginForm(['panel/menores'], 'post') ?>
                        <?= Html::hiddenInput('tipo', 'responsable') ?>
                        <?= Html::hiddenInput('id', $id) ?>
                        <?php if ($isParent): ?>
                            <div class="mb-3">
                                <?= Html::label('Porcentaje de gastos', $prefix . '-porcentaje', ['class' => 'form-label']) ?>
                                <div class="input-group">
                                    <?= Html::input('number', 'porcentaje', (string) ($member['porcentajeGastos'] ?? ''), [
                                        'id' => $prefix . '-porcentaje', 'class' => 'form-control', 'min' => 0, 'max' => 100, 'step' => '0.01',
                                    ]) ?>
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="mb-3">
                                <?= Html::label('Permisos (opcional)', $prefix . '-permisos', ['class' => 'form-label']) ?>
                                <?= Html::textInput('permisos', (string) ($member['permisos'] ?? ''), [
                                    'id' => $prefix . '-permisos', 'class' => 'form-control', 'maxlength' => 100,
                                ]) ?>
                            </div>
                        <?php endif; ?>
                        <?= Html::submitButton('Guardar ficha', ['class' => 'btn btn-sm btn-primary']) ?>
                        <?= Html::endForm() ?>
                    <?php endif; ?>
                </details>
            <?php endforeach; ?>

            <?php if ($canManage): ?>
                <details class="border-top py-3">
                    <summary class="fw-semibold">Añadir responsable</summary>
                    <?= Html::beginForm(['panel/menores'], 'post', ['class' => 'pt-3']) ?>
                    <?= Html::hiddenInput('tipo', 'responsable') ?>
                    <?= Html::hiddenInput('id', '') ?>
                    <div class="mb-3">
                        <?= Html::label('Correo de la persona (ya registrada)', 'responsable-nuevo-email', ['class' => 'form-label']) ?>
                        <?= Html::input('email', 'email', '', [
                            'id' => 'responsable-nuevo-email', 'class' => 'form-control', 'required' => true, 'maxlength' => 255,
                        ]) ?>
                    </div>
                    <div class="mb-3">
                        <?= Html::label('Permisos (opcional)', 'responsable-nuevo-permisos', ['class' => 'form-label']) ?>
                        <?= Html::textInput('permisos', '', [
                            'id' => 'responsable-nuevo-permisos', 'class' => 'form-control', 'maxlength' => 100,
                        ]) ?>
                    </div>
                    <?= Html::submitButton('Añadir responsable', ['class' => 'btn btn-sm btn-primary']) ?>
                    <?= Html::endForm() ?>
                </details>
            <?php endif; ?>
        </div>
    </section>
</div>
