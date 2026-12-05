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
  `rol` VARCHAR(25) NOT NULL,
  `activo` TINYINT(1) NOT NULL DEFAULT '1',
  `intentos` INT(9) NOT NULL DEFAULT '0',
  `tBloqueo` DATETIME NULL DEFAULT NULL,
  `tRegistro` DATETIME NULL DEFAULT NULL, 
  PRIMARY KEY (`idUsuario`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Acuerdo_Custodia`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Acuerdo_Custodia` ;

CREATE TABLE IF NOT EXISTS `Acuerdo_Custodia` (
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `idusuario` INT(12) UNSIGNED NOT NULL,
  `idMenor` INT(12) UNSIGNED NOT NULL,
  `rol` VARCHAR(25) NULL DEFAULT NULL,
  `permisos` VARCHAR(100) NULL DEFAULT NULL,
  `codInvitacion` VARCHAR(20) NULL DEFAULT NULL,
  `porcentajeGastos` DECIMAL(5,2) NULL DEFAULT NULL,
  `estado` VARCHAR(25) NULL DEFAULT NULL,
  `cuenta` TINYINT(1) NOT NULL DEFAULT '0',
  `fecha` DATETIME NULL DEFAULT NULL,
  `isbn` VARCHAR(34) NULL DEFAULT NULL,
  PRIMARY KEY (`idCustodia`, `idusuario`, `idMenor`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


-- -----------------------------------------------------
-- Table `Menor`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Menor` ;

CREATE TABLE IF NOT EXISTS `Menor` (
  `idMenor` INT(12) UNSIGNED NOT NULL,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `nombre` VARCHAR(50) NOT NULL,
  `apellidos` VARCHAR(100) NOT NULL,
  `fNacimiento` DATE NULL DEFAULT NULL,
  `gSanguineo` VARCHAR(5) NULL DEFAULT NULL,
  `espMedicas` TEXT NULL DEFAULT NULL,
  `dEscolares` TEXT NULL DEFAULT NULL,
  `activo` TINYINT(1) NOT NULL DEFAULT '1',
  `cntEmergencia` TEXT NULL DEFAULT NULL,
  PRIMARY KEY (`idMenor`, `idCustodia`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Evento_Calendario`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Evento_Calendario` ;

CREATE TABLE IF NOT EXISTS `Evento_Calendario` (
  `idEvento` INT(12) UNSIGNED NOT NULL,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `idMenor` INT(12) UNSIGNED NOT NULL,
  `idUsuario` INT(12) UNSIGNED NOT NULL,
  `tipo` VARCHAR(25) NULL DEFAULT NULL,
  `aprobacion` VARCHAR(25) NULL DEFAULT NULL,
  `fAprobacion` DATETIME NULL DEFAULT NULL,
  `fCreacion` DATETIME NULL DEFAULT NULL,
  `fInicio` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`idEvento`, `idCustodia`, `idMenor`, `idUsuario`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Vacaciones`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Vacaciones` ;

CREATE TABLE IF NOT EXISTS `Vacaciones` (
  `fFin` DATETIME NULL DEFAULT NULL,
  `lugar` VARCHAR(255) NULL DEFAULT NULL)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Turnos`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Turnos` ;

CREATE TABLE IF NOT EXISTS `Turnos` (
  `fFin` DATETIME NULL DEFAULT NULL,
  `encargado` VARCHAR(255) NULL DEFAULT NULL)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Intercambio`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Intercambio` ;

CREATE TABLE IF NOT EXISTS `Intercambio` (
  `receptor` VARCHAR(100) NULL DEFAULT NULL,
  `lista` TEXT NULL DEFAULT NULL)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Citas`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Citas` ;

CREATE TABLE IF NOT EXISTS `Citas` (
  `descripcion` TEXT NULL DEFAULT NULL,
  `lugar` VARCHAR(255) NULL DEFAULT NULL)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Actividades`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Actividades` ;

CREATE TABLE IF NOT EXISTS `Actividades` (
  `tipo` VARCHAR(25) NULL DEFAULT NULL,
  `fFin` DATETIME NULL DEFAULT NULL)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Documento`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Documento` ;

CREATE TABLE IF NOT EXISTS `Documento` (
  `idUsuario` INT(12) UNSIGNED NOT NULL,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `idDocumento` INT(12) UNSIGNED NOT NULL,
  `categoria` VARCHAR(25) NULL DEFAULT NULL,
  `ruta` VARCHAR(255) NOT NULL,
  `tipo` VARCHAR(255) NULL DEFAULT NULL,
  `nombre` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`idUsuario`, `idCustodia`, `idDocumento`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Gasto_Movimiento`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Gasto_Movimiento` ;

CREATE TABLE IF NOT EXISTS `Gasto_Movimiento` (
  `idUsuario` INT(12) UNSIGNED NOT NULL,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `idMovimiento` INT(12) UNSIGNED NOT NULL,
  `justificante` TEXT NULL DEFAULT NULL,
  `cantidad` DECIMAL(10,2) NOT NULL,
  `ruta` VARCHAR(255) NULL DEFAULT NULL,
  `concepto` VARCHAR(150) NOT NULL,
  `fecha` DATE NOT NULL,
  `categoria` VARCHAR(25) NULL DEFAULT NULL,
  PRIMARY KEY (`idUsuario`, `idMovimiento`, `idCustodia`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


-- -----------------------------------------------------
-- Table `Hilo_Comunicación`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Hilo_Comunicacion` ;

CREATE TABLE IF NOT EXISTS `Hilo_Comunicacion` (
  `idHilo` INT(12) UNSIGNED NOT NULL,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `tipo` VARCHAR(25) NULL DEFAULT NULL,
  `menor` INT(12) UNSIGNED NULL,
  `creador` INT(12) UNSIGNED NULL DEFAULT NULL,
  `estado` VARCHAR(25) NULL DEFAULT NULL,
  PRIMARY KEY (`idHilo`, `idCustodia`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Mensaje`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Mensaje` ;

CREATE TABLE IF NOT EXISTS `Mensaje` (
  `idHilo` INT(12) UNSIGNED NOT NULL,
  `estado` VARCHAR(25) NULL DEFAULT NULL,
  `fVisto` DATETIME NULL DEFAULT NULL,
  `emisor` INT(12) UNSIGNED NULL DEFAULT NULL,
  `contenido` TEXT NULL DEFAULT NULL,
  `indice` INT(12) UNSIGNED NOT NULL,
  `fecha` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`idHilo`, `indice`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Cambio`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Cambio` ;

CREATE TABLE IF NOT EXISTS `Cambio` (
  `idUsuario` INT(12) UNSIGNED NOT NULL,
  `idCambio` INT(12) UNSIGNED NOT NULL,
  `idCustodia` INT(12) UNSIGNED NOT NULL,
  `tiempo` DATETIME NULL DEFAULT NULL,
  `tipo` VARCHAR(25) NULL DEFAULT NULL,
  `contenido` TEXT NULL DEFAULT NULL,
  PRIMARY KEY (`idUsuario`, `idCambio`, `idCustodia`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Historial`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Historial` ;

CREATE TABLE IF NOT EXISTS `Historial` (
  `idHistorial` INT(12) UNSIGNED NOT NULL,
  `idCambio` INT(12) UNSIGNED NOT NULL,
  `estado` VARCHAR(25) NULL DEFAULT NULL,
  `ultimaActualizacion` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`idHistorial`, `idCambio`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

-- -----------------------------------------------------
-- Table `Consejo`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `Consejo` ;

CREATE TABLE IF NOT EXISTS `Consejo` (
  `idConsejo` INT(12) UNSIGNED NOT NULL,
  `texto` TEXT NULL DEFAULT NULL,
  `imagen` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`idConsejo`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


SET SQL_MODE=@OLD_SQL_MODE; -- Restaura el modo SQL original después de la creación de las tablas.
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS; -- Restaura la comprobación de claves foráneas original después de la creación de las tablas.
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS; -- Restaura la comprobación de claves únicas original después de la creación de las tablas.
