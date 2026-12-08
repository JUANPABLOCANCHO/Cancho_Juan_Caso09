USE `__DB_NAME__`;
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE historial_eventos;
TRUNCATE TABLE partidas;
TRUNCATE TABLE versiones;
TRUNCATE TABLE cotizaciones;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO cotizaciones (codigo, cliente_id, estado)
VALUES ('COT-024', 1, 'Abierta');

INSERT INTO versiones (cotizacion_id, numero_version, tiraje, ancho_mm, alto_mm, total, estado)
VALUES
(1, 1, 50, 210.00, 297.00, 150.00, 'Reemplazada'),
(1, 2, 100, 210.00, 297.00, 260.00, 'Vigente');

INSERT INTO partidas (version_id, concepto, cantidad, precio_unitario) VALUES
(1, 'Impresion full color', 50, 2.00),
(1, 'Acabado', 50, 1.00),
(2, 'Impresion full color', 100, 1.80),
(2, 'Acabado', 100, 0.80);

INSERT INTO historial_eventos (cotizacion_id, version_id, actor, evento, detalle) VALUES
(1, 1, 'ejecutivo', 'VERSION_EMITIDA', 'Version 1 emitida con tiraje 50.'),
(1, 2, 'ejecutivo', 'VERSION_EMITIDA', 'Version 2 emitida con tiraje 100 y reemplaza a la version 1.');
