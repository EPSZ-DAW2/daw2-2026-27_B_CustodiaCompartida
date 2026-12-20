SET NAMES utf8mb4;
USE `daw2_2627_B_custodiaCompartida`;

INSERT INTO `usuario` (nombre, apellidos, password, rol, email) VALUES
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
