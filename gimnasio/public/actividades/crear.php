<?php
// ================================================================
// INICIO CREAR ACTIVIDAD
// ================================================================
$titulo_pagina = 'Nueva actividad - Gimnasio';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/ActividadRepositorio.php';

$actividadRepo = new ActividadRepositorio($pdo);

// Si se ha enviado el formulario, procesamos los datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $dia = trim($_POST['dia'] ?? '');
    $hora = trim($_POST['hora'] ?? '');
    $plazas = (int)($_POST['plazas'] ?? 0);

    if ($nombre === '' || $dia === '' || $hora === '') {
        $_SESSION['mensaje_error'] = 'Nombre, dia y hora son obligatorios.';
    } else {
        $actividadRepo->crear($nombre, $descripcion, $dia, $hora, $plazas);
        $_SESSION['mensaje_exito'] = 'Actividad creada correctamente.';
        header('Location: ' . BASE_URL . 'actividades/listar.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Nueva actividad</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<form class="formulario-datos" method="POST">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="descripcion">Descripcion</label>
    <textarea id="descripcion" name="descripcion"></textarea>

    <label for="dia">Dia</label>
    <input type="text" id="dia" name="dia" placeholder="Ej: Lunes" required>

    <label for="hora">Hora</label>
    <input type="time" id="hora" name="hora" required>

    <label for="plazas">Plazas</label>
    <input type="number" id="plazas" name="plazas" min="0" value="0">

    <button type="submit" class="boton-principal">Guardar</button>
    <a class="boton-secundario" href="<?php echo BASE_URL; ?>actividades/listar.php">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN CREAR ACTIVIDAD -->
