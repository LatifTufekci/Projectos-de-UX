<?php
// ================================================================
// INICIO ELIMINAR CURSO
// ================================================================
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/CursoRepositorio.php';

$cursoRepo = new CursoRepositorio($pdo);
$id = (int)($_GET['id'] ?? 0);

$cursoRepo->eliminar($id);

$_SESSION['mensaje_exito'] = 'Curso eliminado correctamente.';
header('Location: ' . BASE_URL . 'cursos/listar.php');
exit;
// ================================================================
// FIN ELIMINAR CURSO
// ================================================================
