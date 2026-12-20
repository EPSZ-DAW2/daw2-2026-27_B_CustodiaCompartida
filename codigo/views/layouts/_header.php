<?php
/** @var yii\web\View $this */

use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;

$isGuest = Yii::$app->user->isGuest;
/** @var \app\models\Usuario|null $user */
$user = $isGuest ? null : Yii::$app->user->identity;
$acuerdoActivo = Yii::$app->session->get('idCustodia'); 
?>
<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => '<strong>Custodia Compartida</strong>',
        'brandUrl' => ['site/index'],
        'options' => ['class' => 'navbar-expand-xl bg-body-tertiary border-bottom sticky-top py-2']
    ]);

    if ($isGuest) {
        echo Nav::widget([
            'options' => ['class' => 'navbar-nav me-auto mb-2 mb-xl-0'],
            'items' => [
                ['label' => 'Inicio', 'url' => ['site/index']],
                ['label' => 'Funcionalidades', 'url' => ['site/funcionalidades']],
                ['label' => 'Seguridad y Privacidad', 'url' => ['site/privacidad']],
                ['label' => 'Ayuda / FAQ', 'url' => ['site/ayuda']],
                ['label' => 'Contacto', 'url' => ['site/contact']],
                ['label' => 'Ayuda/FAQ', 'url' => ['panel/ayuda']],
            ]
        ]);
        ?>
        <div class="d-flex align-items-center mt-2 mt-xl-0">
            <a href="<?= Url::to(['site/login']) ?>" class="btn btn-sm btn-outline-primary px-3">
                Iniciar Sesión
            </a>
        </div>
        <?php
    } else {
        echo Nav::widget([
            'options' => ['class' => 'navbar-nav me-auto mb-2 mb-xl-0'],
            'items' => [
                ['label' => 'Panel', 'url' => ['panel/index']],
                ['label' => 'Calendario', 'url' => ['calendario/index']],
                ['label' => 'Entregas', 'url' => ['panel/entregas']],
                ['label' => 'Gastos', 'url' => ['site/gastos']],
                ['label' => 'Mensajes', 'url' => ['mensaje/mensajes']],
                ['label' => 'Documentos', 'url' => ['site/documentos']],
                ['label' => 'Listas', 'url' => ['panel/listas']],
                ['label' => 'Menores', 'url'=>['menor/menores']],
                ['label' => 'Ayuda/FAQ', 'url' => ['panel/ayuda']],
            ]
        ]);
        ?>
        <div class="d-flex align-items-center gap-3 mt-2 mt-xl-0">
            <!-- Seleccionar acuerdo activo -->
            <?= Html::beginForm(['site/cambiar-acuerdo'], 'post', ['class' => 'd-flex align-items-center']) ?>
                <div class="input-group input-group-sm" style="max-width: 220px;">
                    <span class="input-group-text border-end-0 text-muted"><i class="bi bi-diagram-3"></i></span>
                    <select name="idCustodia" class="form-select border-start-0" title="Acuerdo activo" onchange="this.form.submit()">
                        <?php if (!empty($user->idCustodias)): ?>
                            <?php foreach ($user->idCustodias as $acuerdo): ?>
                                <option value="<?= $acuerdo->idCustodia ?>" <?= ($acuerdo->idCustodia == $acuerdoActivo) ? 'selected' : '' ?>>
                                    Acuerdo #<?= Html::encode($acuerdo->idCustodia) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option disabled selected>Sin acuerdos</option>
                        <?php endif; ?>
                    </select>
                </div>
            <?= Html::endForm() ?>

            <!-- Menú de Usuario -->
            <div class="dropdown">
                <a class="btn btn-sm btn-outline-primary dropdown-toggle rounded-pill px-3" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i> <?= Html::encode($user->nombre . ' ' . $user->apellidos) ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><h6 class="dropdown-header">Rol: <?= Html::encode(ucfirst($user->rol)) ?></h6></li>
                    <li><a class="dropdown-item" href="<?= Url::to(['panel/grupo']) ?>"><i class="bi bi-plus-circle me-2"></i>Crear / Unirse a Acuerdo</a></li>
                    <li><a class="dropdown-item" href="<?= Url::to(['panel/menores']) ?>"><i class="bi bi-people me-2"></i>Menores y Responsables</a></li>
                    <li><a class="dropdown-item" href="<?= Url::to(['panel/perfil']) ?>"><i class="bi bi-gear me-2"></i>Mi Perfil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline']) ?>
                        <?= Html::submitButton(
                            '<i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión',
                            ['class' => 'dropdown-item text-danger']
                        ) ?>
                        <?= Html::endForm() ?>
                    </li>
                </ul>
            </div>
        </div>
        <?php
    }

    NavBar::end();
    ?>
</header>