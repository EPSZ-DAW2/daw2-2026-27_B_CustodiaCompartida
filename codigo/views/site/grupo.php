<?php
/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = 'Acuerdo de Custodia';
?>

<div class="text-center mb-4">
    <h1 class="h3 fw-bold mb-1">Bienvenid@ a tu espacio familiar</h1>
    <p class="text-muted">Crea un nuevo acuerdo de custodia compartida o únete a uno existente mediante su código de invitación</p>
</div>

<div class="row g-4 justify-content-center">
    <!-- Crear un acuerdo de custodia -->
    <div class="col-lg-6">
        <div class="card card-soft h-100 p-4">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-primary-subtle text-primary rounded-3 p-2 me-3">
                    <i class="bi bi-house-add fs-4"></i>
                </div>
                <div>
                    <h2 class="h5 fw-bold mb-0">Crear nuevo acuerdo</h2>
                    <span class="text-muted small">Añade un nuevo acuerdo e invita al otro progenitor</span>
                </div>
            </div>

            <form action="<?= Url::to(['site/dashboard']) ?>" method="get">
                <input type="hidden" name="r" value="site/dashboard">

                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Tu porcentaje de gastos *</label>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control" value="50" min="0" max="100">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3 form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="cuenta-conjunta">
                    <label class="form-check-label small" for="cuenta-conjunta">Disponemos de cuenta bancaria conjunta para los menores</label>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-muted">IBAN de la cuenta conjunta (opcional)</label>
                    <input type="text" class="form-control form-control-sm" placeholder="ES00 0000 0000 00 0000000000">
                </div>

                <div class="bg-light rounded p-3 mb-3 border text-center">
                    <span class="d-block small text-muted mb-1">Código para compartir:</span>
                    <code class="fs-5 fw-bold text-primary">COD-8492-X7</code>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Crear acuerdo y entrar al panel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Unirse mediante un código de invitación -->
    <div class="col-lg-5">
        <div class="card card-soft h-100 p-4 d-flex flex-column">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-success-subtle text-success rounded-3 p-2 me-3">
                    <i class="bi bi-ticket-perforated fs-4"></i>
                </div>
                <div>
                    <h2 class="h5 fw-bold mb-0">Unirse con código</h2>
                    <span class="text-muted small">El otro progenitor ya ha creado el grupo</span>
                </div>
            </div>

            <p class="small text-muted">
                Introduce el código facilitado por el otro progenitor o responsable para unirte a ese acuerdo.
            </p>

            <form action="<?= Url::to(['site/dashboard']) ?>" method="get" class="my-auto">
                <input type="hidden" name="r" value="site/dashboard">

                <div class="mb-4">
                    <label for="codigo-invitacion" class="form-label small fw-semibold">Código de invitación *</label>
                    <input type="text" class="form-control form-control-lg text-center text-uppercase fw-bold" id="codigo-invitacion" placeholder="COD-8492-X7" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success">Validar código y unirme</button>
                </div>
            </form>
        </div>
    </div>
</div>