DROP DATABASE IF EXISTS `__DB_NAME__`;
CREATE DATABASE `__DB_NAME__`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `__DB_NAME__`;

CREATE TABLE clientes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(120) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    clave_hash VARCHAR(255) NOT NULL,
    rol ENUM('ejecutivo', 'cliente') NOT NULL,
    cliente_id INT UNSIGNED NULL,
    CONSTRAINT usuario_cliente_fk FOREIGN KEY (cliente_id) REFERENCES clientes(id)
) ENGINE=InnoDB;

CREATE TABLE cotizaciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    cliente_id INT UNSIGNED NOT NULL,
    estado ENUM('Abierta', 'Aceptada') NOT NULL DEFAULT 'Abierta',
    creada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT cotizacion_cliente_fk FOREIGN KEY (cliente_id) REFERENCES clientes(id)
) ENGINE=InnoDB;

CREATE TABLE versiones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cotizacion_id INT UNSIGNED NOT NULL,
    numero_version INT UNSIGNED NOT NULL,
    tiraje INT UNSIGNED NOT NULL,
    ancho_mm DECIMAL(8,2) NOT NULL,
    alto_mm DECIMAL(8,2) NOT NULL,
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    estado ENUM('Vigente', 'Reemplazada', 'Aceptada') NOT NULL DEFAULT 'Vigente',
    creada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    aceptada_en DATETIME NULL,
    CONSTRAINT version_cotizacion_fk FOREIGN KEY (cotizacion_id) REFERENCES cotizaciones(id),
    CONSTRAINT version_unica UNIQUE (cotizacion_id, numero_version),
    CONSTRAINT tiraje_minimo CHECK (tiraje >= 25),
    CONSTRAINT medidas_validas CHECK (ancho_mm > 0 AND alto_mm > 0)
) ENGINE=InnoDB;

CREATE TABLE partidas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    version_id INT UNSIGNED NOT NULL,
    concepto VARCHAR(100) NOT NULL,
    cantidad DECIMAL(10,2) NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    CONSTRAINT partida_version_fk FOREIGN KEY (version_id) REFERENCES versiones(id),
    CONSTRAINT partida_cantidad CHECK (cantidad > 0),
    CONSTRAINT partida_precio CHECK (precio_unitario >= 0)
) ENGINE=InnoDB;

CREATE TABLE historial_eventos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cotizacion_id INT UNSIGNED NOT NULL,
    version_id INT UNSIGNED NULL,
    actor VARCHAR(50) NOT NULL,
    evento VARCHAR(50) NOT NULL,
    detalle VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT historial_cotizacion_fk FOREIGN KEY (cotizacion_id) REFERENCES cotizaciones(id),
    CONSTRAINT historial_version_fk FOREIGN KEY (version_id) REFERENCES versiones(id)
) ENGINE=InnoDB;

INSERT INTO clientes (codigo, nombre) VALUES
('CLI-001', 'Comercial Sur SAC'),
('CLI-002', 'Servicios Moquegua EIRL');

INSERT INTO usuarios (usuario, clave_hash, rol, cliente_id) VALUES
('ejecutivo', '$2y$12$NQKJTa.5MFl0u8NAkx9BvOCD/ELRFSTAsRAcLw/RYgGuGgw2.RBMG', 'ejecutivo', NULL),
('cliente_demo', '$2y$12$NQKJTa.5MFl0u8NAkx9BvOCD/ELRFSTAsRAcLw/RYgGuGgw2.RBMG', 'cliente', 1),
('cliente_otro', '$2y$12$NQKJTa.5MFl0u8NAkx9BvOCD/ELRFSTAsRAcLw/RYgGuGgw2.RBMG', 'cliente', 2);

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

CREATE USER IF NOT EXISTS 'imprenta_app'@'127.0.0.1' IDENTIFIED BY 'Caso09-local!';
ALTER USER 'imprenta_app'@'127.0.0.1' IDENTIFIED BY 'Caso09-local!';
GRANT SELECT, INSERT, UPDATE ON `__DB_NAME__`.* TO 'imprenta_app'@'127.0.0.1';
