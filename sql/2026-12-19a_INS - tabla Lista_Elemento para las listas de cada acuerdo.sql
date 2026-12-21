-- Tabla nueva Lista_Elemento: elementos de las listas "colegio" (material escolar)
-- y "entrega" (bolsa para la entrega). Cada acuerdo de custodia tiene sus listas.
-- No borra datos existentes (clase INS).

USE `daw2_2627_B_custodiaCompartida`;

CREATE TABLE IF NOT EXISTS `Lista_Elemento` (
  `idElemento` INT(12) UNSIGNED NOT NULL AUTO_INCREMENT,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `lista` VARCHAR(25) NOT NULL,
  `nombre` VARCHAR(100) NOT NULL,
  `completado` TINYINT(1) NOT NULL DEFAULT 0,
  `fCreacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idElemento`),
  INDEX `idx_custodia_lista_Lista_Elemento` (`idCustodia`, `lista`),
  CONSTRAINT `check_lista_Lista_Elemento` CHECK (`lista` IN ('colegio','entrega')),
  CONSTRAINT `fk_custodia_Lista_Elemento`
    FOREIGN KEY (`idCustodia`) REFERENCES `Acuerdo_Custodia`(`idCustodia`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;
