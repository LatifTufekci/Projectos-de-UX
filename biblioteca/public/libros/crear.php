<?php
// ================================================================
// INICIO CREAR LIBRO
// ================================================================
$titulo_pagina = 'Nuevo libro - Biblioteca';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/LibroRepositorio.php';

$libroRepo = new LibroRepositorio($pdo);

// Si se ha enviado el formulario, procesamos los datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $anio = (int)($_POST['anio'] ?? 0);

    if ($titulo === '' || $autor === '') {
        $_SESSION['mensaje_error'] = 'El titulo y el autor son obligatorios.';
    } else {
        $libroRepo->crear($titulo, $autor, $anio);
        $_SESSION['mensaje_exito'] = 'Libro creado correctamente.';
        header('Location: ' . BASE_URL . 'libros/listar.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Nuevo libro</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<form class="formulario-datos" method="POST">
    <label for="titulo">Titulo</label>
    <input type="text" id="titulo" name="titulo" required>

    <label for="autor">Autor</label>
    <input type="text" id="autor" name="autor" required>

    <label for="anio">Anio</label>
    <input type="number" id="anio" name="anio" min="0" value="0">

    <button type="submit" class="boton-principal">Guardar</button>
    <a class="boton-secundario" href="<?php echo BASE_URL; ?>libros/listar.php">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN CREAR LIBRO -->
