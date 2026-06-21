<?php
// ================================================================
// INICIO CANCELAR RESERVA
// ================================================================
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/ReservaRepositorio.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'reservas/listar.php');
    exit;
}

$reservaId = (int)($_POST['reserva_id'] ?? 0);
$usuarioId = $_SESSION['usuario_id'];

$reservaRepo = new ReservaRepositorio($pdo);
// Solo se cancela si la reserva es del propio usuario
$reservaRepo->cancelar($reservaId, $usuarioId);

$_SESSION['mensaje_exito'] = 'Reserva cancelada.';
header('Location: ' . BASE_URL . 'reservas/listar.php');
exit;
// ================================================================
// FIN CANCELAR RESERVA
// ================================================================
