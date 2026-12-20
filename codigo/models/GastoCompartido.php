<?php

declare(strict_types=1);

namespace app\models;

/**
 * Movimiento económico de un acuerdo (tabla Gasto_Movimiento) con el flujo de
 * validación, disputa y liquidación de la vista «Gastos».
 *
 * Amplía el modelo GastoMovimiento sin modificarlo: usa la misma tabla y añade
 * los campos nuevos (tipo, estado, motivoDisputa, idRevisor, fRevision y
 * fLiquidacion) creados por el script SQL «2026-12-20b_INS…».
 *
 * @property string $tipo
 * @property string $estado
 * @property string|null $motivoDisputa
 * @property int|null $idRevisor
 * @property string|null $fRevision
 * @property string|null $fLiquidacion
 */
class GastoCompartido extends GastoMovimiento
{
    // Tipos de movimiento (lista fija).
    public const TIPO_INDIVIDUAL = 'Gasto_Individual';
    public const TIPO_CONJUNTA = 'Gasto_Cuenta_Conjunta';
    public const TIPO_APORTACION = 'Ingreso_Aportacion';

    public const TIPOS = [
        self::TIPO_INDIVIDUAL => 'Gasto individual',
        self::TIPO_CONJUNTA => 'Gasto de la cuenta conjunta',
        self::TIPO_APORTACION => 'Ingreso / aportación',
    ];

    // Estados de liquidación (lista fija).
    public const EST_PENDIENTE = 'Pendiente_Revision';
    public const EST_APROBADO = 'Aprobado';
    public const EST_DISPUTADO = 'Disputado';
    public const EST_LIQUIDADO = 'Liquidado';

    public const ESTADOS = [
        self::EST_PENDIENTE => 'Pendiente de revisión',
        self::EST_APROBADO => 'Aprobado',
        self::EST_DISPUTADO => 'Disputado',
        self::EST_LIQUIDADO => 'Liquidado',
    ];

    // Categorías de gasto (lista fija). Las aportaciones no llevan categoría.
    public const CATEGORIAS = [
        'salud' => 'Salud',
        'educacion' => 'Educación',
        'ropa' => 'Ropa',
        'alimentacion' => 'Alimentación',
        'extraescolares' => 'Extraescolares',
        'ocio' => 'Ocio',
        'otros' => 'Otros',
    ];

    public const SCENARIO_GUARDAR = 'guardar';
    public const SCENARIO_DISPUTAR = 'disputar';

    /** Estados en los que el autor todavía puede editar o eliminar el movimiento. */
    public const EDITABLES = [self::EST_PENDIENTE, self::EST_DISPUTADO];

    public function scenarios(): array
    {
        return [
            // «!» = se valida pero no se puede asignar desde el formulario (load()).
            self::SCENARIO_GUARDAR => ['tipo', 'categoria', 'cantidad', 'concepto', 'fecha', '!idUsuario', '!idCustodia', '!estado', '!ruta'],
            self::SCENARIO_DISPUTAR => ['!motivoDisputa', '!estado'],
            self::SCENARIO_DEFAULT => ['!idUsuario', '!idCustodia', '!estado', '!tipo', '!categoria', '!cantidad', '!concepto', '!fecha', '!ruta'],
        ];
    }

    public function rules(): array
    {
        return [
            [['tipo', 'concepto', 'cantidad', 'fecha'], 'required', 'on' => self::SCENARIO_GUARDAR],
            [['idUsuario', 'idCustodia', 'estado'], 'required', 'on' => self::SCENARIO_GUARDAR],
            [['categoria'], 'required', 'on' => self::SCENARIO_GUARDAR,
                'when' => fn (self $m): bool => $m->tipo !== self::TIPO_APORTACION,
                'message' => 'Elige una categoría.'],
            [['categoria'], 'filter', 'filter' => fn ($v) => null, 'on' => self::SCENARIO_GUARDAR,
                'when' => fn (self $m): bool => $m->tipo === self::TIPO_APORTACION, 'skipOnEmpty' => false],

            [['concepto'], 'trim'],
            [['concepto'], 'string', 'max' => 150, 'tooLong' => 'El concepto admite como máximo 150 caracteres.'],

            // Admite «12,50» o «12.50»; solo dígitos y hasta dos decimales.
            [['cantidad'], 'filter', 'filter' => static function ($v) {
                return is_string($v) ? str_replace([' ', '€', ','], ['', '', '.'], trim($v)) : $v;
            }],
            [['cantidad'], 'match', 'pattern' => '/^\d{1,8}(\.\d{1,2})?$/',
                'message' => 'Introduce un importe válido, con un máximo de dos decimales.'],
            [['cantidad'], 'compare', 'compareValue' => 0, 'operator' => '>', 'type' => 'number',
                'message' => 'El importe debe ser mayor que 0.'],

            [['fecha'], 'date', 'format' => 'php:Y-m-d', 'max' => date('Y-m-d'), 'tooBig' => 'La fecha no puede ser futura.'],

            [['tipo'], 'in', 'range' => array_keys(self::TIPOS), 'message' => 'Elige un tipo de movimiento válido.'],
            [['categoria'], 'in', 'range' => array_keys(self::CATEGORIAS), 'message' => 'Elige una categoría válida.'],
            [['estado'], 'in', 'range' => array_keys(self::ESTADOS)],
            [['ruta'], 'string', 'max' => 255],

            [['motivoDisputa'], 'required', 'on' => self::SCENARIO_DISPUTAR, 'message' => 'Indica el motivo de la disputa.'],
            [['motivoDisputa'], 'trim'],
            [['motivoDisputa'], 'string', 'min' => 5, 'max' => 255,
                'tooShort' => 'Explica el motivo con al menos 5 caracteres.',
                'tooLong' => 'El motivo admite como máximo 255 caracteres.'],

            [['idCustodia'], 'exist', 'skipOnError' => true, 'targetClass' => AcuerdoCustodia::class, 'targetAttribute' => ['idCustodia' => 'idCustodia']],
            [['idUsuario'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::class, 'targetAttribute' => ['idUsuario' => 'idUsuario']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'idUsuario' => 'Pagado por',
            'idCustodia' => 'Acuerdo de custodia',
            'cantidad' => 'Importe (€)',
            'concepto' => 'Concepto',
            'fecha' => 'Fecha',
            'categoria' => 'Categoría',
            'tipo' => 'Tipo de movimiento',
            'estado' => 'Estado',
            'motivoDisputa' => 'Motivo de la disputa',
            'idRevisor' => 'Revisado por',
            'fRevision' => 'Fecha de revisión',
            'fLiquidacion' => 'Fecha de liquidación',
            'ruta' => 'Recibo / factura',
        ];
    }

    /** Progenitor que ha aprobado o disputado el movimiento. */
    public function getRevisor()
    {
        return $this->hasOne(Usuario::class, ['idUsuario' => 'idRevisor']);
    }

    public function esEditable(): bool
    {
        return in_array($this->estado, self::EDITABLES, true);
    }

    public function etiquetaTipo(): string
    {
        return self::TIPOS[$this->tipo] ?? (string) $this->tipo;
    }

    public function etiquetaEstado(): string
    {
        return self::ESTADOS[$this->estado] ?? (string) $this->estado;
    }

    public function etiquetaCategoria(): string
    {
        return $this->categoria === null || $this->categoria === ''
            ? '—'
            : (self::CATEGORIAS[$this->categoria] ?? ucfirst((string) $this->categoria));
    }
}
