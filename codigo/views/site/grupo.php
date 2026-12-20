<?php
/** @var yii\web\View $this */
/** @var app\models\CrearAcuerdoForm $crear */
/** @var app\models\UnirseAcuerdoForm $unirse */
/** @var array $acuerdos */
/** @var int $activo */
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Acuerdo de Custodia';
?>

<div class="text-center mb-4">
    <h1 class="h3 fw-bold mb-1">Bienvenid@ a tu espacio familiar</h1>
    <p class="text-muted">Crea un nuevo acuerdo de custodia compartida o únete a uno existente mediante su código de invitación</p>
</div>

<?php if ($acuerdos !== []): ?>
    <!-- Acuerdos a los que ya pertenece el usuario -->
    <section class="card card-soft p-4 mb-4">
        <h2 class="h5 fw-bold mb-3">Tus acuerdos</h2>
        <ul class="list-group list-group-flush">
            <?php foreach ($acuerdos as $acuerdo): ?>
                <li class="list-group-item px-0 py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="fw-semibold"><?= Html::encode($acuerdo['name']) ?></span>
                        <div class="small text-muted">
                            Código <code><?= Html::encode($acuerdo['code'] ?? '—') ?></code>
                            · <?= Html::encode(ucfirst((string) $acuerdo['rol'])) ?>
                            · <?= Html::encode(ucfirst((string) $acuerdo['estado'])) ?>
                        </div>
                    </div>
                    <?php if ($acuerdo['id'] === $activo): ?>
                        <span class="badge bg-primary-subtle text-primary-emphasis">Seleccionado</span>
                    <?php else: ?>
                        <?= Html::beginForm(['site/cambiar-acuerdo']) ?>
                        <?= Html::hiddenInput('idCustodia', (string) $acuerdo['id']) ?>
                        <?= Html::submitButton('Seleccionar', ['class' => 'btn btn-sm btn-outline-primary']) ?>
                        <?= Html::endForm() ?>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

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

            <?php
                $form = ActiveForm::begin([
                    'id' => 'crear-acuerdo-form',
                    'action' => ['acuerdo-custodia/crear'],
                    'enableClientValidation' => false,
                ]);

                echo $form->field($crear, 'porcentajeGastos', [
                    'inputTemplate' => '<div class="input-group input-group-sm" style="max-width: 100px;">{input}<span class="input-group-text">%</span></div>',
                    'errorOptions' => ['class' => 'invalid-feedback d-block'],
                ])->input('number', ['min' => 0, 'max' => 100]);

                echo $form->field($crear, 'cuentaConjunta')->checkbox([
                    'switch' => true,
                ]);

                echo $form->field($crear, 'iban')->textInput([
                    'placeholder' => 'ES0000000000000000000000',
                    'maxlength' => 30,
                ])->hint('ES seguido de 22 dígitos (sin espacios)');
            ?>

            <p class="small text-muted">Al crear el acuerdo se generará el código para compartir.</p>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Crear acuerdo</button>
            </div>

            <?php ActiveForm::end(); ?>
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

            <?php
                $form = ActiveForm::begin([
                    'id' => 'unirse-acuerdo-form',
                    'action' => ['acuerdo-custodia/unirse'],
                    'options' => ['class' => 'flex-grow-1 d-flex flex-column'],
                ]);

                echo $form->field($unirse, 'codigoInvitacion', [
                    'options' => ['class' => 'my-auto'],
                ])->textInput([
                    'class' => 'form-control form-control-lg text-center text-uppercase fw-bold',
                    'placeholder' => 'CUST-0000',
                    'maxlength' => 10,
                ]);
            ?>

            <div class="d-grid pt-3">
                <button type="submit" class="btn btn-success">Validar código y unirme</button>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>