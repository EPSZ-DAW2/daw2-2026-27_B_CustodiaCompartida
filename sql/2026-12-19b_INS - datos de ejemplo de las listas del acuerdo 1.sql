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
