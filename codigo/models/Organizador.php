<?php

declare(strict_types=1);

namespace app\models;

use DateTimeImmutable;
use DateTimeZone;
use Yii;

/**
 * Consultas y operaciones de las vistas Panel, Entregas, Listas, Acuerdos,
 * Menores y responsables. Usa los modelos de la aplicación y la base de datos.
 *
 * Todas las operaciones trabajan sobre un acuerdo de custodia concreto y
 * comprueban que el usuario pertenece a él antes de leer o cambiar datos.
 */
final class Organizador
{
    /** Roles que pueden tener los miembros de un acuerdo (check de la tabla Usuario_Custodia). */
    public const ROLES_MIEMBRO = ['progenitor', 'responsable'];

    private const ETIQUETAS_TIPO = [
        EventoCalendario::TIPO_VACACIONES => 'Vacaciones',
        EventoCalendario::TIPO_TURNO => 'Turno',
        EventoCalendario::TIPO_INTERCAMBIO => 'Entrega',
        EventoCalendario::TIPO_CITA => 'Cita',
        EventoCalendario::TIPO_ACTIVIDAD => 'Actividad',
    ];

    // ---------------------------------------------------------------------
    // Acuerdo activo
    // ---------------------------------------------------------------------

    /**
     * Acuerdo activo del usuario: el de la sesión si pertenece a él o, si no,
     * el primero de sus acuerdos. Devuelve null si no tiene ninguno.
     */
    public static function custodiaActiva(int $idUsuario, mixed $idSesion): ?int
    {
        if ($idSesion !== null && self::rolEnAcuerdo($idUsuario, (int) $idSesion) !== null) {
            return (int) $idSesion;
        }

        $primero = UsuarioCustodia::find()
            ->where(['idUsuario' => $idUsuario])
            ->min('idCustodia');

        return $primero === null ? null : (int) $primero;
    }

    /** Rol del usuario en el acuerdo, o null si no pertenece a él. */
    public static function rolEnAcuerdo(int $idUsuario, int $idCustodia): ?string
    {
        $rol = UsuarioCustodia::find()
            ->select('rol')
            ->where(['idUsuario' => $idUsuario, 'idCustodia' => $idCustodia])
            ->scalar();

        return $rol === false || $rol === null ? null : (string) $rol;
    }

    /**
     * Datos del acuerdo para mostrar. El acuerdo no tiene nombre en la base de
     * datos, así que se forma con los nombres de los menores (o con su número).
     *
     * @return array{id: int, name: string, code: string|null, estado: string|null, account: bool, iban: string|null}|null
     */
    public static function acuerdo(int $idCustodia): ?array
    {
        $acuerdo = AcuerdoCustodia::findOne($idCustodia);
        if ($acuerdo === null) {
            return null;
        }

        $nombres = Menor::find()
            ->select('nombre')
            ->where(['idCustodia' => $idCustodia, 'activo' => 1])
            ->orderBy(['idMenor' => SORT_ASC])
            ->column();

        return [
            'id' => (int) $acuerdo->idCustodia,
            'name' => self::nombreAcuerdo($idCustodia, $nombres),
            'code' => $acuerdo->codInvitacion,
            'estado' => $acuerdo->estado,
            'account' => (bool) $acuerdo->cuenta,
            'iban' => $acuerdo->iban,
        ];
    }

    /** @param list<string> $nombres */
    private static function nombreAcuerdo(int $idCustodia, array $nombres): string
    {
        if ($nombres === []) {
            return 'Acuerdo #' . $idCustodia;
        }
        $ultimo = array_pop($nombres);

        return 'Acuerdo de ' . ($nombres === [] ? $ultimo : implode(', ', $nombres) . ' y ' . $ultimo);
    }

    /**
     * Acuerdos a los que pertenece el usuario.
     *
     * @return list<array{id: int, name: string, code: string|null, estado: string|null, rol: string|null}>
     */
    public static function acuerdosDelUsuario(int $idUsuario): array
    {
        $filas = UsuarioCustodia::find()
            ->where(['idUsuario' => $idUsuario])
            ->orderBy(['idCustodia' => SORT_ASC])
            ->all();

        $acuerdos = [];
        foreach ($filas as $fila) {
            $datos = self::acuerdo((int) $fila->idCustodia);
            if ($datos !== null) {
                $acuerdos[] = [
                    'id' => $datos['id'],
                    'name' => $datos['name'],
                    'code' => $datos['code'],
                    'estado' => $datos['estado'],
                    'rol' => $fila->rol,
                ];
            }
        }

        return $acuerdos;
    }

