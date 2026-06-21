<?php
// ================================================================
// INICIO EDITAR MEDICO
// ================================================================
$titulo_pagina = 'Editar medico - Clinica';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/MedicoRepositorio.php';

$medicoRepo = new MedicoRepositorio($pdo);

$id = (int)($_GET['id'] ?? 0);
$medico = $medicoRepo->buscarPorId($id);

// Si el medico no existe, volvemos al listado
if (!$medico) {
    $_SESSION['mensaje_error'] = 'El medico no existe.';
    header('Location: ' . BASE_URL . 'medicos/listar.php');
    exit;
}

// Si se ha enviado el formulario, actualizamos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $especialidad = trim($_POST['especialidad'] ?? '');
    $consulta = trim($_POST['consulta'] ?? '');

    if ($nombre === '' || $especialidad === '' || $consulta === '') {
        $_SESSION['mensaje_error'] = 'Todos los campos son obligatorios.';
    } else {
        $medicoRepo->actualizar($id, $nombre, $especialidad, $consulta);
        $_SESSION['mensaje_exito'] = 'Medico actualizado correctamente.';
        header('Location: ' . BASE_URL . 'medicos/listar.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Editar medico</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<form class="formulario-datos" method="POST">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($medico['nombre']); ?>" required>

    <label for="especialidad">Especialidad</label>
    <input type="text" id="especialidad" name="especialidad" value="<?php echo htmlspecialchars($medico['especialidad']); ?>" required>

    <label for="consulta">Consulta</label>
    <input type="text" id="consulta" name="consulta" value="<?php echo htmlspecialchars($medico['consulta']); ?>" required>

    <button type="submit" class="boton-principal">Actualizar</button>
    <a class="boton-secundario" href="<?php echo BASE_URL; ?>medicos/listar.php">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN EDITAR MEDICO -->
