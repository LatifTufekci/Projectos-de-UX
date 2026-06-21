<?php
// ================================================================
// INICIO DEVOLVER PRESTAMO
// ================================================================
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/LibroRepositorio.php';
require_once __DIR__ . '/../../src/repositorios/PrestamoRepositorio.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'prestamos/listar.php');
    exit;
}

$prestamoId = (int)($_POST['prestamo_id'] ?? 0);
$usuarioId = $_SESSION['usuario_id'];

$libroRepo = new LibroRepositorio($pdo);
$prestamoRepo = new PrestamoRepositorio($pdo);

// Buscamos el prestamo y comprobamos que sea del usuario y este activo
$prestamo = $prestamoRepo->buscarPorIdYUsuario($prestamoId, $usuarioId);

if ($prestamo && $prestamo['estado'] === 'activo') {
    // Finalizamos el prestamo y el libro vuelve a estar disponible
    $prestamoRepo->devolver($prestamoId, $usuarioId);
    $libroRepo->cambiarDisponibilidad($prestamo['libro_id'], 1);
    $_SESSION['mensaje_exito'] = 'Libro devuelto correctamente.';
} else {
    $_SESSION['mensaje_error'] = 'No se ha podido devolver el prestamo.';
}

header('Location: ' . BASE_URL . 'prestamos/listar.php');
exit;
// ================================================================
// FIN DEVOLVER PRESTAMO
// ================================================================
