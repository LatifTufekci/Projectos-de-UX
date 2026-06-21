<?php
// ================================================================
// INICIO CREAR MEDICO
// ================================================================
$titulo_pagina = 'Nuevo medico - Clinica';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/MedicoRepositorio.php';

$medicoRepo = new MedicoRepositorio($pdo);

// Si se ha enviado el formulario, procesamos los datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $especialidad = trim($_POST['especialidad'] ?? '');
    $consulta = trim($_POST['consulta'] ?? '');

    if ($nombre === '' || $especialidad === '' || $consulta === '') {
        $_SESSION['mensaje_error'] = 'Todos los campos son obligatorios.';
    } else {
        $medicoRepo->crear($nombre, $especialidad, $consulta);
        $_SESSION['mensaje_exito'] = 'Medico creado correctamente.';
        header('Location: ' . BASE_URL . 'medicos/listar.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Nuevo medico</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<form class="formulario-datos" method="POST">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="especialidad">Especialidad</label>
    <input type="text" id="especialidad" name="especialidad" required>

    <label for="consulta">Consulta</label>
    <input type="text" id="consulta" name="consulta" required>

    <button type="submit" class="boton-principal">Guardar</button>
    <a class="boton-secundario" href="<?php echo BASE_URL; ?>medicos/listar.php">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN CREAR MEDICO -->
