<?php
// ================================================================
// INICIO CONFIGURACION DE LA BASE DE DATOS
// Conexion con PDO (consultas preparadas).
// Funciona en XAMPP (local) y en un servidor real / Plesk.
// ================================================================

// Datos de conexion (cambialos por los de tu servidor al subirlo)
define('DB_HOST', 'localhost');
define('DB_NOMBRE', 'biblioteca_db');
define('DB_USUARIO', 'root');
define('DB_PASSWORD', '');

// ----------------------------------------------------------------
// URL base del proyecto.
// Normalmente se detecta sola usando el nombre de la carpeta dentro
// de la URL, asi funciona tanto en local (/Projeler/biblioteca/) como
// en el servidor (/biblioteca/).
//
// Si en tu servidor fallara, descomenta la linea de abajo y escribe
// la ruta a mano (tiene que empezar y terminar con barra /):
// $URL_RAIZ_MANUAL = '/biblioteca/';
// ----------------------------------------------------------------
if (!empty($URL_RAIZ_MANUAL)) {
    $urlRaiz = $URL_RAIZ_MANUAL;
} else {
    // Nombre de la carpeta del proyecto (la carpeta que contiene a /config)
    $nombreProyecto = basename(dirname(__DIR__));            // p.ej. biblioteca
    // Ruta de la pagina que se esta ejecutando dentro del dominio
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    // Buscamos la carpeta del proyecto dentro de esa ruta
    $pos = strpos($script, '/' . $nombreProyecto . '/');
    if ($pos !== false) {
        $urlRaiz = substr($script, 0, $pos + strlen($nombreProyecto) + 2);
    } else {
        // El proyecto esta directamente en la raiz del dominio
        $urlRaiz = '/';
    }
}

define('URL_RAIZ', $urlRaiz);             // termina siempre en /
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