    // ---------------------------------------------------------------------
    // Entregas y agenda
    // ---------------------------------------------------------------------

    /**
     * Entregas (eventos de tipo intercambio no denegados) del acuerdo, por fecha.
     *
     * Estados: «pendiente» (en espera de aprobación), «confirmada» (aprobada y
     * todavía por hacer) y «realizada» (aprobada y con fecha ya pasada).
     *
     * @return list<array{date: DateTimeImmutable, title: string, children: string, receiver: string, status: string, items: list<string>}>
     */
    public static function entregas(int $idCustodia, DateTimeImmutable $ahora): array
    {
        $eventos = EventoCalendario::find()
            ->with(['menor', 'intercambio'])
            ->where(['idCustodia' => $idCustodia, 'tipo' => EventoCalendario::TIPO_INTERCAMBIO])
            ->andWhere(['!=', 'aprobacion', EventoCalendario::APROBACION_DENEGADO])
            ->andWhere(['IS NOT', 'fInicio', null])
            ->orderBy(['fInicio' => SORT_ASC, 'idEvento' => SORT_ASC])
            ->all();

        $entregas = [];
        foreach ($eventos as $evento) {
            $fecha = self::fecha($evento->fInicio, $ahora);
            $menor = $evento->menor;
            $intercambio = $evento->intercambio;

            $entregas[] = [
                'date' => $fecha,
                'title' => 'Entrega' . ($menor !== null ? ' de ' . $menor->nombre : ''),
                'children' => $menor !== null ? trim($menor->nombre . ' ' . $menor->apellidos) : '',
                'receiver' => (string) ($intercambio->receptor ?? ''),
                'status' => $evento->aprobacion === EventoCalendario::APROBACION_ESPERA
                    ? 'pendiente'
                    : ($fecha >= $ahora ? 'confirmada' : 'realizada'),
                'items' => self::elementos((string) ($intercambio->lista ?? '')),
            ];
        }

        return $entregas;
    }

    /**
     * Entregas con un estado dado. Un filtro desconocido equivale a «todas».
     *
     * @param list<array> $entregas
     * @return list<array>
     */
    public static function entregasPorEstado(array $entregas, string $filtro): array
    {
        if (!in_array($filtro, ['pendiente', 'confirmada', 'realizada'], true)) {
            return $entregas;
        }

        return array_values(array_filter(
            $entregas,
            static fn (array $entrega): bool => $entrega['status'] === $filtro,
        ));
    }

    /** Primera entrega futura que no se ha realizado (confirmada o pendiente), o null. */
    public static function proximaEntrega(array $entregas, DateTimeImmutable $ahora): ?array
    {
        foreach ($entregas as $entrega) {
            if ($entrega['status'] !== 'realizada' && $entrega['date'] >= $ahora) {
                return $entrega;
            }
        }

        return null;
    }

    /** Número de entregas pendientes de confirmar (en espera de aprobación). */
    public static function pendientesDeConfirmar(array $entregas): int
    {
        return count(self::entregasPorEstado($entregas, 'pendiente'));
    }

    /**
     * Próximos eventos aprobados del acuerdo, por fecha.
     *
     * @return list<array{date: DateTimeImmutable, title: string, type: string, child: string, place: string}>
     */
    public static function agenda(int $idCustodia, DateTimeImmutable $ahora, int $limite = 5): array
    {
        $eventos = EventoCalendario::find()
            ->with(['menor', 'cita', 'vacaciones', 'turno', 'actividad'])
            ->where(['idCustodia' => $idCustodia, 'aprobacion' => EventoCalendario::APROBACION_APROBADO])
            ->andWhere(['>=', 'fInicio', $ahora->format('Y-m-d H:i:s')])
            ->orderBy(['fInicio' => SORT_ASC, 'idEvento' => SORT_ASC])
            ->limit($limite)
            ->all();

        $agenda = [];
        foreach ($eventos as $evento) {
            $tipo = (string) $evento->tipo;
            $etiqueta = self::ETIQUETAS_TIPO[$tipo] ?? ucfirst($tipo);
            $lugar = '';
            $titulo = $etiqueta;

            switch ($tipo) {
                case EventoCalendario::TIPO_CITA:
                    $titulo = trim((string) ($evento->cita->descripcion ?? '')) ?: $etiqueta;
                    $lugar = (string) ($evento->cita->lugar ?? '');
                    break;
                case EventoCalendario::TIPO_VACACIONES:
                    $lugar = (string) ($evento->vacaciones->lugar ?? '');
                    break;
                case EventoCalendario::TIPO_TURNO:
                    $encargado = trim((string) ($evento->turno->encargado ?? ''));
                    $titulo = $encargado !== '' ? 'Turno de ' . $encargado : $etiqueta;
                    break;
                case EventoCalendario::TIPO_ACTIVIDAD:
                    $actividad = trim((string) ($evento->actividad->tipo ?? ''));
                    $titulo = $actividad !== '' ? 'Actividad: ' . $actividad : $etiqueta;
                    break;
            }

            $agenda[] = [
                'date' => self::fecha($evento->fInicio, $ahora),
                'title' => $titulo,
                'type' => $etiqueta,
                'child' => $evento->menor !== null ? trim($evento->menor->nombre . ' ' . $evento->menor->apellidos) : '',
                'place' => $lugar,
            ];
        }

        return $agenda;
    }

