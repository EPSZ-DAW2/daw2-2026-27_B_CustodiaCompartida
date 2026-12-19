<?php
/** @var yii\web\View $this */
use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Menores y Responsables del Acuerdo';
?>

<!-- Cabecera de contexto del acuerdo activo -->
 
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold mb-0">Menores y Responsables</h1>
            <?php if(!empty($datosAcuerdo)):?>
                <?php
                    $color = match ($datosAcuerdo['estado']) {
                        'activo' => 'success',
                        'pendiente' => 'warning',
                        'finalizado' => 'danger',
                        default => 'secondary',
                    };
                ?>

                <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?>-emphasis border border-<?= $color ?>-subtle">
                    Estado: <?= Html::encode(ucfirst((string) $datosAcuerdo['estado'])) ?>
                </span>
            <?php endif?>
        </div>
        <?php if(!empty($datosAcuerdo)):?>
            <p class="text-muted small mb-0">
                Código de invitación: <code class="fw-bold text-primary"><?=Html::encode($datosAcuerdo['codInvitacion'])?></code>
                <?php if($datosAcuerdo['cuenta']==1):?>
                    <span class="mx-2">|</span>
                    Cuenta conjunta: <span class="font-monospace"><?=Html::encode($datosAcuerdo['iban'])?></span>
                <?php endif?>
            </p>
        <?php endif?>
    </div>

    <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalResponsable">
            <i class="bi bi-person-gear me-1"></i> Gestionar Permisos
        </button>
        <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalNuevoMenor">
            <i class="bi bi-plus-lg me-1"></i> Añadir Menor
        </button>
    </div>
</div>

<div class="row g-4">
    <!-- Ficha de los menores incluidos en el acuerdo -->
    <div class="col-lg-8">
        <div class="d-flex flex-column gap-4">
            <?php if(!empty($menores)){?>
            <!-- Ficha de cada menor -->
             <?php foreach($menores as $idMenor=>$menor){?>
                <div class="card card-soft p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-3">
                        <div class="d-flex align-items-center">
                            <div>
                                <h2 class="h5 fw-bold mb-0">
                                    <?= Html::encode($menor['nombre'] . ' ' . $menor['apellidos']) ?>
                                </h2>
                                <span class="text-muted small">
                                    <i class="bi bi-cake2 me-1"></i>
                                    <?= Html::encode($menor['fNacimiento']) ?>
                                </span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <?php if($menor['activo']){ ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" title="Estado del menor en el acuerdo">
                                    <i class="bi bi-check-circle-fill me-1"></i> 
                                </span>
                            <?php }else{?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" title="Estado del menor en el acuerdo">
                                    <i class="bi bi-x-circle-fill me-1"></i>
                                </span>
                            <?php }?>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" title="Grupo sanguíneo">
                                <i class="bi bi-droplet-fill me-1"></i> <?= Html::encode($menor['gSanguineo']) ?>
                            </span>
                            <button class="btn btn-sm btn-light border" title="Editar ficha" data-bs-toggle="modal" data-bs-target="#modalNuevoMenor">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </div>
                    </div>

                    <div class="row g-3 small">
                        <!-- Especificaciones Médicas -->
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <div class="fw-semibold text-dark mb-1">
                                    <i class="bi bi-heart-pulse text-danger me-1"></i> Especificaciones Médicas
                                </div>
                                <p class="text-muted mb-0">
                                    <?= Html::encode($menor['espMedicas']) ?>
                                </p>
                            </div>
                        </div>

                        <!-- Datos escolares -->
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <div class="fw-semibold text-dark mb-1">
                                    <i class="bi bi-book text-primary me-1"></i> Datos Escolares
                                </div>
                                <p class="text-muted mb-0">
                                    <?= Html::encode($menor['dEscolares']) ?>
                                </p>
                            </div>
                        </div>

                        <!-- Contactos de Emergencia -->
                        <div class="col-12">
                            <div class="p-2 px-3 bg-warning-subtle border border-warning-subtle rounded d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <span class="fw-semibold text-dark">
                                    <i class="bi bi-telephone-outbound text-warning-emphasis me-1"></i> Contactos de Emergencia:
                                </span>
                                <span class="text-dark">
                                    <?= Html::encode($menor['cntEmergencia']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }?>
        <?php }else{?>
            <div class="card card-soft p-4 text-center text-muted">
                <i class="bi bi-people fs-3 mb-2 d-block"></i>
                No hay menores asociados a tu custodia todavía.
            </div>
        <?php }?>
        </div>
    </div>

    <!-- Progenitores y responsables del acuerdo -->
    <div class="col-lg-4">
        <div class="card card-soft p-4">
            <h2 class="h6 fw-bold mb-1">Miembros del Acuerdo</h2>
            <p class="text-muted small mb-3">Progenitores y responsables autorizados</p>

            <div class="d-flex flex-column gap-3">
                <?php if(isset($responsables)):
                    foreach($responsables as $responsable): 
                        if($responsable['rol']=='progenitor'):   
                ?>
                            <!-- Progenitor 1 -->
                            <div class="p-3 border rounded bg-light">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <span class="fw-semibold small"><?= Html::encode($responsable['nombre'] . ' ' . $responsable['apellidos']) ?></span>
                                    <span class="badge bg-primary-subtle text-primary"><?= Html::encode($responsable['rol']) ?></span>
                                </div>
                                <div class="text-muted small mb-2"><?= Html::encode($responsable['email']) ?></div>
                                <div class="d-flex justify-content-between align-items-center border-top pt-2 small">
                                    <span class="text-muted">Porcentaje de gastos:</span>
                                    <span class="fw-bold text-dark"><?= Html::encode($responsable['porcentajeGastos']) ?></span>
                                </div>
                            </div>
                        <?php endif?>
                        <?php if($responsable['rol']=='responsable'):?>
                            <!-- Responsable autorizado -->
                            <div class="p-3 border rounded">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <span class="fw-semibold small"><?= Html::encode($responsable['nombre'] . ' ' . $responsable['apellidos']) ?></span>
                                    <span class="badge bg-secondary-subtle text-secondary"><?= Html::encode($responsable['rol']) ?></span>
                                </div>
                                <div class="text-muted small mb-2"><?= Html::encode($responsable['email']) ?></div>
                                <div class="border-top pt-2 small">
                                    <span class="text-muted d-block">Permisos:</span>
                                    <span class="text-dark"><?= Html::encode($responsable['permisos']) ?></span>
                                </div>
                            </div>
                        <?php endif?>
                    <?php endforeach?>
                <?php endif?>
            </div>
        </div>
    </div>
</div>

<!-- Formulario para añadir nuevo menor o editar uno existente -->
<div class="modal fade" id="modalNuevoMenor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ficha del Menor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="<?= Url::to(['/menor/crear']) ?>" method="post">
                <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Nombre *</label>
                            <input type="text" maxlength="50" class="form-control" name="nombre" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Apellidos *</label>
                            <input type="text" maxlength="100" class="form-control" name="apellidos" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Fecha de nacimiento</label>
                            <input type="date" class="form-control" name="fNacimiento">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Grupo sanguíneo</label>
                            <select class="form-select" name="gSanguineo">
                                <option value="">Sin especificar</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Especificaciones médicas</label>
                        <textarea class="form-control" rows="2" name="espMedicas"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Datos escolares</label>
                        <textarea class="form-control" rows="2" name="datosEscolares"></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Contactos de emergencia</label>
                        <textarea class="form-control" rows="2" name="contactosEmergencia"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar ficha</button>
                </div>
            </form>
        </div>
    </div>
</div>