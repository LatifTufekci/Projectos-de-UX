<?php
// ================================================================
// INICIO CREAR RESERVA (reservar una mesa)
// ================================================================
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/ReservaRepositorio.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'reservas/listar.php');
    exit;
}

$mesaId = (int)($_POST['mesa_id'] ?? 0);
$fecha = trim($_POST['fecha'] ?? '');
$hora = trim($_POST['hora'] ?? '');
$usuarioId = $_SESSION['usuario_id'];

// Validacion basica
if ($mesaId === 0 || $fecha === '' || $hora === '') {
    $_SESSION['mensaje_error'] = 'Debes elegir mesa, fecha y hora.';
    header('Location: ' . BASE_URL . 'reservas/listar.php');
    exit;
}

$reservaRepo = new ReservaRepositorio($pdo);

// REGLA: una mesa no puede estar reservada dos veces en la misma fecha y hora
if ($reservaRepo->existeReservaEnFranja($mesaId, $fecha, $hora)) {
    $_SESSION['mensaje_error'] = 'Esa mesa ya esta reservada a esa fecha y hora.';
} else {
    $reservaRepo->crear($usuarioId, $mesaId, $fecha, $hora);
    $_SESSION['mensaje_exito'] = 'Reserva realizada correctamente.';
}

header('Location: ' . BASE_URL . 'reservas/listar.php');
exit;
// ================================================================
// FIN CREAR RESERVA
// ================================================================
