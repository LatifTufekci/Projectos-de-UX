-- ================================================================
-- INICIO BASE DE DATOS: BIBLIOTECA
-- Proyecto de practica - PHP + PDO + MySQL
-- ================================================================

CREATE DATABASE IF NOT EXISTS biblioteca_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE biblioteca_db;

-- Borramos las tablas si ya existen (primero las hijas)
DROP TABLE IF EXISTS prestamos;
DROP TABLE IF EXISTS libros;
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
-- TABLA: libros (entidad principal del CRUD)
-- disponible: 1 = disponible, 0 = prestado
-- ----------------------------------------------------------------
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(120) NOT NULL,
    anio INT NOT NULL DEFAULT 0,
    disponible TINYINT(1) NOT NULL DEFAULT 1
);

-- ----------------------------------------------------------------
-- TABLA: prestamos (relacion usuario - libro)
-- estado: activo = en prestamo, finalizado = devuelto
-- ----------------------------------------------------------------
CREATE TABLE prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    libro_id INT NOT NULL,
    fecha_prestamo DATE NOT NULL,
    fecha_devolucion DATE NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'activo',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE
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

-- Libros de ejemplo
INSERT INTO libros (titulo, autor, anio, disponible) VALUES
('Don Quijote de la Mancha', 'Miguel de Cervantes', 1605, 0),
('Cien anios de soledad', 'Gabriel Garcia Marquez', 1967, 1),
('La sombra del viento', 'Carlos Ruiz Zafon', 2001, 1),
('1984', 'George Orwell', 1949, 1),
('El principito', 'Antoine de Saint-Exupery', 1943, 1);

-- Prestamo de ejemplo del usuario normal (id 2): el libro 1 esta prestado
INSERT INTO prestamos (usuario_id, libro_id, fecha_prestamo, fecha_devolucion, estado) VALUES
(2, 1, CURDATE(), NULL, 'activo');

-- ================================================================
-- FIN BASE DE DATOS: BIBLIOTECA
-- ================================================================
