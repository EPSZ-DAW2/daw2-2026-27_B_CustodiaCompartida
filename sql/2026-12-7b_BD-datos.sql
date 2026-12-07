SET NAMES utf8mb4;
USE `daw2_2627_B_custodiaCompartida`;

INSERT INTO `Usuario` ( nombre, apellidos, password, rol, email) VALUES
    ('Juan', 'Pérez Losada', 'admin123', 'admin', 'juanpl@gmail.com'),
    ('Lucía', 'Ramos Carrión', 'lucia123', 'progenitor', 'luciarc@gmail.com'),
    ('Manuel', 'Nieto Prieto', 'manuel123', 'progenitor', 'manuelnp@gmail.com'),
    ('Susana', 'Carrión González', 'susana123', 'responsable', 'susanacg@gmail.com'),
    ('Pedro', 'Fernandez Chimeno', 'pedro123', 'invitado', 'pedrofc@gmail.com');

INSERT INTO `Acuerdo_Custodia` (codInvitacion) VALUES
    ('CUST-0001');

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
