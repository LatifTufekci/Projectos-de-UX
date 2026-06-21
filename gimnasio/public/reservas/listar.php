<?php
// ================================================================
// INICIO LISTADO DE RESERVAS (funcionalidad secundaria)
// ================================================================
$titulo_pagina = 'Mis reservas - Gimnasio';
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/ActividadRepositorio.php';
require_once __DIR__ . '/../../src/repositorios/ReservaRepositorio.php';

$actividadRepo = new ActividadRepositorio($pdo);
$reservaRepo = new ReservaRepositorio($pdo);

$actividades = $actividadRepo->listarTodos();
$misReservas = $reservaRepo->listarPorUsuario($_SESSION['usuario_id']);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Actividades disponibles</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<!-- Tabla de actividades para reservar -->
<table class="tabla-datos">
    <thead>
        <tr><th>Actividad</th><th>Dia</th><th>Hora</th><th>Plazas</th><th>Accion</th></tr>
    </thead>
    <tbody>
        <?php foreach ($actividades as $actividad): ?>
        <tr>
            <td><?php echo htmlspecialchars($actividad['nombre']); ?></td>
            <td><?php echo htmlspecialchars($actividad['dia']); ?></td>
            <td><?php echo htmlspecialchars(substr($actividad['hora'], 0, 5)); ?></td>
            <td><?php echo (int)$actividad['plazas']; ?></td>
            <td>
                <?php if ($reservaRepo->existeReservaActiva($_SESSION['usuario_id'], $actividad['id'])): ?>
                    <span class="etiqueta-inscrito">Ya reservada</span>
                <?php else: ?>
                    <form class="formulario-en-linea" method="POST" action="<?php echo BASE_URL; ?>reservas/reservar.php">
                        <input type="hidden" name="actividad_id" value="<?php echo $actividad['id']; ?>">
                        <button type="submit" class="boton-principal">Reservar</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Mis reservas</h2>

<!-- Tabla con las reservas del usuario -->
<table class="tabla-datos">
    <thead>
        <tr><th>Actividad</th><th>Dia</th><th>Hora</th><th>Estado</th><th>Accion</th></tr>
    </thead>
    <tbody>
        <?php if (count($misReservas) === 0): ?>
            <tr><td colspan="5">Todavia no has reservado ninguna actividad.</td></tr>
        <?php else: ?>
            <?php foreach ($misReservas as $reserva): ?>
            <tr>
                <td><?php echo htmlspecialchars($reserva['nombre']); ?></td>
                <td><?php echo htmlspecialchars($reserva['dia']); ?></td>
                <td><?php echo htmlspecialchars(substr($reserva['hora'], 0, 5)); ?></td>
                <td>
                    <?php if ($reserva['estado'] === 'activa'): ?>
                        <span class="estado-activa">Activa</span>
                    <?php else: ?>
                        <span class="estado-cancelada">Cancelada</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($reserva['estado'] === 'activa'): ?>
                        <form class="formulario-en-linea" method="POST" action="<?php echo BASE_URL; ?>reservas/cancelar.php">
                            <input type="hidden" name="reserva_id" value="<?php echo $reserva['id']; ?>">
                            <button type="submit" class="boton-peligro" data-confirmar="¿Cancelar esta reserva?">Cancelar</button>
                        </form>
                    <?php else: ?>
                        <span>-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN LISTADO DE RESERVAS -->
