
-- ===== 2026-12-05a_BD - esquema inicial completo de custodia compartida.sql =====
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


-- ===== 2026-12-7b_BD-datos.sql =====
SET NAMES utf8mb4;
USE `daw2_2627_B_custodiaCompartida`;

INSERT INTO `Usuario` (nombre, apellidos, password, rol, email) VALUES
    ('Juan', 'Pérez Losada', '$2y$13$qiIOiEJSuXtaVHt5juvd3.qupK24Bh5fmhafdSuRirpDvkAaNREKi', 'admin', 'juanpl@gmail.com'),                  -- admin123
    ('Lucía', 'Ramos Carrión', '$2y$13$U2/FpFqXpWcn.LWBI2qMqOANLAReEu7BSya6D0DaJxwDz15xTdfYS', 'progenitor', 'luciarc@gmail.com'),          -- lucia123
    ('Manuel', 'Nieto Prieto', '$2y$13$tN333/gGPZ.dQrZzmhbQcOSW19WhyYuXayJnegv3Shl8wjVLE/42y', 'progenitor', 'manuelnp@gmail.com'),         -- manuel123
    ('Susana', 'Carrión González', '$2y$13$tisbuqGeKZ74bw2v8HgZb.wvbImVvRWxhj3VGJ3.mfWJbZVsGLcIW', 'progenitor', 'susanacg@gmail.com'),    -- susana123
    ('Pedro', 'Fernandez Chimeno', '$2y$13$bnzubNBp.AfTNiPlsqYb8uxQd46f2YY7MJgpmJf1PKUXocN5rWnWm', 'invitado', 'pedrofc@gmail.com');        -- pedro123

INSERT INTO `Acuerdo_Custodia` (codInvitacion, estado) VALUES
    ('CUST-0001', 'activo');

INSERT INTO `Usuario_Custodia` (idCustodia, idUsuario, rol, porcentajeGastos) VALUES
    (1, 2, 'progenitor', 50.00),
    (1, 3, 'progenitor', 50.00),
    (1, 4, 'responsable', NULL);

INSERT INTO `Menor` (idCustodia, nombre, apellidos, fNacimiento, gSanguineo) VALUES
    (1, 'Pepio', 'Nieto Ramos', '2019-06-20', 'A+');

INSERT INTO `Evento_Calendario` (idEvento, idCustodia, idMenor, idUsuario, tipo, aprobacion, fInicio) VALUES
    (1, 1, 1, 2, 'vacaciones', 'aprobado', '2026-12-23 10:00:00'),
    (2, 1, 1, 3, 'turno', 'aprobado', '2026-12-14 17:00:00'),
    (3, 1, 1, 3, 'intercambio', 'espera', '2026-12-19 10:00:00'),
    (4, 1, 1, 2, 'cita', 'aprobado', '2026-12-16 09:30:00'),
    (5, 1, 1, 2, 'actividad', 'aprobado', '2026-12-17 18:00:00');

INSERT INTO `Vacaciones` (idEvento, fFin, lugar) VALUES (1, '2026-12-30 20:00:00', 'Zamora');
INSERT INTO `Turnos` (idEvento, fFin, encargado) VALUES (2, '2026-12-18 17:00:00', 'Manuel Nieto Prieto');
INSERT INTO `Intercambio` (idEvento, receptor, lista) VALUES (3, 'Lucía Ramos Carrión', 'Mochila, ropa de abrigo');
INSERT INTO `Citas` (idEvento, descripcion, lugar) VALUES (4, 'Revisión con el pediatra', 'Centro de salud');
INSERT INTO `Actividades` (idEvento, tipo, fFin) VALUES (5, 'deporte', '2026-12-17 19:00:00');


-- ===== 2026-12-19a_INS - tabla Lista_Elemento para las listas de cada acuerdo.sql =====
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


-- ===== 2026-12-19b_INS - datos de ejemplo de las listas del acuerdo 1.sql =====
-- Datos de ejemplo para las listas del acuerdo 1 (requiere la tabla Lista_Elemento
-- del archivo 2026-12-19a y el acuerdo de 2026-12-7b_BD-datos.sql).

SET NAMES utf8mb4;
USE `daw2_2627_B_custodiaCompartida`;

INSERT INTO `Lista_Elemento` (idCustodia, lista, nombre, completado) VALUES
    (1, 'colegio', 'Estuche completo', 1),
    (1, 'colegio', 'Cuaderno de matemáticas', 0),
    (1, 'colegio', 'Ropa de deporte', 0),
    (1, 'entrega', 'Mochila del colegio', 1),
    (1, 'entrega', 'Pijama y muda de ropa', 0),
    (1, 'entrega', 'Ropa de abrigo', 0);


-- ===== 2026-12-20a_INS - consejos y frases para el carrusel de la portada.sql =====
-- Limpia los datos de la tabla Consejo y añade datos nuevos

SET NAMES utf8mb4;
USE `daw2_2627_B_custodiaCompartida`;

DELETE FROM `Consejo` WHERE 1;

INSERT INTO `Consejo` (texto) VALUES
('Nunca te cases sin firmar separación de bienes.'),
('Más vale leche en el * que pañales para el enano.'),
('Si tu marido/mujer no te cocina, no le pagues los caprichos.'),
('Si tu marido/mujer no te paga los caprichos, no le cocines.'),
('Si tu pareja te quiere cobrar alquiler por vivir juntos, ahí no es.'),
('Desconecta el WiFi si tu pareja te desatiende por jugar videojuegos.'),
('Nunca dejes que su madre cuide de tu hijo, está loca.'),
('Nunca dejes que su padre cuide de tu hijo, está loco.'),
('Si tu pareja te llama por tu nombre completo, ¡CORRE!'),
('Recuerda guardar partida antes de enfrentarte a la paternidad.'),
('Si tienes más de un hijo, un viaje a por tabaco no es mala opción.'),
('Si te dicen que no les pasa nada, les pasa todo.'),
('Si te dicen que hagas lo que tú quieras, haz lo que quiera tu pareja.'),
('Lo segundo peor que puedes hacer es tener hijos, lo primero es casarte.'),
('Si le llama Juan mecánico no es para arreglar el coche.'),
('Si le llama Natalia uñas no es para hacerse las uñas.'),
('Dionisio apruébanos porfa hemos atendido mucho en clase.');

-- ===== 2026-12-20b_INS - campos de tipo, estado, disputa y liquidacion en Gasto_Movimiento.sql =====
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


-- ===== 2026-12-20c_UPD - datos de ejemplo de gastos y cuenta conjunta del acuerdo 1.sql =====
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


-- ===== 2026-12-21a_INS - menor en Hilo_Comunicacion e indice automatico en Mensaje.sql =====
SET NAMES utf8mb4;
USE `daw2_2627_B_custodiaCompartida`;

-- Mensajería: cada hilo pertenece a un menor del acuerdo.
-- Requiere que no haya hilos creados antes (la mensajería era estática).
ALTER TABLE `Hilo_Comunicacion`
  ADD COLUMN `idMenor` INT(12) UNSIGNED NOT NULL AFTER `idUsuario`,
  ADD CONSTRAINT `fk_menor_Hilo`
    FOREIGN KEY (`idMenor`) REFERENCES `Menor`(`idMenor`)
    ON DELETE CASCADE ON UPDATE CASCADE;

-- El número de mensaje dentro del hilo lo calcula el trigger.
-- Necesita un valor por defecto: MariaDB comprueba los NOT NULL antes de ejecutar el trigger.
ALTER TABLE `Mensaje`
  MODIFY `indice` INT(12) UNSIGNED NOT NULL DEFAULT 0;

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
