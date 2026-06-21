<?php
// ================================================================
// INICIO PROTECCION DE PAGINAS PRIVADAS
// Se incluye al principio de cada pagina que requiere login
// ================================================================

// Iniciamos la sesion si todavia no esta iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Necesitamos la configuracion (constantes de URL y conexion $pdo)
require_once __DIR__ . '/../config/database.php';

// Si no hay usuario en la sesion, lo mandamos al login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

// ================================================================
// FIN PROTECCION DE PAGINAS PRIVADAS
// ================================================================
