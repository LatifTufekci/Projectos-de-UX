<?php
// ================================================================
// INICIO INSCRIBIR USUARIO EN UN CURSO
// ================================================================
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/InscripcionRepositorio.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'inscripciones/listar.php');
    exit;
}

$cursoId = (int)($_POST['curso_id'] ?? 0);
$usuarioId = $_SESSION['usuario_id'];

$inscripcionRepo = new InscripcionRepositorio($pdo);

// REGLA: un usuario no puede inscribirse dos veces al mismo curso
if ($inscripcionRepo->existeInscripcionActiva($usuarioId, $cursoId)) {
    $_SESSION['mensaje_error'] = 'Ya estas inscrito en ese curso.';
} else {
    $inscripcionRepo->crear($usuarioId, $cursoId);
    $_SESSION['mensaje_exito'] = 'Inscripcion realizada correctamente.';
}

header('Location: ' . BASE_URL . 'inscripciones/listar.php');
exit;
// ================================================================
// FIN INSCRIBIR USUARIO EN UN CURSO
// ================================================================
