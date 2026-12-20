-- Esquema de la base de datos
-- Proyecto en Grupo - Custodia compartida.
-- Desarrollo de Aplicaciones Web II.
-- Escuela Politécnica Superior de Zamora.
-- Universidad de Salamanca.

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0; -- Desactiva la comprobación de claves únicas para permitir la creación de tablas con claves duplicadas temporalmente.
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0; -- Desactiva la comprobación de claves foráneas para permitir la creación de tablas con referencias a tablas que aún no existen.
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='TRADITIONAL,ALLOW_INVALID_DATES'; -- Establece el modo SQL a 'TRADITIONAL' y permite fechas inválidas para evitar errores al insertar datos con fechas no válidas.

-- -----------------------------------------------------
-- Schema daw2_2627_B_custodiaCompartida
-- -----------------------------------------------------
DROP SCHEMA IF EXISTS `daw2_2627_B_custodiaCompartida` ;

-- -----------------------------------------------------
-- Schema daw2_2627_B_custodiaCompartida
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `daw2_2627_B_custodiaCompartida` DEFAULT CHARACTER SET utf8 ;
USE `daw2_2627_B_custodiaCompartida` ;

-- -----------------------------------------------------
-- Table `Usuario`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Usuario` ; 

CREATE TABLE IF NOT EXISTS `Usuario` (
  `idUsuario` INT(12) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `nombre` VARCHAR(50) NOT NULL,
  `apellidos` VARCHAR(100) NOT NULL,
  `rol` VARCHAR(25) NOT NULL DEFAULT 'invitado',
  `activo` TINYINT(1) NOT NULL DEFAULT '1',
  `intentos` INT(9) NOT NULL DEFAULT '0',
  `tBloqueo` DATETIME NULL DEFAULT NULL,
  `tRegistro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, 
  PRIMARY KEY (`idUsuario`),
  UNIQUE INDEX `uq_email_Usuario` (`email`),
  CONSTRAINT `check_rol_valido` CHECK (`rol` IN ('progenitor','responsable','invitado','admin')))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Acuerdo_Custodia`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Acuerdo_Custodia` ;

