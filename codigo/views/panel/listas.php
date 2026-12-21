<?php

use app\models\ListaElemento;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $agreement */
/** @var bool $puedeEditar */

$this->title = 'Listas';
$listNames = ListaElemento::LISTAS;
?>

<header class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="small text-body-secondary mb-2"><?= Html::encode($agreement['name']) ?></p>
        <h1 class="h2 fw-bold mb-1">Listas</h1>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <?php if (!$puedeEditar): ?>
            <span class="badge text-bg-light border">Solo lectura: eres responsable del acuerdo</span>
        <?php endif; ?>

        <?= Html::a('Ver entregas', ['panel/entregas'], ['class' => 'btn btn-outline-primary']) ?>
    </div>
</header>

<div class="row g-4">
    <?php foreach ($listNames as $list => $heading): ?>
        <?php
        $entries = $agreement['lists'][$list];
        $completed = count(array_filter($entries, static fn (array $entry): bool => $entry['done']));
        ?>
        <section class="col-lg-6" aria-labelledby="lista-<?= $list ?>">
            <div class="card card-soft h-100 p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h5 fw-bold mb-0" id="lista-<?= $list ?>"><?= Html::encode($heading) ?></h2>
                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">
                        <?= $completed ?> de <?= count($entries) ?> completados
                    </span>
                </div>

                <?php if ($entries === []): ?>
                    <p class="text-body-secondary small">Todavía no hay elementos en esta lista.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush mb-4">
                        <?php foreach ($entries as $id => $entry): ?>
                            <li class="list-group-item px-0 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <span class="<?= $entry['done'] ? 'text-body-secondary' : 'fw-semibold' ?>">
                                    <?php if ($entry['done']): ?>
                                        <span class="visually-hidden">Completado:</span>
                                        <s><?= Html::encode($entry['name']) ?></s>
                                    <?php else: ?>
                                        <?= Html::encode($entry['name']) ?>
                                    <?php endif; ?>
                                </span>
                                <?php if ($puedeEditar): ?>
                                    <?= Html::beginForm(['panel/listas']) ?>
                                    <?= Html::hiddenInput('operacion', $entry['done'] ? 'pendiente' : 'hecho') ?>
                                    <?= Html::hiddenInput('lista', $list) ?>
                                    <?= Html::hiddenInput('id', (string) $id) ?>
                                    <?= Html::submitButton($entry['done'] ? 'Reabrir' : 'Completar', [
                                        'class' => 'btn btn-sm btn-outline-secondary',
                                        'aria-label' => ($entry['done'] ? 'Reabrir ' : 'Completar ') . $entry['name'],
                                    ]) ?>
                                    <?= Html::endForm() ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if ($puedeEditar): ?>
                    <?= Html::beginForm(['panel/listas'], 'post', ['class' => 'mt-auto']) ?>
                    <?= Html::hiddenInput('operacion', 'anadir') ?>
                    <?= Html::hiddenInput('lista', $list) ?>
                    <?= Html::label('Nuevo elemento', 'elemento-' . $list, ['class' => 'form-label small fw-semibold']) ?>
                    <div class="input-group">
                        <?= Html::textInput('nombre', '', [
                            'id' => 'elemento-' . $list, 'class' => 'form-control', 'required' => true, 'maxlength' => 100,
                        ]) ?>
                        <?= Html::submitButton('Añadir', ['class' => 'btn btn-primary']) ?>
                    </div>
                    <?= Html::endForm() ?>
                <?php endif; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>
