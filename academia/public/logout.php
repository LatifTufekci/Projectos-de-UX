<?php
// ================================================================
// INICIO CIERRE DE SESION
// ================================================================
session_start();
require_once __DIR__ . '/../config/database.php';

// Vaciamos y destruimos la sesion
$_SESSION = [];
session_destroy();

// Volvemos al login
header('Location: ' . BASE_URL . 'login.php');
exit;
// ================================================================
// FIN CIERRE DE SESION
// ================================================================
