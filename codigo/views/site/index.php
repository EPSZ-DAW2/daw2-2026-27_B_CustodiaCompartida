<?php
/** @var yii\web\View $this */
/** @var string[] $consejos */
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Inicio';

$esInvitado = Yii::$app->user->isGuest;

?>

<!-- Banner: texto y foto cuadrada -->
<div class="card card-soft overflow-hidden mb-4">
    <div class="row g-0 align-items-center">
        <div class="col-md-7 col-lg-8 p-4 p-lg-5">
            <h1 class="display-5 fw-bold mb-3">Custodia Compartida</h1>
            <p class="lead text-muted mb-4">Organizad entre las dos casas el día a día de vuestros hijos</p>

            <div class="d-flex flex-wrap gap-2">
                <?php if ($esInvitado): ?>
                    <a href="<?= Url::to(['site/registro']) ?>" class="btn btn-primary px-4">
                        <i class="bi bi-person-plus me-1"></i> Crear cuenta
                    </a>
                    <a href="<?= Url::to(['site/login']) ?>" class="btn btn-outline-primary px-4">Iniciar sesión</a>
                <?php else: ?>
                    <a href="<?= Url::to(['panel/index']) ?>" class="btn btn-primary px-4">
                        <i class="bi bi-speedometer2 me-1"></i> Ir al panel
                    </a>
                <?php endif; ?>
            </div>
            
            <?php if (!$esInvitado): ?>
                <!-- Oferta visual -->
                <div class="alert alert-warning d-flex flex-wrap align-items-center gap-3 mt-4 mb-0">
                    <i class="bi bi-lightning-charge-fill fs-3" aria-hidden="true"></i>
                    <div class="flex-grow-1">
                        <div class="fw-bold">Sáltate las aprobaciones de tu expareja</div>
                        <div class="small">Por solo <strong>29,99 €</strong>, tus cambios se aprueban solos.</div>
                    </div>
                    <button type="button" class="btn btn-warning btn-sm px-3 fw-bold">¡Lo quiero!</button>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-5 col-lg-4">
            <div class="ratio ratio-1x1">
                <img src="<?= Url::to('@web/images/portada.jpeg') ?>" alt="" class="object-fit-cover">
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <?php if ($consejos !== []): ?>
        <!-- Carrusel de consejos y frases (en móvil aparece primero) -->
        <div class="col-12">
            <div class="card card-soft d-flex flex-column h-100">
                <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="h6 fw-bold mb-0">Consejos para la vida en pareja</h2>
                        <div class="text-muted small mt-1">Y alguna frase para tomárselo con humor</div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-light border" data-bs-target="#carruselConsejos" data-bs-slide="prev" title="Anterior" aria-label="Consejo anterior">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-light border" data-bs-target="#carruselConsejos" data-bs-slide="next" title="Siguiente" aria-label="Consejo siguiente">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <div id="carruselConsejos" class="carousel slide flex-grow-1 d-flex align-items-center" data-bs-ride="carousel" data-bs-interval="6000">
                    <div class="carousel-inner">
                        <?php foreach ($consejos as $i => $consejo): ?>
                            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                <div class="d-flex align-items-center justify-content-center p-4" style="min-height: 260px;">
                                    <p class="display-6 text-center mb-0 px-md-5"><?= Html::encode($consejo) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="p-3 border-top bg-light d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                    <span class="text-muted">¿Te han pasado un código de invitación?</span>
                    <a href="<?= Url::to([$esInvitado ? 'site/registro' : 'site/grupo']) ?>" class="btn btn-primary btn-sm px-3">
                        <?= $esInvitado ? 'Crear cuenta para unirme' : 'Unirme con código' ?>
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>