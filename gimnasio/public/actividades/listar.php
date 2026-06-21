<?php
// ================================================================
// INICIO LISTADO DE ACTIVIDADES (CRUD principal)
// ================================================================
$titulo_pagina = 'Actividades - Gimnasio';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/ActividadRepositorio.php';

$actividadRepo = new ActividadRepositorio($pdo);
$actividades = $actividadRepo->listarTodos();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Gestion de actividades</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<a class="boton-principal" href="<?php echo BASE_URL; ?>actividades/crear.php">+ Nueva actividad</a>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Dia</th>
            <th>Hora</th>
            <th>Plazas</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($actividades) === 0): ?>
            <tr><td colspan="5">No hay actividades todavia.</td></tr>
        <?php else: ?>
            <?php foreach ($actividades as $actividad): ?>
            <tr>
                <td><?php echo htmlspecialchars($actividad['nombre']); ?></td>
                <td><?php echo htmlspecialchars($actividad['dia']); ?></td>
                <td><?php echo htmlspecialchars(substr($actividad['hora'], 0, 5)); ?></td>
                <td><?php echo (int)$actividad['plazas']; ?></td>
                <td>
                    <a class="boton-secundario" href="<?php echo BASE_URL; ?>actividades/editar.php?id=<?php echo $actividad['id']; ?>">Editar</a>
                    <a class="boton-peligro" href="<?php echo BASE_URL; ?>actividades/eliminar.php?id=<?php echo $actividad['id']; ?>" data-confirmar="¿Seguro que quieres eliminar esta actividad?">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN LISTADO DE ACTIVIDADES -->
