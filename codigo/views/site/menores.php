<?php
/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = 'Menores y Responsables del Acuerdo';
?>

<!-- Cabecera de contexto del acuerdo activo -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold mb-0">Menores y Responsables</h1>
            <span class="badge bg-success-subtle text-success border border-success-subtle">Estado: Activo</span>
        </div>
        <p class="text-muted small mb-0">
            Código de invitación: <code class="fw-bold text-primary">COD-8492-X7</code>
            <span class="mx-2">|</span>
            Cuenta conjunta: <span class="font-monospace">ES91 2100 0418 4502 0005 1332</span>
        </p>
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

            <!-- Ficha Menor 1 -->
            <div class="card card-soft p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-3">
                    <div class="d-flex align-items-center">
                        <div>
                            <h2 class="h5 fw-bold mb-0">Leo García Martínez</h2>
                            <span class="text-muted small">
                                <i class="bi bi-cake2 me-1"></i> 14/05/2018 (8 años)
                            </span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" title="Estado del menor en el acuerdo">
                            <i class="bi bi-check-circle-fill me-1"></i> Activo
                        </span>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" title="Grupo sanguíneo">
                            <i class="bi bi-droplet-fill me-1"></i> Grupo A+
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
                                Alergia al polen de las gramíneas en primavera.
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
                                Colegio Miguel Delibes | Curso: 3º B (Ed. Primaria)<br>
                                Tutora: Marta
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
                                Abuela María Luisa (611 22 33 44) | Pediatra (900 54 82 00)
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ficha Menor 2 -->
            <div class="card card-soft p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-3">
                    <div class="d-flex align-items-center">
                        <div>
                            <h2 class="h5 fw-bold mb-0">Sofía García Martínez</h2>
                            <span class="text-muted small">
                                <i class="bi bi-cake2 me-1"></i> 22/11/2021 (5 años)
                            </span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" title="Estado del menor en el acuerdo">
                            <i class="bi bi-check-circle-fill me-1"></i> Activo
                        </span>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" title="Grupo sanguíneo">
                            <i class="bi bi-droplet-fill me-1"></i> Grupo 0-
                        </span>
                        <button class="btn btn-sm btn-light border" title="Editar ficha" data-bs-toggle="modal" data-bs-target="#modalNuevoMenor">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </div>
                </div>

                <div class="row g-3 small">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded border h-100">
                            <div class="fw-semibold text-dark mb-1">
                                <i class="bi bi-heart-pulse text-danger me-1"></i> Especificaciones Médicas
                            </div>
                            <p class="text-muted mb-0">
                                Intolerancia a la lactosa. 
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded border h-100">
                            <div class="fw-semibold text-dark mb-1">
                                <i class="bi bi-book text-primary me-1"></i> Datos Escolares
                            </div>
                            <p class="text-muted mb-0">
                                Colegio Miguel Delibes | Curso: 3º B (Ed. Infantil)<br>
                                Tutora: Laura
                            </p>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-2 px-3 bg-warning-subtle border border-warning-subtle rounded d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <span class="fw-semibold text-dark">
                                <i class="bi bi-telephone-outbound text-warning-emphasis me-1"></i> Contactos de Emergencia:
                            </span>
                            <span class="text-dark">
                                Abuela María Luisa (611 22 33 44) | Pediatra (900 54 82 00)
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Progenitores y responsables del acuerdo -->
    <div class="col-lg-4">
        <div class="card card-soft p-4">
            <h2 class="h6 fw-bold mb-1">Miembros del Acuerdo</h2>
            <p class="text-muted small mb-3">Progenitores y responsables autorizados</p>

            <div class="d-flex flex-column gap-3">
                <!-- Progenitor 1 -->
                <div class="p-3 border rounded bg-light">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="fw-semibold small">Laura García López</span>
                        <span class="badge bg-primary-subtle text-primary">Progenitor</span>
                    </div>
                    <div class="text-muted small mb-2">laura.garcia@ejemplo.com</div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-2 small">
                        <span class="text-muted">Porcentaje de gastos:</span>
                        <span class="fw-bold text-dark">50.00 %</span>
                    </div>
                </div>

                <!-- Progenitor 2 -->
                <div class="p-3 border rounded bg-light">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="fw-semibold small">Carlos Martínez Ruiz</span>
                        <span class="badge bg-primary-subtle text-primary">Progenitor</span>
                    </div>
                    <div class="text-muted small mb-2">carlos.martinez@ejemplo.com</div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-2 small">
                        <span class="text-muted">Porcentaje de gastos:</span>
                        <span class="fw-bold text-dark">50.00 %</span>
                    </div>
                </div>

                <!-- Responsable autorizado -->
                <div class="p-3 border rounded">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="fw-semibold small">María Luisa López (Abuela)</span>
                        <span class="badge bg-secondary-subtle text-secondary">Responsable</span>
                    </div>
                    <div class="text-muted small mb-2">marialuisa.lopez@ejemplo.com</div>
                    <div class="border-top pt-2 small">
                        <span class="text-muted d-block">Permisos:</span>
                        <span class="text-dark">Ver calendario y entregas</span>
                    </div>
                </div>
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
            <form action="<?= Url::to(['site/menores']) ?>" method="get">
                <input type="hidden" name="r" value="site/menores">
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
                                <option value="0+">0+</option>
                                <option value="0-">0-</option>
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