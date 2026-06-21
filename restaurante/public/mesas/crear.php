<?php
// ================================================================
// INICIO CREAR MESA
// ================================================================
$titulo_pagina = 'Nueva mesa - Restaurante';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/MesaRepositorio.php';

$mesaRepo = new MesaRepositorio($pdo);

// Si se ha enviado el formulario, procesamos los datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = (int)($_POST['numero'] ?? 0);
    $capacidad = (int)($_POST['capacidad'] ?? 0);
    $ubicacion = trim($_POST['ubicacion'] ?? '');

    if ($numero <= 0 || $ubicacion === '') {
        $_SESSION['mensaje_error'] = 'El numero de mesa y la ubicacion son obligatorios.';
    } else {
        $mesaRepo->crear($numero, $capacidad, $ubicacion);
        $_SESSION['mensaje_exito'] = 'Mesa creada correctamente.';
        header('Location: ' . BASE_URL . 'mesas/listar.php');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Nueva mesa</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<form class="formulario-datos" method="POST">
    <label for="numero">Numero de mesa</label>
    <input type="number" id="numero" name="numero" min="1" required>

    <label for="capacidad">Capacidad (personas)</label>
    <input type="number" id="capacidad" name="capacidad" min="1" value="2">

    <label for="ubicacion">Ubicacion</label>
    <input type="text" id="ubicacion" name="ubicacion" placeholder="Ej: Terraza" required>

    <button type="submit" class="boton-principal">Guardar</button>
    <a class="boton-secundario" href="<?php echo BASE_URL; ?>mesas/listar.php">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN CREAR MESA -->
