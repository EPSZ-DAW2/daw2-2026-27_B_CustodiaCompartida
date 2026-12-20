<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\db\ActiveQuery;
use yii\web\UploadedFile;

/**
 * Lógica de la vista «Gastos»: consultas, reglas de validación/disputa/liquidación,
 * cálculo automático del reembolso entre progenitores y saldo de la cuenta conjunta.
 *
 * Todas las operaciones reciben el acuerdo activo y el usuario, y comprueban que el
 * usuario pertenece al acuerdo (y que es progenitor para escribir) antes de leer o
 * cambiar datos.
 */
final class GestorGastos
{
    public const ROL_PROGENITOR = 'progenitor';

    /** Carpeta de los recibos. Está en «runtime» (fuera de web/ y sin versionar en git). */
    public const DIR_RECIBOS = '@runtime/gastos';

    public const MAX_BYTES_RECIBO = 5242880; // 5 MB

    /** extensión => tipos MIME aceptados */
    public const RECIBOS_PERMITIDOS = [
        'pdf' => ['application/pdf'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
    ];

    // ---------------------------------------------------------------------
    // Acuerdo activo y permisos
    // ---------------------------------------------------------------------

    /** Acuerdo de la sesión si el usuario pertenece a él; si no, el primero de sus acuerdos; si no, null. */
    public static function custodiaActiva(int $idUsuario, mixed $idSesion): ?int
    {
        if ($idSesion !== null && self::rol($idUsuario, (int) $idSesion) !== null) {
            return (int) $idSesion;
        }

        $primero = UsuarioCustodia::find()->where(['idUsuario' => $idUsuario])->min('idCustodia');

        return $primero === null ? null : (int) $primero;
    }

    /** Rol del usuario en el acuerdo o null si no pertenece a él. */
    public static function rol(int $idUsuario, int $idCustodia): ?string
    {
        $rol = UsuarioCustodia::find()
            ->select('rol')
            ->where(['idUsuario' => $idUsuario, 'idCustodia' => $idCustodia])
            ->scalar();

        return $rol === false || $rol === null ? null : (string) $rol;
    }

    public static function esProgenitor(int $idUsuario, int $idCustodia): bool
    {
        return self::rol($idUsuario, $idCustodia) === self::ROL_PROGENITOR;
    }

    /** @return array{activa: bool, iban: ?string} */
    public static function cuenta(int $idCustodia): array
    {
        $acuerdo = AcuerdoCustodia::findOne($idCustodia);

        return [
            'activa' => $acuerdo !== null && (bool) $acuerdo->cuenta,
            'iban' => $acuerdo?->iban,
        ];
    }

    /**
     * Progenitores del acuerdo con su porcentaje de gastos.
     *
     * @return array<int, array{id: int, nombre: string, pct: float}>
     */
    public static function progenitores(int $idCustodia): array
    {
        $filas = UsuarioCustodia::find()
            ->where(['idCustodia' => $idCustodia, 'rol' => self::ROL_PROGENITOR])
            ->with('idUsuario0')
            ->orderBy(['idUsuario' => SORT_ASC])
            ->all();

        $res = [];
        foreach ($filas as $fila) {
            $u = $fila->idUsuario0;
            $res[(int) $fila->idUsuario] = [
                'id' => (int) $fila->idUsuario,
                'nombre' => $u !== null ? trim($u->nombre . ' ' . $u->apellidos) : 'Usuario ' . $fila->idUsuario,
                'pct' => $fila->porcentajeGastos === null ? 0.0 : (float) $fila->porcentajeGastos,
            ];
        }

        return $res;
    }

    // ---------------------------------------------------------------------
    // Consultas
    // ---------------------------------------------------------------------

    /**
     * Normaliza los filtros recibidos por GET (lista blanca).
     *
     * @return array{tipo: string, categoria: string, estado: string, desde: string, hasta: string, q: string}
     */
    public static function filtros(array $get): array
    {
        $texto = static fn (string $k): string => is_string($get[$k] ?? null) ? trim($get[$k]) : '';
        $fecha = static fn (string $v): string => preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) === 1 ? $v : '';

        $tipo = $texto('tipo');
        $categoria = $texto('categoria');
        $estado = $texto('estado');

        return [
            'tipo' => isset(GastoCompartido::TIPOS[$tipo]) ? $tipo : '',
            'categoria' => isset(GastoCompartido::CATEGORIAS[$categoria]) ? $categoria : '',
            'estado' => isset(GastoCompartido::ESTADOS[$estado]) ? $estado : '',
            'desde' => $fecha($texto('desde')),
            'hasta' => $fecha($texto('hasta')),
            'q' => mb_substr($texto('q'), 0, 100),
        ];
    }

