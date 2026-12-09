<?php
/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;
?>
<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => '<strong>Custodia Compartida</strong>',
        'brandUrl' => ['site/index'],
        'options' => ['class' => 'navbar-expand-xl bg-body-tertiary border-bottom sticky-top py-2']
    ]);

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav me-auto mb-2 mb-xl-0'],
        'items' => [
            ['label' => 'Inicio', 'url' => ['site/index']],
            ['label' => 'Panel', 'url' => ['site/dashboard']],
            ['label' => 'Calendario', 'url' => ['site/calendario']],
            ['label' => 'Entregas', 'url' => ['site/entregas']],
            ['label' => 'Gastos', 'url' => ['site/gastos']],
            ['label' => 'Mensajes', 'url' => ['site/mensajes']],
            ['label' => 'Documentos', 'url' => ['site/documentos']],
            ['label' => 'Listas', 'url' => ['site/listas']],

            /* En caso de no estar logueado
            ['label' => 'Funcionalidades', 'url' => ['site/funcionalidades']],
            ['label' => 'Seguridad y Privacidad', 'url' => ['site/seguridad']],
            ['label' => 'Ayuda/FAQ', 'url' => ['site/ayuda']],
            ['label' => 'Contacto', 'url' => ['site/contacto']], */
        ]
    ]);
    ?>

    <!-- En caso de ser invitado, esto será lo que se mostrará
    <div class="d-flex align-items-center gap-2 mt-2 mt-xl-0">
            <a href="<?= Url::to(['site/login']) ?>" class="btn btn-sm btn-outline-primary px-3">
                Iniciar Sesión
            </a>
            <a href="<?= Url::to(['site/registro']) ?>" class="btn btn-sm btn-primary px-3">
                Registrarse
            </a>
    </div> -->

    <div class="d-flex align-items-center gap-3 mt-2 mt-xl-0">
        <!-- Seleccionar acuerdo / menor -->
        <div class="input-group input-group-sm" style="max-width: 220px;">
            <span class="input-group-text border-end-0 text-muted"><i class="bi bi-diagram-3"></i></span>
            <select class="form-select border-start-0" title="Acuerdo o menor activo">
                <option selected>Acuerdo: Leo y Sofía</option>
                <option>Acuerdo: Marta</option>
            </select>
        </div>

        <!-- Menú de Usuario -->
        <div class="dropdown">
            <a class="btn btn-sm btn-outline-primary dropdown-toggle rounded-pill px-3" href="#" role="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-1"></i> Miguel Montes
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><h6 class="dropdown-header">Rol: Progenitor</h6></li>
                <li><a class="dropdown-item" href="<?= Url::to(['site/grupo']) ?>"><i class="bi bi-plus-circle me-2"></i>Crear / Unirse a Acuerdo</a></li>
                <li><a class="dropdown-item" href="<?= Url::to(['site/menores']) ?>"><i class="bi bi-people me-2"></i>Menores y Responsables</a></li>
                <li><a class="dropdown-item" href="<?= Url::to(['site/perfil']) ?>"><i class="bi bi-gear me-2"></i>Mi Perfil</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= Url::to(['site/login']) ?>"><i class="bi bi-box-arrow-in-right me-2"></i>Iniciar sesión</a></li>
                <!-- Si ya hay una sesión activa
                <li><a class="dropdown-item" href="<?= Url::to(['site/index']) ?>"><i class="bi bi-box-arrow-in-right me-2"></i>Cerrar sesión</a></li> -->
            </ul>
        </div>
    </div>

    <?php NavBar::end(); ?>
</header>