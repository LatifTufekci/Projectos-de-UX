<?php
// ================================================================
// INICIO ELIMINAR MEDICO
// ================================================================
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/MedicoRepositorio.php';

$medicoRepo = new MedicoRepositorio($pdo);
$id = (int)($_GET['id'] ?? 0);

$medicoRepo->eliminar($id);

$_SESSION['mensaje_exito'] = 'Medico eliminado correctamente.';
header('Location: ' . BASE_URL . 'medicos/listar.php');
exit;
// ================================================================
// FIN ELIMINAR MEDICO
// ================================================================