    public static function consulta(int $idCustodia, array $filtros): ActiveQuery
    {
        $q = GastoCompartido::find()
            ->with(['usuario', 'revisor'])
            ->where(['idCustodia' => $idCustodia])
            ->orderBy(['fecha' => SORT_DESC, 'idMovimiento' => SORT_DESC]);

        foreach (['tipo', 'categoria', 'estado'] as $campo) {
            if (($filtros[$campo] ?? '') !== '') {
                $q->andWhere([$campo => $filtros[$campo]]);
            }
        }
        if (($filtros['desde'] ?? '') !== '') {
            $q->andWhere(['>=', 'fecha', $filtros['desde']]);
        }
        if (($filtros['hasta'] ?? '') !== '') {
            $q->andWhere(['<=', 'fecha', $filtros['hasta']]);
        }
        if (($filtros['q'] ?? '') !== '') {
            $q->andWhere(['like', 'concepto', $filtros['q']]);
        }

        return $q;
    }

    /**
     * Resumen por estado (número de movimientos) y gasto por categoría (aprobado o liquidado).
     *
     * @return array{porEstado: array<string,int>, porCategoria: array<string,float>, totalGastado: float}
     */
    public static function resumen(int $idCustodia): array
    {
        $porEstado = array_fill_keys(array_keys(GastoCompartido::ESTADOS), 0);
        foreach (GastoCompartido::find()->select(['estado', 'n' => 'COUNT(*)'])
            ->where(['idCustodia' => $idCustodia])->groupBy('estado')->asArray()->all() as $fila) {
            if (isset($porEstado[$fila['estado']])) {
                $porEstado[$fila['estado']] = (int) $fila['n'];
            }
        }

        $porCategoria = array_fill_keys(array_keys(GastoCompartido::CATEGORIAS), 0.0);
        $total = 0.0;
        $filas = GastoCompartido::find()
            ->select(['categoria', 'total' => 'SUM(cantidad)'])
            ->where(['idCustodia' => $idCustodia])
            ->andWhere(['in', 'estado', [GastoCompartido::EST_APROBADO, GastoCompartido::EST_LIQUIDADO]])
            ->andWhere(['in', 'tipo', [GastoCompartido::TIPO_INDIVIDUAL, GastoCompartido::TIPO_CONJUNTA]])
            ->groupBy('categoria')->asArray()->all();
        foreach ($filas as $fila) {
            $cat = isset($porCategoria[$fila['categoria']]) ? $fila['categoria'] : 'otros';
            $porCategoria[$cat] += (float) $fila['total'];
            $total += (float) $fila['total'];
        }

        return ['porEstado' => $porEstado, 'porCategoria' => $porCategoria, 'totalGastado' => $total];
    }

    /**
     * Saldo de la cuenta conjunta: aportaciones aprobadas menos cargos aprobados.
     * Lo que aún no ha revisado el otro progenitor se muestra aparte (no cuenta en el saldo).
     *
     * @return array{aportaciones: float, cargos: float, saldo: float, pendiente: float}
     */
    public static function saldoCuenta(int $idCustodia): array
    {
        $suma = static function (string $tipo, array $estados) use ($idCustodia): float {
            return (float) GastoCompartido::find()
                ->where(['idCustodia' => $idCustodia, 'tipo' => $tipo])
                ->andWhere(['in', 'estado', $estados])
                ->sum('cantidad');
        };
        $ok = [GastoCompartido::EST_APROBADO, GastoCompartido::EST_LIQUIDADO];
        $pend = [GastoCompartido::EST_PENDIENTE];

        $aportaciones = $suma(GastoCompartido::TIPO_APORTACION, $ok);
        $cargos = $suma(GastoCompartido::TIPO_CONJUNTA, $ok);

        return [
            'aportaciones' => $aportaciones,
            'cargos' => $cargos,
            'saldo' => round($aportaciones - $cargos, 2),
            'pendiente' => $suma(GastoCompartido::TIPO_APORTACION, $pend) + $suma(GastoCompartido::TIPO_CONJUNTA, $pend),
        ];
    }

