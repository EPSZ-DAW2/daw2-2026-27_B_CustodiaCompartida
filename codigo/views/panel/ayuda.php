<?php

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = 'Ayuda y preguntas frecuentes';
?>

<header class="card card-soft bg-primary-subtle p-4 p-md-5 mb-4">
    <h1 class="h2 fw-bold mb-2">Ayuda y preguntas frecuentes</h1>
    <p class="text-body-secondary mb-0">Consulta cómo empezar y cómo usar los acuerdos, las fichas y las listas.</p>
</header>

<div class="row g-4">
    <aside class="col-lg-3">
        <nav class="card card-soft list-group list-group-flush" aria-label="Temas de ayuda">
            <a class="list-group-item list-group-item-action" href="#acceso">Acceso y perfil</a>
            <a class="list-group-item list-group-item-action" href="#acuerdos">Acuerdos y fichas</a>
            <a class="list-group-item list-group-item-action" href="#organizacion">Calendario, entregas y listas</a>
        </nav>
    </aside>

    <div class="col-lg-9">
        <section class="card card-soft p-4 mb-4" aria-labelledby="acceso">
            <h2 class="h5 fw-bold mb-3" id="acceso">Acceso y perfil</h2>
            <details class="border-top py-3">
                <summary class="fw-semibold">¿Cómo entro en la aplicación?</summary>
                <p class="mt-2 mb-0">Abre <?= Html::a('Iniciar sesión', ['site/login']) ?> e introduce tu correo y tu contraseña. Si todavía no tienes cuenta, crea una desde <?= Html::a('Registrarse', ['site/registro']) ?>.</p>
            </details>
            <details class="border-top pt-3">
                <summary class="fw-semibold">¿Dónde cambio mi nombre o mi correo?</summary>
                <p class="mt-2 mb-0">Abre el menú con tu nombre, entra en «Mi Perfil» y guarda los cambios. Para cerrar la sesión usa «Cerrar sesión» en ese mismo menú.</p>
            </details>
        </section>

        <section class="card card-soft p-4 mb-4" aria-labelledby="acuerdos">
            <h2 class="h5 fw-bold mb-3" id="acuerdos">Acuerdos y fichas</h2>
            <details class="border-top py-3">
                <summary class="fw-semibold">¿Cómo creo o selecciono un acuerdo?</summary>
                <p class="mt-2 mb-0">En «Crear / Unirse a Acuerdo» puedes crear un acuerdo nuevo, que genera un código de invitación, o introducir el código que te haya dado el otro progenitor para unirte al suyo. Si perteneces a varios acuerdos, elige el activo en esa misma página o en el selector de la barra superior.</p>
            </details>
            <details class="border-top pt-3">
                <summary class="fw-semibold">¿Dónde añado a un menor o a un responsable?</summary>
                <p class="mt-2 mb-0">En «Menores y Responsables», abre «Añadir menor» o «Añadir responsable». Para añadir a un responsable debe estar ya registrado: escribe su correo. Si la persona ya tiene ficha, ábrela para editarla. Solo los progenitores del acuerdo pueden cambiar las fichas.</p>
            </details>
        </section>

        <section class="card card-soft p-4" aria-labelledby="organizacion">
            <h2 class="h5 fw-bold mb-3" id="organizacion">Calendario, entregas y listas</h2>
            <details class="border-top py-3">
                <summary class="fw-semibold">¿Dónde consulto una próxima entrega?</summary>
                <p class="mt-2 mb-0">El <?= Html::a('Panel', ['panel/index']) ?> muestra la agenda próxima, la siguiente entrega y cuántas entregas quedan por confirmar. En <?= Html::a('Entregas', ['panel/entregas']) ?> puedes ver qué llevar en cada una y filtrarlas por estado.</p>
            </details>
            <details class="border-top pt-3">
                <summary class="fw-semibold">¿Cómo marco un elemento como preparado?</summary>
                <p class="mt-2 mb-0">Abre <?= Html::a('Listas', ['panel/listas']) ?> y pulsa «Completar» junto al elemento. Si necesitas recuperarlo como pendiente, pulsa «Reabrir». Cada acuerdo tiene sus propias listas.</p>
            </details>
        </section>
    </div>
</div>
