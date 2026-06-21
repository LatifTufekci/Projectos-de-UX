<?php
// ================================================================
// INICIO REDIRECCION DE /public
// Si hay sesion va al panel; si no, a la pagina de inicio (landing)
// ================================================================
session_start();
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . 'panel.php');
} else {
    header('Location: ' . URL_RAIZ);
}
exit;
// ================================================================
// FIN REDIRECCION DE /public
// ================================================================
