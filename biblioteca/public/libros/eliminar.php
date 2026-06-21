<?php
// ================================================================
// INICIO ELIMINAR LIBRO
// ================================================================
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/LibroRepositorio.php';

$libroRepo = new LibroRepositorio($pdo);
$id = (int)($_GET['id'] ?? 0);

$libroRepo->eliminar($id);

$_SESSION['mensaje_exito'] = 'Libro eliminado correctamente.';
header('Location: ' . BASE_URL . 'libros/listar.php');
exit;
// ================================================================
// FIN ELIMINAR LIBRO
// ================================================================