    // ---------------------------------------------------------------------
    // Reembolso automático entre progenitores
    // ---------------------------------------------------------------------

    /**
     * Reembolso pendiente: gastos individuales aprobados y todavía sin liquidar.
     *
     * @return array{ids: list<int>, total: float, neto: array<int,float>, transferencias: list<array{de:int,a:int,importe:float}>}
     */
    public static function reembolso(int $idCustodia): array
    {
        $gastos = GastoCompartido::find()
            ->where([
                'idCustodia' => $idCustodia,
                'tipo' => GastoCompartido::TIPO_INDIVIDUAL,
                'estado' => GastoCompartido::EST_APROBADO,
            ])
            ->orderBy(['idMovimiento' => SORT_ASC])
            ->all();

        $pesos = [];
        foreach (self::progenitores($idCustodia) as $p) {
            $pesos[$p['id']] = $p['pct'];
        }

        $filas = [];
        $ids = [];
        $total = 0.0;
        foreach ($gastos as $g) {
            $filas[] = ['idUsuario' => (int) $g->idUsuario, 'cantidad' => (float) $g->cantidad];
            $ids[] = (int) $g->idMovimiento;
            $total += (float) $g->cantidad;
        }

        $r = self::calcularReparto($filas, $pesos);
        $r['ids'] = $ids;
        $r['total'] = round($total, 2);

        return $r;
    }

    /**
     * Reparto de una lista de gastos pagados por distintos progenitores según sus porcentajes.
     * Trabaja en céntimos enteros (sin errores de coma flotante) y reparte los céntimos sobrantes
     * a quien tiene mayor resto, de forma que la suma de lo que se debe es siempre exacta.
     *
     * @param list<array{idUsuario:int,cantidad:float}> $gastos
     * @param array<int,float> $pesos idUsuario => porcentaje (si todos son 0 se reparte a partes iguales)
     * @return array{neto: array<int,float>, transferencias: list<array{de:int,a:int,importe:float}>}
     */
    public static function calcularReparto(array $gastos, array $pesos): array
    {
        $uids = array_keys($pesos);
        if ($uids === []) {
            return ['neto' => [], 'transferencias' => []];
        }
        $suma = array_sum($pesos);
        if ($suma <= 0) {
            $pesos = array_fill_keys($uids, 1.0);
            $suma = (float) count($uids);
        }

        $neto = array_fill_keys($uids, 0); // céntimos: pagado - debido
        foreach ($gastos as $g) {
            $cent = (int) round($g['cantidad'] * 100);
            $pagador = (int) $g['idUsuario'];
            $neto[$pagador] = ($neto[$pagador] ?? 0) + $cent;

            $partes = [];
            $asignado = 0;
            foreach ($uids as $orden => $u) {
                $exacto = $cent * $pesos[$u] / $suma;
                $base = (int) floor($exacto + 1e-9);
                $partes[] = ['u' => $u, 'base' => $base, 'resto' => $exacto - $base, 'orden' => $orden];
                $asignado += $base;
            }
            usort($partes, static fn (array $a, array $b): int => [$b['resto'], $a['orden']] <=> [$a['resto'], $b['orden']]);
            for ($i = 0, $faltan = $cent - $asignado; $i < $faltan; $i++) {
                $partes[$i % count($partes)]['base']++;
            }
            foreach ($partes as $p) {
                $neto[$p['u']] -= $p['base'];
            }
        }

        $deudores = [];
        $acreedores = [];
        foreach ($neto as $u => $c) {
            if ($c < 0) {
                $deudores[$u] = -$c;
            } elseif ($c > 0) {
                $acreedores[$u] = $c;
            }
        }
        arsort($deudores);
        arsort($acreedores);

        $transferencias = [];
        foreach ($deudores as $d => $debe) {
            foreach ($acreedores as $a => $recibe) {
                if ($debe <= 0) {
                    break;
                }
                if ($recibe <= 0) {
                    continue;
                }
                $mueve = min($debe, $recibe);
                $transferencias[] = ['de' => (int) $d, 'a' => (int) $a, 'importe' => round($mueve / 100, 2)];
                $debe -= $mueve;
                $acreedores[$a] -= $mueve;
            }
        }

        return [
            'neto' => array_map(static fn (int $c): float => $c / 100, $neto),
            'transferencias' => $transferencias,
        ];
    }

