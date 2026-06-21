<?php
// ================================================================
// INICIO LISTADO DE CITAS (funcionalidad secundaria)
// ================================================================
$titulo_pagina = 'Mis citas - Clinica';
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/MedicoRepositorio.php';
require_once __DIR__ . '/../../src/repositorios/CitaRepositorio.php';

$medicoRepo = new MedicoRepositorio($pdo);
$citaRepo = new CitaRepositorio($pdo);

$medicos = $medicoRepo->listarTodos();
$misCitas = $citaRepo->listarPorUsuario($_SESSION['usuario_id']);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Pedir una cita</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<!-- Formulario para pedir cita: elegir medico, fecha y hora -->
<form class="formulario-datos" method="POST" action="<?php echo BASE_URL; ?>citas/pedir.php">
    <label for="medico_id">Medico</label>
    <select id="medico_id" name="medico_id" required>
        <option value="">-- Selecciona un medico --</option>
        <?php foreach ($medicos as $medico): ?>
            <option value="<?php echo $medico['id']; ?>">
                <?php echo htmlspecialchars($medico['nombre'] . ' (' . $medico['especialidad'] . ')'); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="fecha">Fecha</label>
    <input type="date" id="fecha" name="fecha" required>

    <label for="hora">Hora</label>
    <input type="time" id="hora" name="hora" required>

    <button type="submit" class="boton-principal">Pedir cita</button>
</form>

<h2>Mis citas</h2>

<!-- Tabla con las citas del usuario -->
<table class="tabla-datos">
    <thead>
        <tr><th>Medico</th><th>Especialidad</th><th>Fecha</th><th>Hora</th><th>Estado</th><th>Accion</th></tr>
    </thead>
    <tbody>
        <?php if (count($misCitas) === 0): ?>
            <tr><td colspan="6">Todavia no tienes ninguna cita.</td></tr>
        <?php else: ?>
            <?php foreach ($misCitas as $cita): ?>
            <tr>
                <td><?php echo htmlspecialchars($cita['nombre']); ?></td>
                <td><?php echo htmlspecialchars($cita['especialidad']); ?></td>
                <td><?php echo htmlspecialchars($cita['fecha']); ?></td>
                <td><?php echo htmlspecialchars(substr($cita['hora'], 0, 5)); ?></td>
                <td>
                    <?php if ($cita['estado'] === 'activa'): ?>
                        <span class="estado-activa">Activa</span>
                    <?php else: ?>
                        <span class="estado-cancelada">Cancelada</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($cita['estado'] === 'activa'): ?>
                        <form class="formulario-en-linea" method="POST" action="<?php echo BASE_URL; ?>citas/cancelar.php">
                            <input type="hidden" name="cita_id" value="<?php echo $cita['id']; ?>">
                            <button type="submit" class="boton-peligro" data-confirmar="¿Cancelar esta cita?">Cancelar</button>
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
<!-- FIN LISTADO DE CITAS -->
