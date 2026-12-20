<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $agreement */
/** @var array $deliveries */
/** @var string $filter */

$this->title = 'Entregas';
$statuses = [
    'pendiente' => ['Pendiente', 'warning'],
    'confirmada' => ['Confirmada', 'success'],
    'realizada' => ['Realizada', 'secondary'],
];
$filters = ['todas' => 'Todas', 'pendiente' => 'Pendientes', 'confirmada' => 'Confirmadas', 'realizada' => 'Realizadas'];
?>

<header class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="small text-body-secondary mb-2"><?= Html::encode($agreement['name']) ?></p>
        <h1 class="h2 fw-bold mb-1">Entregas</h1>
    </div>
    <?= Html::a('Ver calendario', ['calendario/index'], ['class' => 'btn btn-outline-primary']) ?>
</header>

<nav class="d-flex flex-wrap gap-2 mb-4" aria-label="Filtrar entregas por estado">
    <?php foreach ($filters as $value => $label): ?>
        <?php
        $route = $value === 'todas' ? ['panel/entregas'] : ['panel/entregas', 'estado' => $value];
        $options = $filter === $value
            ? ['class' => 'btn btn-sm btn-primary', 'aria-current' => 'page']
            : ['class' => 'btn btn-sm btn-outline-secondary'];
        ?>
        <?= Html::a($label, $route, $options) ?>
    <?php endforeach; ?>
</nav>

<?php if ($deliveries === []): ?>
    <p class="card card-soft p-4 mb-0">No hay entregas con este estado.</p>
<?php else: ?>
    <ul class="list-unstyled row g-3 mb-0">
        <?php foreach ($deliveries as $delivery): ?>
            <?php [$statusLabel, $statusColor] = $statuses[$delivery['status']]; ?>
            <li class="col-lg-6">
                <article class="card card-soft h-100 p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <time class="small text-body-secondary" datetime="<?= $delivery['date']->format(DATE_ATOM) ?>">
                                <?= $delivery['date']->format('d/m/Y · H:i') ?>
                            </time>
                            <h2 class="h5 fw-bold mb-0"><?= Html::encode($delivery['title']) ?></h2>
                        </div>
                        <span class="badge rounded-pill bg-<?= $statusColor ?>-subtle text-<?= $statusColor ?>-emphasis">
                            <?= $statusLabel ?>
                        </span>
                    </div>
                    <dl class="row small mb-3">
                        <dt class="col-4">Menores</dt>
                        <dd class="col-8"><?= Html::encode($delivery['children'] ?: 'Sin indicar') ?></dd>
                        <dt class="col-4">Recoge</dt>
                        <dd class="col-8 mb-0"><?= Html::encode($delivery['receiver'] ?: 'Sin indicar') ?></dd>
                    </dl>
                    <details class="border-top pt-3 mt-auto small">
                        <summary class="fw-semibold">Qué llevar</summary>
                        <?php if ($delivery['items'] === []): ?>
                            <p class="mt-2 mb-0 text-body-secondary">Todavía no se ha indicado qué llevar.</p>
                        <?php else: ?>
                            <ul class="mt-2 mb-0">
                                <?php foreach ($delivery['items'] as $item): ?>
                                    <li><?= Html::encode($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </details>
                </article>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
