<?php
// ================================================================
// INICIO CANCELAR CITA
// ================================================================
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/CitaRepositorio.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'citas/listar.php');
    exit;
}

$citaId = (int)($_POST['cita_id'] ?? 0);
$usuarioId = $_SESSION['usuario_id'];

$citaRepo = new CitaRepositorio($pdo);
// Solo se cancela si la cita es del propio usuario
$citaRepo->cancelar($citaId, $usuarioId);

$_SESSION['mensaje_exito'] = 'Cita cancelada.';
header('Location: ' . BASE_URL . 'citas/listar.php');
exit;
// ================================================================
// FIN CANCELAR CITA
// ================================================================
