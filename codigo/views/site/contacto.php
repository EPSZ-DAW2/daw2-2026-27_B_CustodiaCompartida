<?php
/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Contacto';
?>
<div data-bs-theme="light">

    <?php if (Yii::$app->session->hasFlash('success')): ?>

        <div class="row justify-content-center my-4">
            <div class="col-md-8 col-lg-6">
                <div class="card card-soft p-4 p-md-5 text-center">
                    <div class="text-success mb-3"><i class="bi bi-check-circle fs-1" aria-hidden="true"></i></div>
                    <h1 class="h4 fw-bold mb-2">Mensaje enviado</h1>
                    <p class="text-muted small mb-4">Gracias por contactar con nosotros. Te responderemos lo antes posible.</p>

                    <?php if (YII_DEBUG && Yii::$app->mailer->useFileTransport): ?>
                        <p class="text-body-tertiary small mb-4">
                            Modo desarrollo: el correo se ha guardado en
                            <code><?= Html::encode(Yii::getAlias(Yii::$app->mailer->fileTransportPath)) ?></code>
                        </p>
                    <?php endif; ?>

                    <div class="d-flex justify-content-center gap-2">
                        <a href="<?= Url::to(['site/contacto']) ?>" class="btn btn-outline-primary btn-sm px-3">Enviar otro mensaje</a>
                        <a href="<?= Url::to(['site/index']) ?>" class="btn btn-primary btn-sm px-3">Volver al inicio</a>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>

        <div class="text-center mb-4">
            <h1 class="h3 fw-bold mb-1">Contacto</h1>
            <p class="text-muted">¿Tienes alguna duda, sugerencia o quieres ejercer tus derechos sobre tus datos? Escríbenos.</p>
        </div>

        <div class="row g-4 justify-content-center">

            <!-- Formulario -->
            <div class="col-lg-7">
                <div class="card card-soft p-4">
                    <?php $form = ActiveForm::begin([
                        'id' => 'contact-form',
                        'fieldConfig' => [
                            'template' => "{label}\n{input}\n{error}",
                            'labelOptions' => ['class' => 'form-label small fw-semibold'],
                            'errorOptions' => ['class' => 'invalid-feedback d-block small'],
                        ],
                    ]); ?>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <?= $form->field($model, 'name')->textInput([
                                'placeholder' => 'Tu nombre',
                                'autofocus' => true,
                            ])->label('Nombre *') ?>
                        </div>
                        <div class="col-sm-6">
                            <?= $form->field($model, 'email')->input('email', [
                                'placeholder' => 'nombre@ejemplo.com',
                            ])->label('Correo electrónico *') ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'subject')->textInput([
                            'placeholder' => 'Asunto del mensaje',
                        ])->label('Asunto *') ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'body')->textarea([
                            'rows' => 6,
                            'placeholder' => 'Cuéntanos en qué podemos ayudarte...',
                        ])->label('Mensaje *') ?>
                    </div>

                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <?= $form->field($model, 'verifyCode', [
                            'enableLabel' => false,
                            'options' => ['class' => 'mb-0'],
                        ])->widget(Captcha::class, [
                            'captchaAction' => 'site/captcha',
                            'template' => '<div class="d-flex align-items-center gap-2">{image}{input}</div>',
                            'options' => ['class' => 'form-control', 'placeholder' => 'Código', 'aria-label' => 'Código de verificación'],
                        ]) ?>

                        <?= Html::submitButton('<i class="bi bi-send me-1"></i> Enviar mensaje', [
                            'class' => 'btn btn-primary px-4 ms-auto',
                            'name' => 'contact-button',
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>

            <!-- Información lateral -->
            <div class="col-lg-4">
                <div class="card card-soft p-4 mb-4">
                    <h2 class="h6 fw-bold mb-3">Otras formas de contacto</h2>
                    <ul class="list-unstyled small mb-0">
                        <li class="d-flex mb-3">
                            <i class="bi bi-envelope text-primary me-3 fs-5" aria-hidden="true"></i>
                            <div>
                                <span class="d-block fw-semibold">Correo electrónico</span>
                                <span class="text-muted"><?= Html::encode(Yii::$app->params['adminEmail']) ?></span>
                            </div>
                        </li>
                        <li class="d-flex mb-3">
                            <i class="bi bi-chat-square-text text-primary me-3 fs-5" aria-hidden="true"></i>
                            <div>
                                <span class="d-block fw-semibold">Para qué puedes escribirnos</span>
                                <span class="text-muted">Dudas de uso, incidencias técnicas, sugerencias o ejercicio de tus derechos sobre tus datos.</span>
                            </div>
                        </li>
                        <li class="d-flex">
                            <i class="bi bi-clock text-primary me-3 fs-5" aria-hidden="true"></i>
                            <div>
                                <span class="d-block fw-semibold">Tiempo de respuesta</span>
                                <span class="text-muted">Respondemos lo antes posible, normalmente en pocos días laborables.</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="card card-soft p-4">
                    <h2 class="h6 fw-bold mb-2">Tus datos</h2>
                    <p class="small text-muted mb-2">
                        Usaremos tu nombre y correo únicamente para responderte. Consulta cómo tratamos la información en
                        <a href="<?= Url::to(['site/seguridad']) ?>" class="text-decoration-none">Seguridad y privacidad</a>.
                    </p>
                    <p class="small text-muted mb-0">
                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                        No incluyas contraseñas ni datos bancarios en el mensaje.
                    </p>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>