<?php
// ================================================================
// INICIO LISTADO DE RESERVAS (funcionalidad secundaria)
// ================================================================
$titulo_pagina = 'Mis reservas - Restaurante';
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/MesaRepositorio.php';
require_once __DIR__ . '/../../src/repositorios/ReservaRepositorio.php';

$mesaRepo = new MesaRepositorio($pdo);
$reservaRepo = new ReservaRepositorio($pdo);

$mesas = $mesaRepo->listarTodos();
$misReservas = $reservaRepo->listarPorUsuario($_SESSION['usuario_id']);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Reservar una mesa</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<!-- Formulario para reservar: elegir mesa, fecha y hora -->
<form class="formulario-datos" method="POST" action="<?php echo BASE_URL; ?>reservas/reservar.php">
    <label for="mesa_id">Mesa</label>
    <select id="mesa_id" name="mesa_id" required>
        <option value="">-- Selecciona una mesa --</option>
        <?php foreach ($mesas as $mesa): ?>
            <option value="<?php echo $mesa['id']; ?>">
                Mesa <?php echo (int)$mesa['numero']; ?> - <?php echo htmlspecialchars($mesa['ubicacion']); ?> (<?php echo (int)$mesa['capacidad']; ?> pers.)
            </option>
        <?php endforeach; ?>
    </select>

    <label for="fecha">Fecha</label>
    <input type="date" id="fecha" name="fecha" required>

    <label for="hora">Hora</label>
    <input type="time" id="hora" name="hora" required>

    <button type="submit" class="boton-principal">Reservar</button>
</form>

<h2>Mis reservas</h2>

<!-- Tabla con las reservas del usuario -->
<table class="tabla-datos">
    <thead>
        <tr><th>Mesa</th><th>Ubicacion</th><th>Fecha</th><th>Hora</th><th>Estado</th><th>Accion</th></tr>
    </thead>
    <tbody>
        <?php if (count($misReservas) === 0): ?>
            <tr><td colspan="6">Todavia no tienes ninguna reserva.</td></tr>
        <?php else: ?>
            <?php foreach ($misReservas as $reserva): ?>
            <tr>
                <td>Mesa <?php echo (int)$reserva['numero']; ?></td>
                <td><?php echo htmlspecialchars($reserva['ubicacion']); ?></td>
                <td><?php echo htmlspecialchars($reserva['fecha']); ?></td>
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
