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