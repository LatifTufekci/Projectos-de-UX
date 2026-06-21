<?php
// ================================================================
// INICIO PEDIR CITA
// ================================================================
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/CitaRepositorio.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'citas/listar.php');
    exit;
}

$medicoId = (int)($_POST['medico_id'] ?? 0);
$fecha = trim($_POST['fecha'] ?? '');
$hora = trim($_POST['hora'] ?? '');
$usuarioId = $_SESSION['usuario_id'];

// Validacion basica
if ($medicoId === 0 || $fecha === '' || $hora === '') {
    $_SESSION['mensaje_error'] = 'Debes elegir medico, fecha y hora.';
    header('Location: ' . BASE_URL . 'citas/listar.php');
    exit;
}

$citaRepo = new CitaRepositorio($pdo);

// REGLA: un medico no puede tener dos citas a la misma fecha y hora
if ($citaRepo->existeCitaEnFranja($medicoId, $fecha, $hora)) {
    $_SESSION['mensaje_error'] = 'Ese medico ya tiene una cita a esa fecha y hora.';
} else {
    $citaRepo->crear($usuarioId, $medicoId, $fecha, $hora);
    $_SESSION['mensaje_exito'] = 'Cita pedida correctamente.';
}

header('Location: ' . BASE_URL . 'citas/listar.php');
exit;
// ================================================================
// FIN PEDIR CITA
// ================================================================