    // ---------------------------------------------------------------------
    // Altas, ediciones y flujo de validación
    // ---------------------------------------------------------------------

    /**
     * Registra un movimiento nuevo del progenitor.
     *
     * @return array{0: GastoCompartido, 1: bool} [modelo (con errores si falla), guardado]
     */
    public static function crear(int $idCustodia, int $idUsuario, array $post, ?UploadedFile $recibo): array
    {
        $m = new GastoCompartido(['scenario' => GastoCompartido::SCENARIO_GUARDAR]);
        $m->load($post);
        $m->idCustodia = $idCustodia;
        $m->idUsuario = $idUsuario;
        $m->estado = GastoCompartido::EST_PENDIENTE;

        if (!self::esProgenitor($idUsuario, $idCustodia)) {
            $m->addError('concepto', 'Solo los progenitores del acuerdo pueden registrar movimientos.');

            return [$m, false];
        }
        // Los movimientos de la cuenta conjunta solo existen si el acuerdo tiene cuenta.
        if (in_array($m->tipo, [GastoCompartido::TIPO_CONJUNTA, GastoCompartido::TIPO_APORTACION], true)
            && !self::cuenta($idCustodia)['activa']) {
            $m->addError('tipo', 'Este acuerdo no tiene cuenta conjunta.');

            return [$m, false];
        }

        $nombreArchivo = null;
        if ($recibo !== null && $recibo->error !== UPLOAD_ERR_NO_FILE) {
            [$nombreArchivo, $errorArchivo] = self::guardarRecibo($recibo, $idCustodia);
            if ($errorArchivo !== null) {
                $m->addError('ruta', $errorArchivo);

                return [$m, false];
            }
            $m->ruta = $nombreArchivo;
        }

        if (!$m->validate()) {
            self::borrarArchivo($nombreArchivo);

            return [$m, false];
        }
        if (!$m->save(false)) {
            self::borrarArchivo($nombreArchivo);
            $m->addError('concepto', 'No se pudo guardar el movimiento. Inténtalo de nuevo.');

            return [$m, false];
        }

        return [$m, true];
    }

    /** Movimiento del acuerdo o null (nunca se busca solo por id). */
    public static function buscar(int $idCustodia, int $idMovimiento): ?GastoCompartido
    {
        return GastoCompartido::findOne(['idMovimiento' => $idMovimiento, 'idCustodia' => $idCustodia]);
    }

    /**
     * Edita un movimiento propio mientras está pendiente o disputado. Vuelve a «Pendiente_Revision».
     *
     * @return array{0: GastoCompartido|null, 1: bool, 2: ?string} [modelo, guardado, error general]
     */
    public static function editar(int $idCustodia, int $idUsuario, int $idMovimiento, array $post, ?UploadedFile $recibo): array
    {
        $m = self::buscar($idCustodia, $idMovimiento);
        if ($m === null) {
            return [null, false, 'El movimiento no existe en este acuerdo.'];
        }
        if ((int) $m->idUsuario !== $idUsuario || !self::esProgenitor($idUsuario, $idCustodia)) {
            return [$m, false, 'Solo quien registró el movimiento puede editarlo.'];
        }
        if (!$m->esEditable()) {
            return [$m, false, 'Un movimiento aprobado o liquidado ya no se puede editar.'];
        }

        $m->scenario = GastoCompartido::SCENARIO_GUARDAR;
        $m->load($post);
        $m->estado = GastoCompartido::EST_PENDIENTE;

        $rutaAnterior = $m->ruta;
        $nuevoArchivo = null;
        if ($recibo !== null && $recibo->error !== UPLOAD_ERR_NO_FILE) {
            [$nuevoArchivo, $errorArchivo] = self::guardarRecibo($recibo, $idCustodia);
            if ($errorArchivo !== null) {
                $m->addError('ruta', $errorArchivo);

                return [$m, false, null];
            }
            $m->ruta = $nuevoArchivo;
        }

        if (!$m->validate()) {
            self::borrarArchivo($nuevoArchivo);

            return [$m, false, null];
        }

        $m->motivoDisputa = null;
        $m->idRevisor = null;
        $m->fRevision = null;
        if (!$m->save(false)) {
            self::borrarArchivo($nuevoArchivo);

            return [$m, false, 'No se pudo guardar el movimiento. Inténtalo de nuevo.'];
        }
        if ($nuevoArchivo !== null) {
            self::borrarArchivo($rutaAnterior);
        }

        return [$m, true, null];
    }

