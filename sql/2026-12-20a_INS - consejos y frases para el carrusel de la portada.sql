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