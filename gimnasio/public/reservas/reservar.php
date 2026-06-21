<?php
// ================================================================
// INICIO CREAR RESERVA (reservar una actividad)
// ================================================================
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/ReservaRepositorio.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'reservas/listar.php');
    exit;
}

$actividadId = (int)($_POST['actividad_id'] ?? 0);
$usuarioId = $_SESSION['usuario_id'];

$reservaRepo = new ReservaRepositorio($pdo);

// REGLA: un usuario no puede reservar dos veces la misma actividad
if ($reservaRepo->existeReservaActiva($usuarioId, $actividadId)) {
    $_SESSION['mensaje_error'] = 'Ya tienes una reserva en esa actividad.';
} else {
    $reservaRepo->crear($usuarioId, $actividadId);
    $_SESSION['mensaje_exito'] = 'Reserva realizada correctamente.';
}

header('Location: ' . BASE_URL . 'reservas/listar.php');
exit;
// ================================================================
// FIN CREAR RESERVA
// ================================================================