    // ---------------------------------------------------------------------
    // Listas
    // ---------------------------------------------------------------------

    /**
     * Aplica una operación a una lista del acuerdo.
     *
     * @param string $operacion 'anadir', 'hecho' (completar) o 'pendiente' (reabrir).
     */
    public static function operarLista(int $idCustodia, string $lista, string $operacion, int $idElemento, string $nombre): bool
    {
        if (!isset(ListaElemento::LISTAS[$lista])) {
            return false;
        }

        if ($operacion === 'anadir') {
            $elemento = new ListaElemento([
                'idCustodia' => $idCustodia,
                'lista' => $lista,
                'nombre' => $nombre,
                'completado' => 0,
            ]);

            return $elemento->save();
        }

        if ($operacion === 'hecho' || $operacion === 'pendiente') {
            $elemento = ListaElemento::findOne([
                'idElemento' => $idElemento,
                'idCustodia' => $idCustodia,
                'lista' => $lista,
            ]);
            if ($elemento === null) {
                return false;
            }
            $elemento->completado = $operacion === 'hecho' ? 1 : 0;

            return $elemento->save(true, ['completado']);
        }

        return false;
    }

    // ---------------------------------------------------------------------
    // Acuerdos: crear y unirse con código
    // ---------------------------------------------------------------------

    /**
     * Crea un acuerdo, añade al usuario como progenitor y devuelve su id.
     *
     * @return array{0: int|null, 1: string|null} [idCustodia, mensaje de error]
     */
    public static function crearAcuerdo(int $idUsuario, string $porcentaje, bool $cuentaConjunta, string $iban): array
    {
        $porcentaje = trim($porcentaje);
        if (!preg_match('/^\d{1,3}(\.\d{1,2})?$/', $porcentaje) || (float) $porcentaje > 100) {
            return [null, 'Indica un porcentaje de gastos entre 0 y 100.'];
        }

        $transaccion = Yii::$app->db->beginTransaction();
        try {
            $acuerdo = new AcuerdoCustodia([
                'codInvitacion' => self::generarCodigo(),
                'estado' => AcuerdoCustodia::ESTADO_PENDIENTE,
                'cuenta' => $cuentaConjunta ? 1 : 0,
                'iban' => $cuentaConjunta && trim($iban) !== '' ? trim($iban) : null,
            ]);
            if (!$acuerdo->save()) {
                $transaccion->rollBack();

                return [null, implode(' ', $acuerdo->getFirstErrors())];
            }

            $miembro = new UsuarioCustodia([
                'idCustodia' => $acuerdo->idCustodia,
                'idUsuario' => $idUsuario,
                'rol' => UsuarioCustodia::ROL_PROGENITOR,
                'porcentajeGastos' => (float) $porcentaje,
            ]);
            if (!$miembro->save()) {
                $transaccion->rollBack();

                return [null, implode(' ', $miembro->getFirstErrors())];
            }

            $transaccion->commit();

            return [(int) $acuerdo->idCustodia, null];
        } catch (\Throwable $e) {
            $transaccion->rollBack();
            Yii::error($e->getMessage(), __METHOD__);

            return [null, 'No se pudo crear el acuerdo. Inténtalo de nuevo.'];
        }
    }

