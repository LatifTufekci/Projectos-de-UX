<?php
// ================================================================
// INICIO LISTADO DE MEDICOS (CRUD principal)
// ================================================================
$titulo_pagina = 'Medicos - Clinica';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/MedicoRepositorio.php';

$medicoRepo = new MedicoRepositorio($pdo);
$medicos = $medicoRepo->listarTodos();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Gestion de medicos</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<a class="boton-principal" href="<?php echo BASE_URL; ?>medicos/crear.php">+ Nuevo medico</a>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Especialidad</th>
            <th>Consulta</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($medicos) === 0): ?>
            <tr><td colspan="4">No hay medicos todavia.</td></tr>
        <?php else: ?>
            <?php foreach ($medicos as $medico): ?>
            <tr>
                <td><?php echo htmlspecialchars($medico['nombre']); ?></td>
                <td><?php echo htmlspecialchars($medico['especialidad']); ?></td>
                <td><?php echo htmlspecialchars($medico['consulta']); ?></td>
                <td>
                    <a class="boton-secundario" href="<?php echo BASE_URL; ?>medicos/editar.php?id=<?php echo $medico['id']; ?>">Editar</a>
                    <a class="boton-peligro" href="<?php echo BASE_URL; ?>medicos/eliminar.php?id=<?php echo $medico['id']; ?>" data-confirmar="¿Seguro que quieres eliminar este medico?">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN LISTADO DE MEDICOS -->
