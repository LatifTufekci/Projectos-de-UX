-- ================================================================
-- INICIO BASE DE DATOS: GIMNASIO
-- Proyecto de practica - PHP + PDO + MySQL
-- ================================================================

CREATE DATABASE IF NOT EXISTS gimnasio_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gimnasio_db;

-- Borramos las tablas si ya existen (primero las hijas)
DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS actividades;
DROP TABLE IF EXISTS usuarios;

-- ----------------------------------------------------------------
-- TABLA: usuarios
-- rol: 'admin' (gestiona el contenido) o 'usuario' (socio normal)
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
-- TABLA: actividades (entidad principal del CRUD)
-- ----------------------------------------------------------------
CREATE TABLE actividades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    descripcion TEXT,
    dia VARCHAR(20) NOT NULL,
    hora TIME NOT NULL,
    plazas INT NOT NULL DEFAULT 0
);

-- ----------------------------------------------------------------
-- TABLA: reservas (relacion usuario - actividad)
-- estado: activa = reservada, cancelada = anulada
-- ----------------------------------------------------------------
CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    actividad_id INT NOT NULL,
    fecha_reserva DATE NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'activa',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (actividad_id) REFERENCES actividades(id) ON DELETE CASCADE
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

-- Actividades de ejemplo
INSERT INTO actividades (nombre, descripcion, dia, hora, plazas) VALUES
('Spinning', 'Clase de bicicleta estatica de alta intensidad.', 'Lunes', '18:00:00', 20),
('Yoga', 'Relajacion y estiramientos.', 'Martes', '19:30:00', 15),
('Crossfit', 'Entrenamiento funcional de fuerza.', 'Miercoles', '20:00:00', 12),
('Zumba', 'Baile y cardio.', 'Jueves', '18:30:00', 25);

-- Reserva de ejemplo del usuario normal (id 2)
INSERT INTO reservas (usuario_id, actividad_id, fecha_reserva, estado) VALUES
(2, 1, CURDATE(), 'activa');

-- ================================================================
-- FIN BASE DE DATOS: GIMNASIO
-- ================================================================