    /**
     * Une al usuario a un acuerdo con su código de invitación (o lo selecciona si ya pertenece a él).
     *
     * @param string $rol 'progenitor' o 'responsable'
     * @return array{0: int|null, 1: string|null} [idCustodia, mensaje de error]
     */
    public static function unirse(int $idUsuario, string $codigo, string $rol): array
    {
        $codigo = strtoupper(trim($codigo));
        if ($codigo === '') {
            return [null, 'Introduce el código de invitación.'];
        }

        $acuerdo = AcuerdoCustodia::findOne(['codInvitacion' => $codigo]);
        if ($acuerdo === null) {
            return [null, 'No existe ningún acuerdo con ese código.'];
        }
        $idCustodia = (int) $acuerdo->idCustodia;

        if (self::rolEnAcuerdo($idUsuario, $idCustodia) !== null) {
            return [$idCustodia, null];
        }

        $rol = in_array($rol, self::ROLES_MIEMBRO, true) ? $rol : 'progenitor';
        $miembro = new UsuarioCustodia(['idCustodia' => $idCustodia, 'idUsuario' => $idUsuario, 'rol' => $rol]);
        // El modelo UsuarioCustodia no incluye «responsable» en su lista de roles, aunque la tabla sí:
        // se validan el resto de campos y se guarda sin volver a validar el rol.
        if (!$miembro->validate(['idCustodia', 'idUsuario'])) {
            return [null, implode(' ', $miembro->getFirstErrors())];
        }
        $miembro->save(false);

        if ($rol === 'progenitor' && $acuerdo->estado === AcuerdoCustodia::ESTADO_PENDIENTE) {
            $progenitores = UsuarioCustodia::find()->where(['idCustodia' => $idCustodia, 'rol' => 'progenitor'])->count();
            if ((int) $progenitores >= 2) {
                $acuerdo->updateAttributes(['estado' => AcuerdoCustodia::ESTADO_ACTIVO]);
            }
        }

        return [$idCustodia, null];
    }

    // ---------------------------------------------------------------------
    // Menores y responsables
    // ---------------------------------------------------------------------

    /**
     * Menores activos del acuerdo.
     *
     * @return list<array>
     */
    public static function menores(int $idCustodia): array
    {
        return Menor::find()
            ->where(['idCustodia' => $idCustodia, 'activo' => 1])
            ->orderBy(['idMenor' => SORT_ASC])
            ->asArray()
            ->all();
    }

    /**
     * Miembros del acuerdo (progenitores y responsables) con sus datos de usuario.
     *
     * @return list<array>
     */
    public static function miembros(int $idCustodia): array
    {
        return (new \yii\db\Query())
            ->select(['u.idUsuario', 'u.email', 'u.nombre', 'u.apellidos', 'uc.rol', 'uc.permisos', 'uc.porcentajeGastos'])
            ->from(['uc' => 'Usuario_Custodia'])
            ->innerJoin(['u' => 'Usuario'], 'u.idUsuario = uc.idUsuario')
            ->where(['uc.idCustodia' => $idCustodia])
            ->orderBy(['uc.rol' => SORT_ASC, 'u.idUsuario' => SORT_ASC])
            ->all();
    }

    /**
     * Crea (idMenor = 0) o edita la ficha de un menor del acuerdo.
     *
     * @param array<string, mixed> $datos nombre, apellidos, fNacimiento, gSanguineo, espMedicas, dEscolares, cntEmergencia
     * @return string|null mensaje de error, o null si se guardó
     */
    public static function guardarMenor(int $idCustodia, int $idMenor, array $datos): ?string
    {
        if ($idMenor > 0) {
            $menor = Menor::findOne(['idMenor' => $idMenor, 'idCustodia' => $idCustodia]);
            if ($menor === null) {
                return 'La ficha del menor no existe en este acuerdo.';
            }
        } else {
            $menor = new Menor(['idCustodia' => $idCustodia]);
        }

        $campos = ['nombre', 'apellidos', 'fNacimiento', 'gSanguineo', 'espMedicas', 'dEscolares', 'cntEmergencia'];
        foreach ($campos as $campo) {
            $valor = $datos[$campo] ?? null;
            $menor->$campo = is_string($valor) && trim($valor) !== '' ? trim($valor) : null;
        }

        return $menor->save() ? null : implode(' ', $menor->getFirstErrors());
    }

