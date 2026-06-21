<?php
// ================================================================
// INICIO CANCELAR INSCRIPCION
// ================================================================
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/InscripcionRepositorio.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'inscripciones/listar.php');
    exit;
}

$inscripcionId = (int)($_POST['inscripcion_id'] ?? 0);
$usuarioId = $_SESSION['usuario_id'];

$inscripcionRepo = new InscripcionRepositorio($pdo);
// Solo se cancela si la inscripcion es del propio usuario
$inscripcionRepo->cancelar($inscripcionId, $usuarioId);

$_SESSION['mensaje_exito'] = 'Inscripcion cancelada.';
header('Location: ' . BASE_URL . 'inscripciones/listar.php');
exit;
// ================================================================
// FIN CANCELAR INSCRIPCION
// ================================================================
