<?php
// ================================================================
// INICIO LISTADO DE MESAS (CRUD principal)
// ================================================================
$titulo_pagina = 'Mesas - Restaurante';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/MesaRepositorio.php';

$mesaRepo = new MesaRepositorio($pdo);
$mesas = $mesaRepo->listarTodos();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Gestion de mesas</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<a class="boton-principal" href="<?php echo BASE_URL; ?>mesas/crear.php">+ Nueva mesa</a>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>Numero</th>
            <th>Capacidad</th>
            <th>Ubicacion</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($mesas) === 0): ?>
            <tr><td colspan="4">No hay mesas todavia.</td></tr>
        <?php else: ?>
            <?php foreach ($mesas as $mesa): ?>
            <tr>
                <td>Mesa <?php echo (int)$mesa['numero']; ?></td>
                <td><?php echo (int)$mesa['capacidad']; ?> personas</td>
                <td><?php echo htmlspecialchars($mesa['ubicacion']); ?></td>
                <td>
                    <a class="boton-secundario" href="<?php echo BASE_URL; ?>mesas/editar.php?id=<?php echo $mesa['id']; ?>">Editar</a>
                    <a class="boton-peligro" href="<?php echo BASE_URL; ?>mesas/eliminar.php?id=<?php echo $mesa['id']; ?>" data-confirmar="¿Seguro que quieres eliminar esta mesa?">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN LISTADO DE MESAS -->