CREATE TABLE IF NOT EXISTS `Acuerdo_Custodia` (
  `idCustodia` INT(12) UNSIGNED NOT NULL AUTO_INCREMENT,
  `codInvitacion` VARCHAR(20) NULL DEFAULT NULL,
  `estado` VARCHAR(25) NULL DEFAULT 'pendiente',
  `cuenta` TINYINT(1) NOT NULL DEFAULT '0',
  `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `iban` VARCHAR(34) NULL DEFAULT NULL,
  PRIMARY KEY (`idCustodia`),
  UNIQUE INDEX `uq_codInvitacion`(`codInvitacion`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Usuario_Custodia` --> N:M usuario-custodia
-- ----------------------------------------------------
DROP TABLE IF EXISTS `Usuario_Custodia`;
CREATE TABLE IF NOT EXISTS `Usuario_Custodia`(
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `idUsuario` INT(12) UNSIGNED NOT NULL,
  `rol` VARCHAR(25) DEFAULT 'invitado',
  `permisos` VARCHAR(100) NULL DEFAULT NULL,
  `porcentajeGastos` DECIMAL(5,2) NULL DEFAULT NULL,
  PRIMARY KEY(`idCustodia`,`idUsuario`),
  CONSTRAINT `check_rol_Usuario_Custodia`
    CHECK (`rol` IN ('progenitor','responsable','invitado','admin')),
  CONSTRAINT `fk_usuario_Usuario_Custodia`
    FOREIGN KEY (`idUsuario`) REFERENCES `Usuario`(`idUsuario`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_acuerdo_Usuario_Custodia`
    FOREIGN KEY (`idCustodia`) REFERENCES `Acuerdo_Custodia`(`idCustodia`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;
-- -----------------------------------------------------
-- Table `Menor`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Menor` ;

CREATE TABLE IF NOT EXISTS `Menor` (
  `idMenor` INT(12) UNSIGNED NOT NULL AUTO_INCREMENT,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `nombre` VARCHAR(50) NOT NULL,
  `apellidos` VARCHAR(100) NOT NULL,
  `fNacimiento` DATE NULL DEFAULT NULL,
  `gSanguineo` VARCHAR(5) NULL DEFAULT NULL,
  `espMedicas` TEXT NULL DEFAULT NULL,
  `dEscolares` TEXT NULL DEFAULT NULL,
  `activo` TINYINT(1) NOT NULL DEFAULT '1',
  `cntEmergencia` TEXT NULL DEFAULT NULL,
  PRIMARY KEY (`idMenor`),
  UNIQUE INDEX `uq_custodia_Menor` (`idCustodia`,`idMenor`),
  CONSTRAINT `fk_acuerdo_Menor`
    FOREIGN KEY (`idCustodia`) REFERENCES `Acuerdo_Custodia`(`idCustodia`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Evento_Calendario`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Evento_Calendario` ;

CREATE TABLE IF NOT EXISTS `Evento_Calendario` (
  `idEvento` INT(12) UNSIGNED NOT NULL AUTO_INCREMENT,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `idMenor` INT(12) UNSIGNED NOT NULL,
  `idUsuario` INT(12) UNSIGNED NOT NULL,
  `tipo` VARCHAR(25) NOT NULL,
  `aprobacion` VARCHAR(25) NULL DEFAULT NULL,
  `fAprobacion` DATETIME NULL DEFAULT NULL,
  `fCreacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fInicio` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`idEvento`),
  CONSTRAINT `check_tipo_Evento` CHECK (`tipo` IN ('vacaciones','turno','intercambio','cita','actividad')),
  CONSTRAINT `check_aprobacion_Evento` CHECK (`aprobacion` IN ('aprobado','denegado','espera')),
  CONSTRAINT `fk_menor_Evento`
    FOREIGN KEY (`idCustodia`,`idMenor`) REFERENCES `Menor`(`idCustodia`,`idMenor`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_usuario_Evento`
    FOREIGN KEY (`idUsuario`) REFERENCES `Usuario`(`idUsuario`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Vacaciones`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Vacaciones` ;

CREATE TABLE IF NOT EXISTS `Vacaciones` (
  `idEvento` INT(12) UNSIGNED NOT NULL,
  `fFin` DATETIME NULL DEFAULT NULL,
  `lugar` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`idEvento`),
  CONSTRAINT `fk_eventos_Vacaciones`
    FOREIGN KEY (`idEvento`) REFERENCES `Evento_Calendario`(`idEvento`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Turnos`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Turnos` ;

CREATE TABLE IF NOT EXISTS `Turnos` (
  `idEvento` INT(12) UNSIGNED NOT NULL,
  `fFin` DATETIME NULL DEFAULT NULL,
  `encargado` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`idEvento`),
  CONSTRAINT `fk_eventos_Turnos`
    FOREIGN KEY (`idEvento`) REFERENCES `Evento_Calendario`(`idEvento`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Intercambio`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Intercambio` ;

CREATE TABLE IF NOT EXISTS `Intercambio` (
  `idEvento` INT(12) UNSIGNED NOT NULL,
  `receptor` VARCHAR(100) NULL DEFAULT NULL,
  `lista` TEXT NULL DEFAULT NULL,
  PRIMARY KEY (`idEvento`),
  CONSTRAINT `fk_eventos_Intercambio`
    FOREIGN KEY (`idEvento`) REFERENCES `Evento_Calendario`(`idEvento`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Citas`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Citas` ;

CREATE TABLE IF NOT EXISTS `Citas` (
  `idEvento` INT(12) UNSIGNED NOT NULL,
  `descripcion` TEXT NULL DEFAULT NULL,
  `lugar` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`idEvento`),
  CONSTRAINT `fk_eventos_Citas`
    FOREIGN KEY (`idEvento`) REFERENCES `Evento_Calendario`(`idEvento`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Actividades`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Actividades` ;

CREATE TABLE IF NOT EXISTS `Actividades` (
  `idEvento` INT(12) UNSIGNED NOT NULL,
  `tipo` VARCHAR(25) NULL DEFAULT NULL,
  `fFin` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`idEvento`),
  CONSTRAINT `fk_eventos_Actividades`
    FOREIGN KEY (`idEvento`) REFERENCES `Evento_Calendario`(`idEvento`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Documento`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Documento` ;

CREATE TABLE IF NOT EXISTS `Documento` (
  `idUsuario` INT(12) UNSIGNED NOT NULL,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `idDocumento` INT(12) UNSIGNED NOT NULL AUTO_INCREMENT,
  `categoria` VARCHAR(25) NULL DEFAULT NULL,
  `ruta` VARCHAR(255) NOT NULL,
  `tipo` VARCHAR(255) NULL DEFAULT NULL,
  `nombre` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`idDocumento`),
  CONSTRAINT `fk_custodia_Documento`
    FOREIGN KEY(`idCustodia`) REFERENCES `Acuerdo_Custodia`(`idCustodia`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_usuario_Documento`
    FOREIGN KEY(`idUsuario`) REFERENCES `Usuario`(`idUsuario`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Gasto_Movimiento`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Gasto_Movimiento` ;

CREATE TABLE IF NOT EXISTS `Gasto_Movimiento` (
  `idUsuario` INT(12) UNSIGNED NOT NULL,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `idMovimiento` INT(12) UNSIGNED NOT NULL AUTO_INCREMENT,
  `justificante` TEXT NULL DEFAULT NULL,
  `cantidad` DECIMAL(10,2) NOT NULL,
  `ruta` VARCHAR(255) NULL DEFAULT NULL,
  `concepto` VARCHAR(150) NOT NULL,
  `fecha` DATE DEFAULT (CURRENT_DATE),
  `categoria` VARCHAR(25) NULL DEFAULT NULL,
  PRIMARY KEY (`idMovimiento`),
  CONSTRAINT `fk_custodia_Gasto`
    FOREIGN KEY(`idCustodia`) REFERENCES `Acuerdo_Custodia`(`idCustodia`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_usuario_Gasto`
    FOREIGN KEY(`idUsuario`) REFERENCES `Usuario`(`idUsuario`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


-- -----------------------------------------------------
-- Table `Hilo_Comunicación`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Hilo_Comunicacion` ;

CREATE TABLE IF NOT EXISTS `Hilo_Comunicacion` (
  `idHilo` INT(12) UNSIGNED NOT NULL AUTO_INCREMENT,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `idUsuario` INT(12) UNSIGNED NOT NULL,
  `idMenor` INT(12) UNSIGNED NOT NULL,
  `tipo` VARCHAR(25) NULL DEFAULT NULL,
  `menor` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 está el menor en el hilo 0 no',
  `estado` VARCHAR(25) NULL DEFAULT 'activo',
  PRIMARY KEY (`idHilo`),
  CONSTRAINT `check_estao_Hilo` CHECK(`estado` IN ('activo', 'inactivo')),
  CONSTRAINT `fk_custodia_Hilo`
    FOREIGN KEY(`idCustodia`) REFERENCES `Acuerdo_Custodia`(`idCustodia`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_usuario_Hilo`
    FOREIGN KEY(`idUsuario`) REFERENCES `Usuario`(`idUsuario`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_menor_Hilo`
    FOREIGN KEY (`idMenor`) REFERENCES `Menor`(`idMenor`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Mensaje`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Mensaje` ;

CREATE TABLE IF NOT EXISTS `Mensaje` (
  `idHilo` INT(12) UNSIGNED NOT NULL,
  `estado` VARCHAR(25) NULL DEFAULT 'enviado',
  `fVisto` DATETIME NULL DEFAULT NULL,
  `emisor` INT(12) UNSIGNED NOT NULL,
  `contenido` TEXT NULL DEFAULT NULL,
  `indice` INT(12) UNSIGNED NOT NULL,
  `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idHilo`, `indice`),
  CONSTRAINT `check_estado_Mensaje` CHECK (`estado` IN ('enviado', 'recibido', 'visto')),
  CONSTRAINT `fk_hilo_Mensaje`
    FOREIGN KEY(`idHilo`) REFERENCES `Hilo_Comunicacion`(`idHilo`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_emisor_Mensaje`
    FOREIGN KEY(`emisor`) REFERENCES `Usuario`(`idUsuario`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

DROP TRIGGER IF EXISTS `before_insert_mensaje_indice`;

DELIMITER $$

CREATE TRIGGER `before_insert_mensaje_indice`
BEFORE INSERT ON `Mensaje`
FOR EACH ROW
BEGIN
    DECLARE ultimo_indice INT UNSIGNED;

    SELECT IFNULL(MAX(`indice`), 0)
    INTO ultimo_indice
    FROM `Mensaje`
    WHERE `idHilo` = NEW.`idHilo`;

    SET NEW.`indice` = ultimo_indice + 1;
END$$

DELIMITER ;

-- -----------------------------------------------------
-- Table `Historial`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Historial` ;

CREATE TABLE IF NOT EXISTS `Historial` (
  `idHistorial` INT(12) UNSIGNED NOT NULL AUTO_INCREMENT,
  `estado` VARCHAR(25) NULL DEFAULT 'activo',
  `ultimaActualizacion` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`idHistorial`),
  CONSTRAINT `check_estado_Historial` CHECK(`estado` IN ('activo','inactivo')))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Cambio`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Cambio` ;

CREATE TABLE IF NOT EXISTS `Cambio` (
  `idUsuario` INT(12) UNSIGNED NOT NULL,
  `idCambio` INT(12) UNSIGNED NOT NULL AUTO_INCREMENT,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `idHistorial` INT(12) UNSIGNED NOT NULL,
  `tiempo` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `tipo` VARCHAR(25) NULL DEFAULT NULL,
  `contenido` TEXT NULL DEFAULT NULL,
  PRIMARY KEY (`idCambio`),
  CONSTRAINT `fk_usuario_cambio`
    FOREIGN KEY (`idUsuario`) REFERENCES `Usuario`(`idUsuario`),
  CONSTRAINT `fk_historial_cambio`
    FOREIGN KEY (`idHistorial`) REFERENCES `Historial`(`idHistorial`),
  CONSTRAINT `fk_custodia_Cambio`
    FOREIGN KEY (`idCustodia`) REFERENCES `Acuerdo_Custodia`(`idCustodia`)
    ON DELETE CASCADE ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Consejo`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Consejo` ;

CREATE TABLE IF NOT EXISTS `Consejo` (
  `idConsejo` INT(12) UNSIGNED NOT NULL AUTO_INCREMENT,
  `texto` TEXT NULL DEFAULT NULL,
  `imagen` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`idConsejo`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


SET SQL_MODE=@OLD_SQL_MODE; -- Restaura el modo SQL original después de la creación de las tablas.
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS; -- Restaura la comprobación de claves foráneas original después de la creación de las tablas.
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS; -- Restaura la comprobación de claves únicas original después de la creación de las tablas.
