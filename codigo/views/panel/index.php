<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $agreement */
/** @var array $agenda */
/** @var array|null $nextDelivery */
/** @var int $pendingCount */
/** @var DateTimeImmutable $today */

$this->title = 'Panel';
?>

<header class="card card-soft bg-primary-subtle p-4 p-md-5 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <p class="small text-primary-emphasis mb-2"><?= Html::encode($agreement['name']) ?></p>
            <h1 class="h2 fw-bold mb-1">Panel familiar</h1>
            <p class="text-body-secondary mb-0">Consulta la agenda y prepara las próximas entregas.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <?= Html::a('Ver calendario', ['calendario/index'], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Ver entregas', ['panel/entregas'], ['class' => 'btn btn-outline-primary']) ?>
        </div>
    </div>
</header>

<div class="row g-4">
    <section class="col-lg-7" aria-labelledby="agenda-heading">
        <div class="card card-soft h-100 p-4">
            <h2 class="h5 fw-bold mb-3" id="agenda-heading">Próximos eventos</h2>
            <?php if ($agenda === []): ?>
                <p class="text-body-secondary mb-0">No hay eventos próximos.</p>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($agenda as $event): ?>
                        <?php $isToday = $event['date']->format('Y-m-d') === $today->format('Y-m-d'); ?>
                        <li class="list-group-item px-0 py-3 d-flex align-items-start gap-3">
                            <time datetime="<?= $event['date']->format(DATE_ATOM) ?>"
                                  class="badge text-bg-light border text-center flex-shrink-0 p-2">
                                <?= $isToday ? 'Hoy' : $event['date']->format('d/m') ?><br>
                                <?= $event['date']->format('H:i') ?>
                            </time>
                            <div>
                                <span class="fw-semibold"><?= Html::encode($event['title']) ?></span>
                                <div class="small text-body-secondary">
                                    <?= Html::encode(implode(' · ', array_filter([$event['type'], $event['child'], $event['place']]))) ?>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </section>

    <div class="col-lg-5">
        <section class="card card-soft p-4 mb-4" aria-labelledby="next-delivery-heading">
            <h2 class="h5 fw-bold mb-3" id="next-delivery-heading">Próxima entrega</h2>
            <?php if ($nextDelivery === null): ?>
                <p class="text-body-secondary mb-0">No hay entregas programadas.</p>
            <?php else: ?>
                <p class="fw-semibold mb-1"><?= Html::encode($nextDelivery['title']) ?></p>
                <p class="text-body-secondary mb-2">
                    <time datetime="<?= $nextDelivery['date']->format(DATE_ATOM) ?>">
                        <?= $nextDelivery['date']->format('d/m/Y · H:i') ?>
                    </time>
                </p>
                <?php if ($nextDelivery['receiver'] !== ''): ?>
                    <p class="small mb-0">Recoge <?= Html::encode($nextDelivery['receiver']) ?></p>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <section class="card card-soft p-4" aria-labelledby="pending-heading">
            <h2 class="h5 fw-bold mb-2" id="pending-heading">Entregas pendientes de confirmar</h2>
            <p class="display-6 fw-semibold mb-2"><?= $pendingCount ?></p>
            <?= Html::a('Consultar pendientes', ['panel/entregas', 'estado' => 'pendiente']) ?>
        </section>
    </div>
</div>
