<?php
// ================================================================
// INICIO EDITAR LIBRO
// ================================================================
$titulo_pagina = 'Editar libro - Biblioteca';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/LibroRepositorio.php';

$libroRepo = new LibroRepositorio($pdo);

$id = (int)($_GET['id'] ?? 0);
$libro = $libroRepo->buscarPorId($id);

// Si el libro no existe, volvemos al listado
if (!$libro) {
    $_SESSION['mensaje_error'] = 'El libro no existe.';
    header('Location: ' . BASE_URL . 'libros/listar.php');
    exit;
}

// Si se ha enviado el formulario, actualizamos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $anio = (int)($_POST['anio'] ?? 0);

    if ($titulo === '' || $autor === '') {
        $_SESSION['mensaje_error'] = 'El titulo y el autor son obligatorios.';
    } else {
        $libroRepo->actualizar($id, $titulo, $autor, $anio);
        $_SESSION['mensaje_exito'] = 'Libro actualizado correctamente.';
        header('Location: ' . BASE_URL . 'libros/listar.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Editar libro</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<form class="formulario-datos" method="POST">
    <label for="titulo">Titulo</label>
    <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($libro['titulo']); ?>" required>

    <label for="autor">Autor</label>
    <input type="text" id="autor" name="autor" value="<?php echo htmlspecialchars($libro['autor']); ?>" required>

    <label for="anio">Anio</label>
    <input type="number" id="anio" name="anio" min="0" value="<?php echo (int)$libro['anio']; ?>">

    <button type="submit" class="boton-principal">Actualizar</button>
    <a class="boton-secundario" href="<?php echo BASE_URL; ?>libros/listar.php">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN EDITAR LIBRO -->