    /** Aprobación por otro progenitor. Devuelve un mensaje de error o null. */
    public static function aprobar(int $idCustodia, int $idUsuario, int $idMovimiento): ?string
    {
        $m = self::movimientoRevisable($idCustodia, $idUsuario, $idMovimiento, $error);
        if ($m === null) {
            return $error;
        }
        $m->estado = GastoCompartido::EST_APROBADO;
        $m->motivoDisputa = null;
        $m->idRevisor = $idUsuario;
        $m->fRevision = date('Y-m-d H:i:s');

        return $m->save(false) ? null : 'No se pudo aprobar el movimiento.';
    }

    /** Disputa (con motivo obligatorio) por otro progenitor. Devuelve un mensaje de error o null. */
    public static function disputar(int $idCustodia, int $idUsuario, int $idMovimiento, string $motivo): ?string
    {
        $m = self::movimientoRevisable($idCustodia, $idUsuario, $idMovimiento, $error);
        if ($m === null) {
            return $error;
        }
        $m->scenario = GastoCompartido::SCENARIO_DISPUTAR;
        $m->motivoDisputa = $motivo;
        $m->estado = GastoCompartido::EST_DISPUTADO;
        if (!$m->validate()) {
            return implode(' ', $m->getFirstErrors());
        }
        $m->idRevisor = $idUsuario;
        $m->fRevision = date('Y-m-d H:i:s');

        return $m->save(false) ? null : 'No se pudo registrar la disputa.';
    }

    /**
     * Solo se revisan movimientos de otro progenitor que estén «Pendiente_Revision».
     */
    private static function movimientoRevisable(int $idCustodia, int $idUsuario, int $idMovimiento, ?string &$error): ?GastoCompartido
    {
        $error = null;
        if (!self::esProgenitor($idUsuario, $idCustodia)) {
            $error = 'Solo los progenitores del acuerdo pueden revisar movimientos.';

            return null;
        }
        $m = self::buscar($idCustodia, $idMovimiento);
        if ($m === null) {
            $error = 'El movimiento no existe en este acuerdo.';

            return null;
        }
        if ((int) $m->idUsuario === $idUsuario) {
            $error = 'No puedes revisar un movimiento que has registrado tú: lo valida el otro progenitor.';

            return null;
        }
        if ($m->estado !== GastoCompartido::EST_PENDIENTE) {
            $error = 'Ese movimiento ya no está pendiente de revisión.';

            return null;
        }

        return $m;
    }

