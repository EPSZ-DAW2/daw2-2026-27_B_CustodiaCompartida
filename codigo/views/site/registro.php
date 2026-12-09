<?php
/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = 'Registro de Usuario';
?>

<div class="row justify-content-center my-4">
    <div class="col-md-8 col-lg-6">
        <div class="card card-soft p-4 p-md-5">
            <div class="text-center mb-4">
                <h1 class="h4 fw-bold mb-1">Crear cuenta personal</h1>
                <p class="text-muted small">Regístrate como progenitor o responsable autorizado</p>
            </div>

            <form action="<?= Url::to(['site/grupo']) ?>" method="get">
                <input type="hidden" name="r" value="site/grupo">

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="reg-nombre" class="form-label small fw-semibold">Nombre *</label>
                        <input type="text" class="form-control" id="reg-nombre" placeholder="Ej. Laura" required>
                    </div>
                    <div class="col-md-6">
                        <label for="reg-apellidos" class="form-label small fw-semibold">Apellidos *</label>
                        <input type="text" class="form-control" id="reg-apellidos" placeholder="Ej. García López" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="reg-email" class="form-label small fw-semibold">Correo electrónico *</label>
                        <input type="email" class="form-control" id="reg-email" placeholder="nombre@ejemplo.com" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="reg-pass" class="form-label small fw-semibold">Contraseña *</label>
                        <input type="password" class="form-control" id="reg-pass" required>
                    </div>
                    <div class="col-md-6">
                        <label for="reg-pass-repeat" class="form-label small fw-semibold">Repetir contraseña *</label>
                        <input type="password" class="form-control" id="reg-pass-repeat" required>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary py-2 fw-semibold">Crear cuenta</button>
                </div>
            </form>

            <div class="text-center border-top pt-3 small">
                <span class="text-muted">¿Ya tienes una cuenta?</span>
                <a href="<?= Url::to(['site/login']) ?>" class="fw-semibold text-decoration-none ms-1">Inicia sesión</a>
            </div>
        </div>
    </div>
</div>