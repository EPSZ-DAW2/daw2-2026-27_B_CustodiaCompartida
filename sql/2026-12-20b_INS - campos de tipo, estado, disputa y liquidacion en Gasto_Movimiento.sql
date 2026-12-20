SET NAMES utf8mb4;
USE `daw2_2627_B_custodiaCompartida`;

-- Vista «Gastos»: tipo de movimiento, estado de liquidación, motivo de disputa,
-- progenitor que revisa y fechas de revisión y liquidación.
-- Los movimientos que ya existieran quedan como «Gasto_Individual» pendientes de revisión.
ALTER TABLE `Gasto_Movimiento`
  ADD COLUMN `tipo` VARCHAR(25) NOT NULL DEFAULT 'Gasto_Individual' AFTER `categoria`,
  ADD COLUMN `estado` VARCHAR(25) NOT NULL DEFAULT 'Pendiente_Revision' AFTER `tipo`,
  ADD COLUMN `motivoDisputa` VARCHAR(255) NULL DEFAULT NULL AFTER `estado`,
  ADD COLUMN `idRevisor` INT(12) UNSIGNED NULL DEFAULT NULL AFTER `motivoDisputa`,
  ADD COLUMN `fRevision` DATETIME NULL DEFAULT NULL AFTER `idRevisor`,
  ADD COLUMN `fLiquidacion` DATETIME NULL DEFAULT NULL AFTER `fRevision`,
  ADD CONSTRAINT `ck_gasto_tipo`
    CHECK (`tipo` IN ('Gasto_Individual', 'Gasto_Cuenta_Conjunta', 'Ingreso_Aportacion')),
  ADD CONSTRAINT `ck_gasto_estado`
    CHECK (`estado` IN ('Pendiente_Revision', 'Aprobado', 'Disputado', 'Liquidado')),
  ADD CONSTRAINT `fk_revisor_Gasto`
    FOREIGN KEY (`idRevisor`) REFERENCES `Usuario`(`idUsuario`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  ADD INDEX `ix_gasto_custodia_estado` (`idCustodia`, `estado`);
