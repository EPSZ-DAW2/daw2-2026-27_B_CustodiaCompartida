<?php
/** @var yii\web\View $this */

use yii\helpers\Url;

$this->title = 'Seguridad y Privacidad';

$medidas = [
    ['bi-key', 'Contraseñas protegidas',
        'Tu contraseña nunca se guarda en texto plano: se almacena cifrada con un hash de un solo sentido (bcrypt). Nadie, ni siquiera el administrador, puede verla.'],
    ['bi-shield-lock', 'Control de accesos fallidos',
        'Si se supera un número configurable de intentos fallidos en un intervalo de tiempo, la cuenta se bloquea temporalmente y la incidencia queda registrada en un log de seguridad.'],
    ['bi-person-lock', 'Permisos por perfil',
        'Cada persona accede solo a los acuerdos y menores en los que participa, y cada responsable solo ve lo que el progenitor le haya permitido. El administrador no accede al contenido privado salvo lo necesario para resolver una incidencia.'],
    ['bi-diagram-3', 'Familias aisladas entre sí',
        'Los datos de cada acuerdo de custodia están separados. Aunque un progenitor tenga varios acuerdos con distintas personas, la información de uno nunca aparece en otro.'],
    ['bi-ticket-perforated', 'Acceso por invitación',
        'Para entrar en un acuerdo hace falta el código de invitación que facilita uno de sus participantes.'],
    ['bi-clock-history', 'Trazabilidad y mensajes íntegros',
        'Cada cambio queda registrado con fecha, hora y autor, y los mensajes enviados no pueden editarse ni borrarse. Ambos progenitores ven el mismo historial.'],
    ['bi-bug', 'Entradas validadas',
        'Los textos se limpian para evitar código malicioso, los formularios llevan protección frente a envíos no autorizados (CSRF) y los archivos que se suben se limitan a formatos y tamaños permitidos.'],
];

$faq = [
    ['¿Qué datos personales se guardan?',
        'Datos de tu cuenta (nombre, apellidos, correo electrónico y teléfono), los datos de los menores que tú o el otro progenitor déis de alta (nombre, fecha de nacimiento, centro escolar, datos médicos básicos y contactos de emergencia) y el contenido que introduzcáis: eventos, gastos, mensajes y documentos.'],
    ['¿Para qué se utilizan?',
        'Únicamente para ofrecer las funciones de la plataforma: organizar la custodia, avisar de cambios y conservar un historial claro. No se utilizan con fines publicitarios ni se ceden a terceros.'],
    ['¿Quién puede ver mi información?',
        'Solo los participantes del mismo acuerdo de custodia, según los permisos de cada uno. El otro progenitor ve la misma información compartida que tú; los responsables con permiso ven únicamente lo que se les haya autorizado.'],
    ['¿Puede el otro progenitor borrar o cambiar lo que escribí?',
        'No. Los mensajes enviados son inmutables y cada creación, modificación o anulación en el calendario, los gastos y otros módulos queda registrada con su fecha, hora y autor.'],
    ['¿Cómo protegéis los datos de los menores?',
        'Los datos de cada menor están vinculados a su acuerdo y solo los ven los participantes de ese acuerdo. Te recomendamos añadir únicamente los datos imprescindibles.'],
    ['¿Puedo consultar, corregir o eliminar mis datos?',
        'Puedes consultar y modificar tus datos desde tu perfil. Si quieres ejercer otros derechos, como la supresión, escríbenos desde la página de contacto.'],
    ['¿Tienen validez legal los registros de la plataforma?',
        'Se presentan como documentación organizada y fiable, pero su validez legal puede depender de la jurisdicción y de cada caso. Consulta con un profesional si lo necesitas.'],
];
?>

<div class="site-seguridad" data-bs-theme="light">

    <div class="text-center mb-5">
        <h1 class="h2 fw-bold mb-2">Seguridad y privacidad</h1>
        <p class="lead text-muted mx-auto mb-0" style="max-width: 760px;">
            Trabajamos con información familiar delicada. Así la protegemos y así la tratamos.
        </p>
    </div>

    <!-- Medidas -->
    <h2 class="h5 fw-bold mb-3">Cómo protegemos tu información</h2>
    <div class="row g-4 mb-5">
        <?php foreach ($medidas as [$icono, $titulo, $texto]): ?>
            <div class="col-md-6 col-xl-4">
                <div class="card card-soft h-100 p-4">
                    <div class="d-flex align-items-center mb-2">
                        <div class="bg-primary-subtle text-primary rounded-3 p-2 me-3">
                            <i class="bi <?= $icono ?> fs-5" aria-hidden="true"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-0"><?= $titulo ?></h3>
                    </div>
                    <p class="small text-muted mb-0"><?= $texto ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Preguntas frecuentes sobre protección de datos -->
    <h2 class="h5 fw-bold mb-3">Preguntas frecuentes sobre protección de datos</h2>
    <div class="accordion mb-5" id="acordeonPrivacidad">
        <?php foreach ($faq as $i => [$pregunta, $respuesta]): ?>
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button <?= $i === 0 ? '' : 'collapsed' ?>" type="button"
                            data-bs-toggle="collapse" data-bs-target="#priv<?= $i ?>"
                            aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="priv<?= $i ?>">
                        <?= $pregunta ?>
                    </button>
                </h3>
                <div id="priv<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>"
                     data-bs-parent="#acordeonPrivacidad">
                    <div class="accordion-body small text-muted"><?= $respuesta ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Buenas prácticas -->
    <div class="card card-soft p-4 mb-4">
        <h2 class="h5 fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-warning" aria-hidden="true"></i>Buenas prácticas</h2>
        <ul class="small text-muted mb-0">
            <li class="mb-1">Usa una contraseña larga y distinta a la de otros servicios.</li>
            <li class="mb-1">Comparte el código de invitación únicamente con la persona a la que quieres invitar.</li>
            <li class="mb-1">Cierra sesión en equipos compartidos y no marques «Recordarme» en ellos.</li>
            <li class="mb-0">Sube solo los documentos necesarios y revisa los permisos de cada responsable.</li>
        </ul>
    </div>

    <p class="small text-muted text-center mb-0">
        ¿Alguna duda sobre tus datos? <a href="<?= Url::to(['site/contacto']) ?>" class="text-decoration-none">Escríbenos</a>.
    </p>
</div>