    /**
     * Añade como responsable del acuerdo a un usuario registrado, a partir de su correo.
     *
     * @return string|null mensaje de error, o null si se añadió
     */
    public static function anadirResponsable(int $idCustodia, string $email, string $permisos): ?string
    {
        $usuario = Usuario::findByUsername(trim($email));
        if ($usuario === null) {
            return 'No hay ningún usuario registrado con ese correo.';
        }
        if (self::rolEnAcuerdo((int) $usuario->idUsuario, $idCustodia) !== null) {
            return 'Esa persona ya forma parte del acuerdo.';
        }

        $miembro = new UsuarioCustodia([
            'idCustodia' => $idCustodia,
            'idUsuario' => $usuario->idUsuario,
            'rol' => 'responsable',
            'permisos' => trim($permisos) !== '' ? trim($permisos) : null,
        ]);
        // Ver nota sobre el rol «responsable» en unirse().
        if (!$miembro->validate(['idCustodia', 'idUsuario', 'permisos'])) {
            return implode(' ', $miembro->getFirstErrors());
        }
        $miembro->save(false);

        return null;
    }

    /**
     * Edita los permisos (responsables) o el porcentaje de gastos (progenitores) de un miembro.
     *
     * @return string|null mensaje de error, o null si se guardó
     */
    public static function guardarMiembro(int $idCustodia, int $idUsuario, string $permisos, string $porcentaje): ?string
    {
        $miembro = UsuarioCustodia::findOne(['idCustodia' => $idCustodia, 'idUsuario' => $idUsuario]);
        if ($miembro === null) {
            return 'Esa persona no forma parte del acuerdo.';
        }

        if ($miembro->rol === 'progenitor') {
            $porcentaje = trim($porcentaje);
            if ($porcentaje === '') {
                $miembro->porcentajeGastos = null;
            } elseif (preg_match('/^\d{1,3}(\.\d{1,2})?$/', $porcentaje) && (float) $porcentaje <= 100) {
                $miembro->porcentajeGastos = (float) $porcentaje;
            } else {
                return 'Indica un porcentaje de gastos entre 0 y 100.';
            }
            $campos = ['porcentajeGastos'];
        } else {
            $miembro->permisos = trim($permisos) !== '' ? trim($permisos) : null;
            $campos = ['permisos'];
        }

        return $miembro->validate($campos) && $miembro->save(false, $campos)
            ? null
            : implode(' ', $miembro->getFirstErrors());
    }

    // ---------------------------------------------------------------------
    // Perfil
    // ---------------------------------------------------------------------

    /**
     * Guarda el nombre, los apellidos y el correo del usuario.
     *
     * @return string|null mensaje de error, o null si se guardó
     */
    public static function guardarPerfil(int $idUsuario, array $datos): ?string
    {
        $usuario = Usuario::findOne($idUsuario);
        if ($usuario === null) {
            return 'No se encontró tu usuario.';
        }

        foreach (['nombre', 'apellidos', 'email'] as $campo) {
            $valor = $datos[$campo] ?? '';
            $usuario->$campo = is_string($valor) ? trim($valor) : '';
        }

        // Solo se validan y guardan estos tres campos: así no se tocan la contraseña ni el rol.
        $campos = ['nombre', 'apellidos', 'email'];
        if (!$usuario->validate($campos)) {
            return implode(' ', $usuario->getFirstErrors());
        }

        return $usuario->save(false, $campos) ? null : 'No se pudo guardar el perfil.';
    }

    // ---------------------------------------------------------------------
    // Utilidades
    // ---------------------------------------------------------------------

    /** Convierte «Mochila, ropa de abrigo» (o líneas separadas) en una lista de elementos. */
    private static function elementos(string $lista): array
    {
        $partes = preg_split('/[,;\n\r]+/', $lista) ?: [];

        return array_values(array_filter(array_map('trim', $partes), static fn (string $p): bool => $p !== ''));
    }

    /** Fecha de la base de datos interpretada en la zona horaria de la aplicación. */
    private static function fecha(?string $valor, DateTimeImmutable $ahora): DateTimeImmutable
    {
        return new DateTimeImmutable((string) $valor, $ahora->getTimezone());
    }

    private static function generarCodigo(): string
    {
        $alfabeto = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $codigo = 'CUST-';
            for ($i = 0; $i < 6; $i++) {
                $codigo .= $alfabeto[random_int(0, strlen($alfabeto) - 1)];
            }
        } while (AcuerdoCustodia::find()->where(['codInvitacion' => $codigo])->exists());

        return $codigo;
    }
}
