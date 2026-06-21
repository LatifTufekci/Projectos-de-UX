<?php
// ================================================================
// INICIO CREAR PRESTAMO (pedir prestado un libro)
// ================================================================
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/LibroRepositorio.php';
require_once __DIR__ . '/../../src/repositorios/PrestamoRepositorio.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'prestamos/listar.php');
    exit;
}

$libroId = (int)($_POST['libro_id'] ?? 0);
$usuarioId = $_SESSION['usuario_id'];

$libroRepo = new LibroRepositorio($pdo);
$prestamoRepo = new PrestamoRepositorio($pdo);

$libro = $libroRepo->buscarPorId($libroId);

// REGLA: solo se puede prestar un libro que exista y este disponible
if ($libro && $libro['disponible'] == 1) {
    // Creamos el prestamo y marcamos el libro como NO disponible
    $prestamoRepo->crear($usuarioId, $libroId);
    $libroRepo->cambiarDisponibilidad($libroId, 0);
    $_SESSION['mensaje_exito'] = 'Prestamo realizado. ¡Disfruta de la lectura!';
} else {
    $_SESSION['mensaje_error'] = 'Ese libro no esta disponible.';
}

header('Location: ' . BASE_URL . 'prestamos/listar.php');
exit;
// ================================================================
// FIN CREAR PRESTAMO
// ================================================================
