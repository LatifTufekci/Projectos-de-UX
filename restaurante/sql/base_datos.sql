-- ================================================================
-- INICIO BASE DE DATOS: RESTAURANTE
-- Proyecto de practica - PHP + PDO + MySQL
-- ================================================================

CREATE DATABASE IF NOT EXISTS restaurante_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE restaurante_db;

-- Borramos las tablas si ya existen (primero las hijas)
DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS mesas;
DROP TABLE IF EXISTS usuarios;

-- ----------------------------------------------------------------
-- TABLA: usuarios
-- rol: 'admin' (gestiona el contenido) o 'usuario' (cliente normal)
-- ----------------------------------------------------------------
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL DEFAULT 'usuario',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------------------------------------------
-- TABLA: mesas (entidad principal del CRUD)
-- ----------------------------------------------------------------
CREATE TABLE mesas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero INT NOT NULL,
    capacidad INT NOT NULL DEFAULT 2,
    ubicacion VARCHAR(50) NOT NULL
);

-- ----------------------------------------------------------------
-- TABLA: reservas (relacion usuario - mesa)
-- estado: activa = reservada, cancelada = anulada
-- ----------------------------------------------------------------
CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    mesa_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'activa',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (mesa_id) REFERENCES mesas(id) ON DELETE CASCADE
);

-- ================================================================
-- DATOS DE PRUEBA
-- ================================================================

-- Usuarios (contraseña de los dos: 123456)
--   Administrador -> admin@test.com
--   Usuario normal -> usuario@test.com
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador',  'admin@test.com',   '$2y$10$/NmWMwFWBUk5sSAunCVng.vHbqSH88grX7ZTxaEkrxV0khnv7ncn6', 'admin'),
('Usuario Prueba', 'usuario@test.com', '$2y$10$/NmWMwFWBUk5sSAunCVng.vHbqSH88grX7ZTxaEkrxV0khnv7ncn6', 'usuario');

-- Mesas de ejemplo
INSERT INTO mesas (numero, capacidad, ubicacion) VALUES
(1, 2, 'Interior'),
(2, 4, 'Interior'),
(3, 4, 'Terraza'),
(4, 6, 'Terraza'),
(5, 8, 'Salon privado');

-- Reserva de ejemplo del usuario normal (id 2)
INSERT INTO reservas (usuario_id, mesa_id, fecha, hora, estado) VALUES
(2, 1, CURDATE(), '21:00:00', 'activa');

-- ================================================================
-- FIN BASE DE DATOS: RESTAURANTE
-- ================================================================
