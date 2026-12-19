<?php
/** @var yii\web\View $this */
/** @var app\models\Usuario $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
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

            <?php $form = ActiveForm::begin([
                'id' => 'registro-form',
                'method' => 'post',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'labelOptions' => ['class' => 'form-label small fw-semibold'],
                    'errorOptions' => ['class' => 'invalid-feedback d-block small'],
                ],
            ]); ?>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <?= $form->field($model, 'nombre')->textInput([
                            'placeholder' => 'Ej. Laura',
                            'required' => true,
                        ])->label('Nombre *') ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'apellidos')->textInput([
                            'placeholder' => 'Ej. García López',
                            'required' => true,
                        ])->label('Apellidos *') ?>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <?= $form->field($model, 'email')->input('email', [
                            'placeholder' => 'nombre@ejemplo.com',
                            'required' => true,
                        ])->label('Correo electrónico *') ?>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <?= $form->field($model, 'password1')->passwordInput([
                            'required' => true,
                        ])->label('Contraseña *') ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'password2')->passwordInput([
                            'required' => true,
                        ])->label('Repetir contraseña *') ?>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <?= Html::submitButton('Crear cuenta', [
                        'class' => 'btn btn-primary py-2 fw-semibold',
                    ]) ?>
                </div>

            <?php ActiveForm::end(); ?>

            <div class="text-center border-top pt-3 small">
                <span class="text-muted">¿Ya tienes una cuenta?</span>
                <a href="<?= Url::to(['site/login']) ?>" class="fw-semibold text-decoration-none ms-1">Inicia sesión</a>
            </div>
        </div>
    </div>
</div>