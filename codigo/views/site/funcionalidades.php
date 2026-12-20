<?php
/** @var yii\web\View $this */

use yii\helpers\Url;

$this->title = 'Funcionalidades';

// Páginas de la zona privada que presenta esta página informativa.
$modulos = [
    ['bi-speedometer2', 'primary', 'Panel familiar',
        'Al entrar ves de un vistazo cómo está tu situación.',
        ['Próximo turno de custodia vigente', 'Próxima entrega o recogida, con hora y lugar', 'Avisos pendientes y cambios por aceptar', 'Saldo resumido de gastos compartidos', 'Próximas citas médicas y eventos escolares']],
    ['bi-people', 'success', 'Menores y acuerdos de custodia',
        'Un acuerdo agrupa a los progenitores y a los menores que comparten.',
        ['Varios hijos e hijas dentro de un mismo acuerdo', 'Acuerdos independientes si hay hijos con distintos progenitores', 'Ficha de cada menor: foto, centro escolar, datos médicos básicos, tallas y contactos de emergencia', 'Invitación al otro progenitor mediante código']],
    ['bi-calendar3', 'info', 'Calendario compartido',
        'Los dos hogares ven exactamente la misma planificación.',
        ['Vistas mensual, semanal y diaria', 'Colores por tipo de evento', 'Filtros por menor, tipo, fechas y progenitor', 'Los cambios se proponen y el otro progenitor los acepta o rechaza', 'Exportación a PDF o iCal (.ics)']],
    ['bi-arrow-left-right', 'warning', 'Entregas y recogidas',
        'Control de los intercambios de los menores entre hogares.',
        ['Menor o menores implicados, fecha, hora y lugar', 'Quién entrega y quién recoge', 'Confirmación de entrega realizada y aviso de retraso', 'Historial de entregas con filtros']],
    ['bi-wallet2', 'danger', 'Gastos y cuentas compartidas',
        'Cada gasto queda justificado y repartido con claridad.',
        ['Concepto, categoría, menor, importe y recibo adjunto', 'Porcentaje de reparto acordado (50-50, 60-40...)', 'Cálculo automático de lo que debe reembolsar cada progenitor', 'Estados: pendiente, aprobado, denegado con motivo o liquidado', 'Aportaciones y cargos de la cuenta conjunta', 'Balances y justificantes en PDF o CSV']],
    ['bi-chat-dots', 'primary', 'Mensajería por temas',
        'Conversaciones ordenadas y con constancia de lo hablado.',
        ['Hilos por tema: salud, educación, actividades, calendario, gastos o general', 'Fecha y hora exactas de envío y de lectura', 'Los mensajes enviados no se editan ni se borran: solo se añaden aclaraciones']],
    ['bi-folder2-open', 'secondary', 'Documentos',
        'Un archivo común para lo importante.',
        ['Convenios, autorizaciones, informes escolares y médicos, seguros y contactos de emergencia', 'PDF, Word, Excel e imágenes', 'Queda registrado quién subió cada documento y cuándo']],
    ['bi-bag-check', 'success', 'Listas para cambios de hogar',
        'Para que nada se quede olvidado de una casa a otra.',
        ['Listas de equipaje, ropa, material escolar, medicamentos y objetos personales', 'Plantillas reutilizables: fines de semana, vacaciones de verano...', 'Cada ítem se marca como preparado por quien entrega y recibido por quien recoge']],
    ['bi-bell', 'warning', 'Avisos y recordatorios',
        'Te avisamos de lo que necesita tu atención.',
        ['Cambios de calendario, entregas, nuevos gastos, mensajes y documentos', 'Recordatorios de citas', 'Indicador de avisos sin leer']],
    ['bi-clock-history', 'dark', 'Historial de cambios',
        'Transparencia total entre los dos progenitores.',
        ['Qué cambió, quién lo hizo y cuándo', 'Creaciones, modificaciones, aceptaciones, rechazos y anulaciones', 'Visible para ambos progenitores']],
];

// Leyenda de colores del calendario (coincide con la del calendario de la aplicación).
$leyenda = [
    ['Turno', 'text-primary', ''],
    ['Intercambio', 'text-success', ''],
    ['Vacaciones', 'text-info', ''],
    ['Cita médica', 'text-danger', ''],
    ['Actividad', '', 'color: #E67E22;'],
];

$perfiles = [
    ['bi-person-heart', 'Progenitor',
        'Crea acuerdos e invita al otro progenitor, gestiona las fichas de los menores, el calendario, las entregas, los gastos, los mensajes, los documentos y las listas. Solo accede a los acuerdos en los que participa.'],
    ['bi-person-check', 'Responsable con permiso',
        'Abuelos, nueva pareja o tutor legal autorizados por un progenitor en un acuerdo concreto. Consulta lo que se le permita (calendario, entregas, listas, contactos de emergencia), pero no aprueba cambios de custodia ni gastos.'],
    ['bi-person-gear', 'Administrador',
        'Mantiene la plataforma: usuarios, incidencias técnicas y configuración. No accede al contenido privado de los acuerdos salvo lo imprescindible para resolver una incidencia.'],
];
?>

