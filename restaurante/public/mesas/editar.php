<?php
// ================================================================
// INICIO EDITAR MESA
// ================================================================
$titulo_pagina = 'Editar mesa - Restaurante';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/MesaRepositorio.php';

$mesaRepo = new MesaRepositorio($pdo);

$id = (int)($_GET['id'] ?? 0);
$mesa = $mesaRepo->buscarPorId($id);

// Si la mesa no existe, volvemos al listado
if (!$mesa) {
    $_SESSION['mensaje_error'] = 'La mesa no existe.';
    header('Location: ' . BASE_URL . 'mesas/listar.php');
    exit;
}

// Si se ha enviado el formulario, actualizamos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = (int)($_POST['numero'] ?? 0);
    $capacidad = (int)($_POST['capacidad'] ?? 0);
    $ubicacion = trim($_POST['ubicacion'] ?? '');

    if ($numero <= 0 || $ubicacion === '') {
        $_SESSION['mensaje_error'] = 'El numero de mesa y la ubicacion son obligatorios.';
    } else {
        $mesaRepo->actualizar($id, $numero, $capacidad, $ubicacion);
        $_SESSION['mensaje_exito'] = 'Mesa actualizada correctamente.';
        header('Location: ' . BASE_URL . 'mesas/listar.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Editar mesa</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<form class="formulario-datos" method="POST">
    <label for="numero">Numero de mesa</label>
    <input type="number" id="numero" name="numero" min="1" value="<?php echo (int)$mesa['numero']; ?>" required>

    <label for="capacidad">Capacidad (personas)</label>
    <input type="number" id="capacidad" name="capacidad" min="1" value="<?php echo (int)$mesa['capacidad']; ?>">

    <label for="ubicacion">Ubicacion</label>
    <input type="text" id="ubicacion" name="ubicacion" value="<?php echo htmlspecialchars($mesa['ubicacion']); ?>" required>

    <button type="submit" class="boton-principal">Actualizar</button>
    <a class="boton-secundario" href="<?php echo BASE_URL; ?>mesas/listar.php">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN EDITAR MESA -->
