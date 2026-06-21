<?php
// ================================================================
// INICIO ELIMINAR MESA
// ================================================================
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/MesaRepositorio.php';

$mesaRepo = new MesaRepositorio($pdo);
$id = (int)($_GET['id'] ?? 0);

$mesaRepo->eliminar($id);

$_SESSION['mensaje_exito'] = 'Mesa eliminada correctamente.';
header('Location: ' . BASE_URL . 'mesas/listar.php');
exit;
// ================================================================
// FIN ELIMINAR MESA
// ================================================================
