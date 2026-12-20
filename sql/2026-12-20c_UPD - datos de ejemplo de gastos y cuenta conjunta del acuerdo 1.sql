SET NAMES utf8mb4;
USE `daw2_2627_B_custodiaCompartida`;

-- Requiere haber aplicado antes «2026-12-20b_INS - campos de tipo, estado…».
-- Usuarios del acuerdo 1: Lucía (idUsuario 2) y Manuel (3), progenitores al 50 %.

-- El acuerdo 1 pasa a tener cuenta conjunta.
UPDATE `Acuerdo_Custodia` SET `cuenta` = 1, `iban` = 'ES9121000418450200051332' WHERE `idCustodia` = 1;

-- Si hubiera movimientos de la versión anterior, se adaptan a las categorías nuevas.
UPDATE `Gasto_Movimiento` SET `categoria` = 'otros' WHERE `categoria` IN ('otro', 'extraordinario');

INSERT INTO `Gasto_Movimiento`
  (`idUsuario`, `idCustodia`, `cantidad`, `concepto`, `fecha`, `categoria`, `tipo`, `estado`, `motivoDisputa`, `idRevisor`, `fRevision`, `fLiquidacion`) VALUES
  (2, 1, 120.00, 'Libros de texto',                  '2026-12-02', 'educacion',      'Gasto_Individual',      'Aprobado',           NULL, 3, '2026-12-03 10:00:00', NULL),
  (3, 1,  45.50, 'Revisión con el pediatra',         '2026-12-05', 'salud',          'Gasto_Individual',      'Aprobado',           NULL, 2, '2026-12-06 09:30:00', NULL),
  (2, 1,  60.00, 'Cuota de fútbol de diciembre',     '2026-12-10', 'extraescolares', 'Gasto_Individual',      'Pendiente_Revision', NULL, NULL, NULL, NULL),
  (3, 1,  80.00, 'Abrigo de invierno',               '2026-12-12', 'ropa',           'Gasto_Individual',      'Disputado',          'El importe no coincide con el recibo adjuntado', 2, '2026-12-13 18:00:00', NULL),
  (2, 1,  30.00, 'Entradas de cine',                 '2026-11-20', 'ocio',           'Gasto_Individual',      'Liquidado',          NULL, 3, '2026-11-21 12:00:00', '2026-12-01 12:00:00'),
  (2, 1, 100.00, 'Aportación mensual de diciembre',  '2026-12-01', NULL,             'Ingreso_Aportacion',    'Aprobado',           NULL, 3, '2026-12-01 20:00:00', NULL),
  (3, 1, 100.00, 'Aportación mensual de diciembre',  '2026-12-01', NULL,             'Ingreso_Aportacion',    'Aprobado',           NULL, 2, '2026-12-01 21:00:00', NULL),
  (2, 1,  35.20, 'Comedor escolar de diciembre',     '2026-12-04', 'alimentacion',   'Gasto_Cuenta_Conjunta', 'Aprobado',           NULL, 3, '2026-12-05 08:00:00', NULL),
  (3, 1,  25.00, 'Material escolar',                 '2026-12-15', 'educacion',      'Gasto_Cuenta_Conjunta', 'Pendiente_Revision', NULL, NULL, NULL, NULL);
