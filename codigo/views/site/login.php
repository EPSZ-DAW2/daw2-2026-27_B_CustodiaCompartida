<?php
/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = 'Iniciar Sesión';
?>

<div class="row justify-content-center align-items-center my-4">
    <div class="col-md-6 col-lg-5">
        <div class="card card-soft p-4 p-md-5">
            <div class="text-center mb-4">
                <h1 class="h4 fw-bold mb-1">Acceso a Custodia Compartida</h1>
                <p class="text-muted small">Introduce tus credenciales para acceder a tu espacio</p>
            </div>

            <!-- Alerta visual de bloqueo por intentos fallidos
            <div class="alert alert-danger d-flex align-items-start small py-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 mt-1"></i>
                <div>
                    <strong>Inicio de sesión bloqueados temporalmente:</strong> Has superado el límite de intentos fallidos. Inténtalo dentro de unos minutos.
                </div>
            </div>-->

            <form action="<?= Url::to(['site/grupo']) ?>" method="get">
                <input type="hidden" name="r" value="site/grupo">

                <div class="mb-3">
                    <label for="login-email" class="form-label small fw-semibold">Correo electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" class="form-control" id="login-email" placeholder="nombre@ejemplo.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="login-pass" class="form-label small fw-semibold mb-1">Contraseña</label>
                        <a href="#" class="small text-decoration-none">¿Olvidaste tu contraseña?</a>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-key text-muted"></i></span>
                        <input type="password" class="form-control" id="login-pass" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary py-2 fw-semibold">Entrar a mi espacio</button>
                </div>
            </form>

            <div class="text-center border-top pt-3 small">
                <span class="text-muted">¿Aún no tienes cuenta?</span>
                <a href="<?= Url::to(['site/registro']) ?>" class="fw-semibold text-decoration-none ms-1">Regístrate aquí</a>
            </div>
        </div>
    </div>
</div>