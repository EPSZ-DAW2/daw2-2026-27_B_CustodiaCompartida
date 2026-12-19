<?php
/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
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

            <?php $form = ActiveForm::begin([
                'id' => 'login-form',
                'method' => 'post',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'labelOptions' => ['class' => 'form-label small fw-semibold'],
                    'errorOptions' => ['class' => 'invalid-feedback d-block small'],
                ],
            ]); ?>

                <div class="mb-3">
                    <?= $form->field($model, 'email', [
                        'options' => ['class' => 'mb-0'],
                        'template' => '{label}<div class="input-group"><span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>{input}</div>{error}',
                    ])->input('email', [
                        'class' => 'form-control',
                        'placeholder' => 'nombre@ejemplo.com',
                        'autofocus' => true,
                        'required' => true,
                    ])->label('Correo electrónico') ?>
                </div>

                <div class="mb-3">
                    <?= $form->field($model, 'password', [
                        'options' => ['class' => 'mb-0'],
                        'template' => '<div class="d-flex justify-content-between align-items-center">{label}<a href="#" class="small text-decoration-none">¿Olvidaste tu contraseña?</a></div><div class="input-group"><span class="input-group-text bg-light"><i class="bi bi-key text-muted"></i></span>{input}</div>{error}',
                        'labelOptions' => ['class' => 'form-label small fw-semibold mb-1'],
                    ])->passwordInput([
                        'class' => 'form-control',
                        'placeholder' => '••••••••',
                        'required' => true,
                    ])->label('Contraseña') ?>
                </div>

                <?= $form->field($model, 'rememberMe')->checkbox([
                    'template' => "<div class=\"form-check mb-3\">{input} {label}</div>\n{error}",
                ])->label('Recordarme en este equipo', ['class' => 'form-check-label small']) ?>

                <div class="d-grid mb-3">
                    <?= Html::submitButton('Entrar a mi espacio', [
                        'class' => 'btn btn-primary py-2 fw-semibold',
                        'name' => 'login-button',
                    ]) ?>
                </div>

            <?php ActiveForm::end(); ?>

            <div class="text-center border-top pt-3 small">
                <span class="text-muted">¿Aún no tienes cuenta?</span>
                <a href="<?= Url::to(['site/registro']) ?>" class="fw-semibold text-decoration-none ms-1">Regístrate aquí</a>
            </div>
        </div>
    </div>
</div>