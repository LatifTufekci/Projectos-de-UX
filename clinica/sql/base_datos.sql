-- ================================================================
-- INICIO BASE DE DATOS: CLINICA
-- Proyecto de practica - PHP + PDO + MySQL
-- ================================================================

CREATE DATABASE IF NOT EXISTS clinica_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE clinica_db;

-- Borramos las tablas si ya existen (primero las hijas)
DROP TABLE IF EXISTS citas;
DROP TABLE IF EXISTS medicos;
DROP TABLE IF EXISTS usuarios;

-- ----------------------------------------------------------------
-- TABLA: usuarios
-- rol: 'admin' (gestiona el contenido) o 'usuario' (paciente normal)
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
-- TABLA: medicos (entidad principal del CRUD)
-- ----------------------------------------------------------------
CREATE TABLE medicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    especialidad VARCHAR(100) NOT NULL,
    consulta VARCHAR(50) NOT NULL
);

-- ----------------------------------------------------------------
-- TABLA: citas (relacion usuario - medico)
-- estado: activa = cita pedida, cancelada = cita anulada
-- ----------------------------------------------------------------
CREATE TABLE citas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    medico_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'activa',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (medico_id) REFERENCES medicos(id) ON DELETE CASCADE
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

-- Medicos de ejemplo
INSERT INTO medicos (nombre, especialidad, consulta) VALUES
('Dra. Ana Lopez', 'Medicina General', 'Consulta 1'),
('Dr. Carlos Ruiz', 'Pediatria', 'Consulta 2'),
('Dra. Marta Gomez', 'Dermatologia', 'Consulta 3'),
('Dr. Javier Sanz', 'Traumatologia', 'Consulta 4');

-- Cita de ejemplo del usuario normal (id 2)
INSERT INTO citas (usuario_id, medico_id, fecha, hora, estado) VALUES
(2, 1, CURDATE(), '10:00:00', 'activa');

-- ================================================================
-- FIN BASE DE DATOS: CLINICA
-- ================================================================
