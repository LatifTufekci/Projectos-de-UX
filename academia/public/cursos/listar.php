<?php
// ================================================================
// INICIO LISTADO DE CURSOS (CRUD principal)
// ================================================================
$titulo_pagina = 'Cursos - Academia';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/CursoRepositorio.php';

$cursoRepo = new CursoRepositorio($pdo);
$cursos = $cursoRepo->listarTodos();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Gestion de cursos</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<a class="boton-principal" href="<?php echo BASE_URL; ?>cursos/crear.php">+ Nuevo curso</a>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Horas</th>
            <th>Precio</th>
            <th>Plazas</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($cursos) === 0): ?>
            <tr><td colspan="5">No hay cursos todavia.</td></tr>
        <?php else: ?>
            <?php foreach ($cursos as $curso): ?>
            <tr>
                <td><?php echo htmlspecialchars($curso['nombre']); ?></td>
                <td><?php echo (int)$curso['horas']; ?> h</td>
                <td><?php echo number_format($curso['precio'], 2); ?> &euro;</td>
                <td><?php echo (int)$curso['plazas']; ?></td>
                <td>
                    <a class="boton-secundario" href="<?php echo BASE_URL; ?>cursos/editar.php?id=<?php echo $curso['id']; ?>">Editar</a>
                    <a class="boton-peligro" href="<?php echo BASE_URL; ?>cursos/eliminar.php?id=<?php echo $curso['id']; ?>" data-confirmar="¿Seguro que quieres eliminar este curso?">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN LISTADO DE CURSOS -->
