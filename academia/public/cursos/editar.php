<?php
// ================================================================
// INICIO EDITAR CURSO
// ================================================================
$titulo_pagina = 'Editar curso - Academia';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/CursoRepositorio.php';

$cursoRepo = new CursoRepositorio($pdo);

$id = (int)($_GET['id'] ?? 0);
$curso = $cursoRepo->buscarPorId($id);

// Si el curso no existe, volvemos al listado
if (!$curso) {
    $_SESSION['mensaje_error'] = 'El curso no existe.';
    header('Location: ' . BASE_URL . 'cursos/listar.php');
    exit;
}

// Si se ha enviado el formulario, actualizamos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $horas = (int)($_POST['horas'] ?? 0);
    $precio = (float)($_POST['precio'] ?? 0);
    $plazas = (int)($_POST['plazas'] ?? 0);

    if ($nombre === '') {
        $_SESSION['mensaje_error'] = 'El nombre del curso es obligatorio.';
    } else {
        $cursoRepo->actualizar($id, $nombre, $descripcion, $horas, $precio, $plazas);
        $_SESSION['mensaje_exito'] = 'Curso actualizado correctamente.';
        header('Location: ' . BASE_URL . 'cursos/listar.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Editar curso</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<form class="formulario-datos" method="POST">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($curso['nombre']); ?>" required>

    <label for="descripcion">Descripcion</label>
    <textarea id="descripcion" name="descripcion"><?php echo htmlspecialchars($curso['descripcion']); ?></textarea>

    <label for="horas">Horas</label>
    <input type="number" id="horas" name="horas" min="0" value="<?php echo (int)$curso['horas']; ?>">

    <label for="precio">Precio (&euro;)</label>
    <input type="number" id="precio" name="precio" min="0" step="0.01" value="<?php echo htmlspecialchars($curso['precio']); ?>">

    <label for="plazas">Plazas</label>
    <input type="number" id="plazas" name="plazas" min="0" value="<?php echo (int)$curso['plazas']; ?>">

    <button type="submit" class="boton-principal">Actualizar</button>
    <a class="boton-secundario" href="<?php echo BASE_URL; ?>cursos/listar.php">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN EDITAR CURSO -->
