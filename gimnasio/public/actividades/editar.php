<?php
// ================================================================
// INICIO EDITAR ACTIVIDAD
// ================================================================
$titulo_pagina = 'Editar actividad - Gimnasio';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/ActividadRepositorio.php';

$actividadRepo = new ActividadRepositorio($pdo);

$id = (int)($_GET['id'] ?? 0);
$actividad = $actividadRepo->buscarPorId($id);

// Si la actividad no existe, volvemos al listado
if (!$actividad) {
    $_SESSION['mensaje_error'] = 'La actividad no existe.';
    header('Location: ' . BASE_URL . 'actividades/listar.php');
    exit;
}

// Si se ha enviado el formulario, actualizamos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $dia = trim($_POST['dia'] ?? '');
    $hora = trim($_POST['hora'] ?? '');
    $plazas = (int)($_POST['plazas'] ?? 0);

    if ($nombre === '' || $dia === '' || $hora === '') {
        $_SESSION['mensaje_error'] = 'Nombre, dia y hora son obligatorios.';
    } else {
        $actividadRepo->actualizar($id, $nombre, $descripcion, $dia, $hora, $plazas);
        $_SESSION['mensaje_exito'] = 'Actividad actualizada correctamente.';
        header('Location: ' . BASE_URL . 'actividades/listar.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Editar actividad</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<form class="formulario-datos" method="POST">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($actividad['nombre']); ?>" required>

    <label for="descripcion">Descripcion</label>
    <textarea id="descripcion" name="descripcion"><?php echo htmlspecialchars($actividad['descripcion']); ?></textarea>

    <label for="dia">Dia</label>
    <input type="text" id="dia" name="dia" value="<?php echo htmlspecialchars($actividad['dia']); ?>" required>

    <label for="hora">Hora</label>
    <input type="time" id="hora" name="hora" value="<?php echo htmlspecialchars(substr($actividad['hora'], 0, 5)); ?>" required>

    <label for="plazas">Plazas</label>
    <input type="number" id="plazas" name="plazas" min="0" value="<?php echo (int)$actividad['plazas']; ?>">

    <button type="submit" class="boton-principal">Actualizar</button>
    <a class="boton-secundario" href="<?php echo BASE_URL; ?>actividades/listar.php">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN EDITAR ACTIVIDAD -->
