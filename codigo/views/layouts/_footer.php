<?php
/** @var yii\web\View $this */

use yii\helpers\Url;
?>
<footer id="footer" class="mt-auto py-3 bg-body-tertiary border-top text-muted small">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>Control y Gestión de Custodia Compartida (Proyecto B)</span>
        <div class="d-flex gap-3">
            <a href="<?= Url::to(['site/funcionalidades']) ?>" class="text-muted text-decoration-none">Funcionalidades</a>
            <a href="<?= Url::to(['site/seguridad']) ?>" class="text-muted text-decoration-none">Seguridad y Privacidad</a>
            <a href="<?= Url::to(['panel/ayuda']) ?>" class="text-muted text-decoration-none">Ayuda/FAQ</a>
            <a href="<?= Url::to(['site/contacto']) ?>" class="text-muted text-decoration-none">Contacto</a>
        </div>
    </div>
</footer>