    /**
     * Liquida los gastos individuales aprobados indicados (el reembolso ya está pagado).
     * Solo puede confirmarlo quien tiene que recibir dinero (o cualquier progenitor si no hay deudas).
     */
    public static function liquidar(int $idCustodia, int $idUsuario, array $ids): ?string
    {
        if (!self::esProgenitor($idUsuario, $idCustodia)) {
            return 'Solo los progenitores del acuerdo pueden liquidar gastos.';
        }
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn (int $i): bool => $i > 0)));
        if ($ids === []) {
            return 'No hay gastos aprobados que liquidar.';
        }

        $transaccion = Yii::$app->db->beginTransaction();
        try {
            $gastos = GastoCompartido::find()
                ->where([
                    'idMovimiento' => $ids,
                    'idCustodia' => $idCustodia,
                    'tipo' => GastoCompartido::TIPO_INDIVIDUAL,
                    'estado' => GastoCompartido::EST_APROBADO,
                ])->all();

            if (count($gastos) !== count($ids)) {
                $transaccion->rollBack();

                return 'Algún gasto ha cambiado de estado mientras tanto. Revisa el reembolso y vuelve a intentarlo.';
            }

            $pesos = [];
            foreach (self::progenitores($idCustodia) as $p) {
                $pesos[$p['id']] = $p['pct'];
            }
            $filas = array_map(static fn (GastoCompartido $g): array => ['idUsuario' => (int) $g->idUsuario, 'cantidad' => (float) $g->cantidad], $gastos);
            $reparto = self::calcularReparto($filas, $pesos);
            $hayDeudas = $reparto['transferencias'] !== [];
            if ($hayDeudas && ($reparto['neto'][$idUsuario] ?? 0) <= 0) {
                $transaccion->rollBack();

                return 'Solo quien debe recibir el reembolso puede confirmar la liquidación.';
            }

            $n = GastoCompartido::updateAll(
                ['estado' => GastoCompartido::EST_LIQUIDADO, 'fLiquidacion' => date('Y-m-d H:i:s')],
                ['idMovimiento' => $ids, 'idCustodia' => $idCustodia, 'estado' => GastoCompartido::EST_APROBADO],
            );
            if ($n !== count($ids)) {
                $transaccion->rollBack();

                return 'Algún gasto ha cambiado de estado mientras tanto. Revisa el reembolso y vuelve a intentarlo.';
            }
            $transaccion->commit();

            return null;
        } catch (\Throwable $e) {
            $transaccion->rollBack();
            Yii::error($e->getMessage(), __METHOD__);

            return 'No se pudo liquidar. Inténtalo de nuevo.';
        }
    }

    /** Elimina un movimiento propio mientras está pendiente o disputado. */
    public static function eliminar(int $idCustodia, int $idUsuario, int $idMovimiento): ?string
    {
        $m = self::buscar($idCustodia, $idMovimiento);
        if ($m === null) {
            return 'El movimiento no existe en este acuerdo.';
        }
        if ((int) $m->idUsuario !== $idUsuario || !self::esProgenitor($idUsuario, $idCustodia)) {
            return 'Solo quien registró el movimiento puede eliminarlo.';
        }
        if (!$m->esEditable()) {
            return 'Un movimiento aprobado o liquidado ya no se puede eliminar.';
        }
        $ruta = $m->ruta;
        if ($m->delete() === false) {
            return 'No se pudo eliminar el movimiento.';
        }
        self::borrarArchivo($ruta);

        return null;
    }

    // ---------------------------------------------------------------------
    // Recibos / facturas
    // ---------------------------------------------------------------------

    /**
     * Valida y guarda el archivo del recibo fuera de la carpeta pública.
     *
     * @return array{0: ?string, 1: ?string} [nombre guardado, mensaje de error]
     */
    public static function guardarRecibo(UploadedFile $archivo, int $idCustodia): array
    {
        if ($archivo->error !== UPLOAD_ERR_OK) {
            return [null, match ($archivo->error) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'El archivo es demasiado grande (máximo 5 MB).',
                default => 'No se pudo subir el archivo. Inténtalo de nuevo.',
            }];
        }
        if ($archivo->size > self::MAX_BYTES_RECIBO) {
            return [null, 'El archivo es demasiado grande (máximo 5 MB).'];
        }

        $ext = strtolower((string) $archivo->extension);
        if (!isset(self::RECIBOS_PERMITIDOS[$ext])) {
            return [null, 'Formato no permitido. Sube un PDF, JPG o PNG.'];
        }
        // Si la extensión fileinfo está activa (lo normal), se comprueba también el contenido real del archivo.
        if (function_exists('mime_content_type')) {
            $mime = (string) mime_content_type($archivo->tempName);
            if (!in_array($mime, self::RECIBOS_PERMITIDOS[$ext], true)) {
                return [null, 'El contenido del archivo no coincide con su formato (PDF, JPG o PNG).'];
            }
        }

        $dir = Yii::getAlias(self::DIR_RECIBOS);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            return [null, 'No se pudo preparar la carpeta de recibos en el servidor.'];
        }

        $nombre = uniqid('gasto_' . $idCustodia . '_', true) . '.' . $ext;
        if (!$archivo->saveAs($dir . DIRECTORY_SEPARATOR . $nombre, false)) {
            return [null, 'No se pudo guardar el archivo en el servidor.'];
        }

        return [$nombre, null];
    }

    public static function rutaRecibo(?string $nombre): ?string
    {
        if ($nombre === null || $nombre === '') {
            return null;
        }
        $ruta = Yii::getAlias(self::DIR_RECIBOS) . DIRECTORY_SEPARATOR . basename($nombre);

        return is_file($ruta) ? $ruta : null;
    }

    private static function borrarArchivo(?string $nombre): void
    {
        $ruta = self::rutaRecibo($nombre);
        if ($ruta !== null) {
            @unlink($ruta);
        }
    }
}
