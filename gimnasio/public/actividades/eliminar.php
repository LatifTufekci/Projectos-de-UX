<?php
// ================================================================
// INICIO ELIMINAR ACTIVIDAD
// ================================================================
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/ActividadRepositorio.php';

$actividadRepo = new ActividadRepositorio($pdo);
$id = (int)($_GET['id'] ?? 0);

$actividadRepo->eliminar($id);

$_SESSION['mensaje_exito'] = 'Actividad eliminada correctamente.';
header('Location: ' . BASE_URL . 'actividades/listar.php');
exit;
// ================================================================
// FIN ELIMINAR ACTIVIDAD
// ================================================================
