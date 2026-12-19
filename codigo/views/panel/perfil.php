<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $profile */
/** @var string|null $error */

$this->title = 'Mi perfil';
$fields = [
    'nombre' => ['Nombre', 'text', 50],
    'apellidos' => ['Apellidos', 'text', 100],
    'email' => ['Correo electrónico', 'email', 255],
];
?>

<div class="row justify-content-center my-4">
    <div class="col-md-8 col-lg-6">
        <section class="card card-soft p-4 p-md-5">
            <h1 class="h3 fw-bold mb-2"><?= Html::encode($this->title) ?></h1>
            <p class="text-body-secondary mb-4">Cambia tu nombre, tus apellidos o tu correo de acceso.</p>

            <?php if ($error !== null): ?>
                <div class="alert alert-danger" role="alert"><?= Html::encode($error) ?></div>
            <?php endif; ?>

            <?= Html::beginForm(['panel/perfil']) ?>
            <?php foreach ($fields as $field => [$label, $type, $limit]): ?>
                <div class="mb-3">
                    <?= Html::label($label, 'perfil-' . $field, ['class' => 'form-label fw-semibold']) ?>
                    <?= Html::input($type, $field, $profile[$field], [
                        'class' => 'form-control',
                        'id' => 'perfil-' . $field,
                        'required' => true,
                        'maxlength' => $limit,
                    ]) ?>
                </div>
            <?php endforeach; ?>
            <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                <?= Html::submitButton('Guardar perfil', ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Ver acuerdos', ['panel/grupo']) ?>
            </div>
            <?= Html::endForm() ?>
        </section>
    </div>
</div>
