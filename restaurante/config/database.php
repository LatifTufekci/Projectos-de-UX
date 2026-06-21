<?php
// ================================================================
// INICIO CONFIGURACION DE LA BASE DE DATOS
// Conexion con PDO (consultas preparadas).
// Funciona en XAMPP (local) y en un servidor real / Plesk.
// ================================================================

// Datos de conexion (cambialos por los de tu servidor al subirlo)
define('DB_HOST', 'localhost');
define('DB_NOMBRE', 'restaurante_db');
define('DB_USUARIO', 'root');
define('DB_PASSWORD', '');

// ----------------------------------------------------------------
// URL base DETECTADA AUTOMATICAMENTE
// Asi los enlaces funcionan tanto en local (carpeta /Projeler/restaurante)
// como en un servidor real (dominio en la raiz o en una subcarpeta).
// ----------------------------------------------------------------
$carpetaProyecto = str_replace('\\', '/', dirname(__DIR__));          // .../restaurante
$raizDocumento   = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/'));

$subruta = '';
if ($raizDocumento !== '' && stripos($carpetaProyecto, $raizDocumento) === 0) {
    $subruta = substr($carpetaProyecto, strlen($raizDocumento));      // /Projeler/restaurante  o  ''
}

define('URL_RAIZ', rtrim($subruta, '/') . '/');   // termina siempre en /
define('BASE_URL', URL_RAIZ . 'public/');
define('URL_ASSETS', URL_RAIZ . 'assets/');
define('URL_SRC', URL_RAIZ . 'src/');

// Creamos la conexion PDO
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4',
        DB_USUARIO,
        DB_PASSWORD
    );
    // Que los errores se muestren como excepciones
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Que los resultados vengan como arrays asociativos
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Error de conexion con la base de datos: ' . $e->getMessage());
}

// ================================================================
// FIN CONFIGURACION DE LA BASE DE DATOS
// ================================================================
