<?php
// ================================================================
// INICIO CREAR CURSO
// ================================================================
$titulo_pagina = 'Nuevo curso - Academia';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/CursoRepositorio.php';

$cursoRepo = new CursoRepositorio($pdo);

// Si se ha enviado el formulario, procesamos los datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $horas = (int)($_POST['horas'] ?? 0);
    $precio = (float)($_POST['precio'] ?? 0);
    $plazas = (int)($_POST['plazas'] ?? 0);

    if ($nombre === '') {
        $_SESSION['mensaje_error'] = 'El nombre del curso es obligatorio.';
    } else {
        $cursoRepo->crear($nombre, $descripcion, $horas, $precio, $plazas);
        $_SESSION['mensaje_exito'] = 'Curso creado correctamente.';
        header('Location: ' . BASE_URL . 'cursos/listar.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Nuevo curso</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<form class="formulario-datos" method="POST">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="descripcion">Descripcion</label>
    <textarea id="descripcion" name="descripcion"></textarea>

    <label for="horas">Horas</label>
    <input type="number" id="horas" name="horas" min="0" value="0">

    <label for="precio">Precio (&euro;)</label>
    <input type="number" id="precio" name="precio" min="0" step="0.01" value="0">

    <label for="plazas">Plazas</label>
    <input type="number" id="plazas" name="plazas" min="0" value="0">

    <button type="submit" class="boton-principal">Guardar</button>
    <a class="boton-secundario" href="<?php echo BASE_URL; ?>cursos/listar.php">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN CREAR CURSO -->
