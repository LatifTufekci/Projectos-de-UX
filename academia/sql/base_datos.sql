-- ================================================================
-- INICIO BASE DE DATOS: ACADEMIA
-- Proyecto de practica - PHP + PDO + MySQL
-- ================================================================

CREATE DATABASE IF NOT EXISTS academia_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE academia_db;

-- Borramos las tablas si ya existen (primero las hijas)
DROP TABLE IF EXISTS inscripciones;
DROP TABLE IF EXISTS cursos;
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
-- TABLA: cursos (entidad principal del CRUD)
-- ----------------------------------------------------------------
CREATE TABLE cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    horas INT NOT NULL DEFAULT 0,
    precio DECIMAL(8,2) NOT NULL DEFAULT 0,
    plazas INT NOT NULL DEFAULT 0
);

-- ----------------------------------------------------------------
-- TABLA: inscripciones (relacion usuario - curso)
-- ----------------------------------------------------------------
CREATE TABLE inscripciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    curso_id INT NOT NULL,
    fecha_inscripcion DATE NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'activa',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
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

-- Cursos de ejemplo
INSERT INTO cursos (nombre, descripcion, horas, precio, plazas) VALUES
('Introduccion a la Programacion', 'Curso basico de logica y programacion.', 40, 120.00, 20),
('Diseno Web con HTML y CSS', 'Aprende a crear paginas web desde cero.', 30, 90.00, 25),
('Bases de Datos con MySQL', 'Modelado y consultas SQL.', 35, 110.00, 15),
('JavaScript desde Cero', 'Programacion en el navegador.', 45, 130.00, 18);

-- Inscripcion de ejemplo del usuario normal (id 2)
INSERT INTO inscripciones (usuario_id, curso_id, fecha_inscripcion, estado) VALUES
(2, 1, CURDATE(), 'activa');

-- ================================================================
-- FIN BASE DE DATOS: ACADEMIA
-- ================================================================