<div class="site-funcionalidades" data-bs-theme="light">

    <!-- Cabecera -->
    <div class="text-center mb-5">
        <h1 class="h2 fw-bold mb-2">Funcionalidades</h1>
        <p class="lead text-muted mx-auto mb-4" style="max-width: 760px;">
            Una plataforma colaborativa para organizar la crianza de los hijos entre dos hogares:
            información centralizada, transparente y compartida, para reducir los malentendidos
            y centrar la atención en los menores.
        </p>
        <?php if (Yii::$app->user->isGuest): ?>
            <a href="<?= Url::to(['site/registro']) ?>" class="btn btn-primary px-4 me-2">Crear cuenta</a>
            <a href="<?= Url::to(['site/login']) ?>" class="btn btn-outline-primary px-4">Iniciar sesión</a>
        <?php else: ?>
            <a href="<?= Url::to(['site/grupo']) ?>" class="btn btn-primary px-4">Ir a mi espacio</a>
        <?php endif; ?>
    </div>

    <!-- Módulos -->
    <div class="row g-4 mb-5">
        <?php foreach ($modulos as [$icono, $color, $titulo, $resumen, $puntos]): ?>
            <div class="col-md-6 col-xl-4">
                <div class="card card-soft h-100 p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-<?= $color ?>-subtle text-<?= $color ?> rounded-3 p-2 me-3">
                            <i class="bi <?= $icono ?> fs-4" aria-hidden="true"></i>
                        </div>
                        <h2 class="h6 fw-bold mb-0"><?= $titulo ?></h2>
                    </div>
                    <p class="small fw-semibold mb-2"><?= $resumen ?></p>
                    <ul class="small text-muted ps-3 mb-0">
                        <?php foreach ($puntos as $punto): ?>
                            <li class="mb-1"><?= $punto ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Calendario por colores -->
    <div class="card card-soft p-4 mb-5">
        <div class="row align-items-center g-3">
            <div class="col-lg-5">
                <h2 class="h5 fw-bold mb-2">Un calendario que se entiende a primera vista</h2>
                <p class="small text-muted mb-0">
                    Cada tipo de evento tiene su color, de modo que los turnos de cada progenitor,
                    las vacaciones, los intercambios, las citas médicas y las actividades se distinguen
                    sin esfuerzo.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <?php foreach ($leyenda as [$etiqueta, $clase, $estilo]): ?>
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6 fw-normal">
                            <i class="bi bi-square-fill <?= $clase ?> me-1" style="<?= $estilo ?>" aria-hidden="true"></i>
                            <?= $etiqueta ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Perfiles -->
    <h2 class="h5 fw-bold mb-3">Quién usa la plataforma</h2>
    <div class="row g-4 mb-5">
        <?php foreach ($perfiles as [$icono, $nombre, $descripcion]): ?>
            <div class="col-md-4">
                <div class="card card-soft h-100 p-4">
                    <div class="text-primary mb-2"><i class="bi <?= $icono ?> fs-2" aria-hidden="true"></i></div>
                    <h3 class="h6 fw-bold"><?= $nombre ?></h3>
                    <p class="small text-muted mb-0"><?= $descripcion ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Cómo empezar -->
    <div class="card card-soft p-4 mb-4">
        <h2 class="h5 fw-bold mb-4 text-center">Cómo empezar</h2>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <span class="badge rounded-pill bg-primary mb-2 fs-6">1</span>
                <h3 class="h6 fw-bold">Regístrate</h3>
                <p class="small text-muted mb-0">Crea tu cuenta personal con tu correo electrónico y una contraseña.</p>
            </div>
            <div class="col-md-4">
                <span class="badge rounded-pill bg-primary mb-2 fs-6">2</span>
                <h3 class="h6 fw-bold">Crea un acuerdo o únete a uno</h3>
                <p class="small text-muted mb-0">Invita al otro progenitor con un código, o acepta la invitación que hayas recibido.</p>
            </div>
            <div class="col-md-4">
                <span class="badge rounded-pill bg-primary mb-2 fs-6">3</span>
                <h3 class="h6 fw-bold">Organizad juntos</h3>
                <p class="small text-muted mb-0">Dad de alta a los menores y compartid calendario, gastos, mensajes y documentos.</p>
            </div>
        </div>
    </div>

    <p class="small text-muted text-center mb-0">
        Los registros de la plataforma son una herramienta de organización; su validez legal puede depender
        de la jurisdicción y de cada caso. Consulta nuestra
        <a href="<?= Url::to(['site/seguridad']) ?>" class="text-decoration-none">seguridad y privacidad</a>.
    </p>
</div>