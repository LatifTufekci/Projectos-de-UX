<?php
// ================================================================
// INICIO LISTADO DE LIBROS (CRUD principal)
// ================================================================
$titulo_pagina = 'Libros - Biblioteca';
require_once __DIR__ . '/../../includes/admin_guard.php';
require_once __DIR__ . '/../../src/repositorios/LibroRepositorio.php';

$libroRepo = new LibroRepositorio($pdo);
$libros = $libroRepo->listarTodos();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Gestion de libros</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<a class="boton-principal" href="<?php echo BASE_URL; ?>libros/crear.php">+ Nuevo libro</a>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>Titulo</th>
            <th>Autor</th>
            <th>Anio</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($libros) === 0): ?>
            <tr><td colspan="5">No hay libros todavia.</td></tr>
        <?php else: ?>
            <?php foreach ($libros as $libro): ?>
            <tr>
                <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                <td><?php echo htmlspecialchars($libro['autor']); ?></td>
                <td><?php echo (int)$libro['anio']; ?></td>
                <td>
                    <?php if ($libro['disponible'] == 1): ?>
                        <span class="estado-activa">Disponible</span>
                    <?php else: ?>
                        <span class="estado-cancelada">Prestado</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a class="boton-secundario" href="<?php echo BASE_URL; ?>libros/editar.php?id=<?php echo $libro['id']; ?>">Editar</a>
                    <a class="boton-peligro" href="<?php echo BASE_URL; ?>libros/eliminar.php?id=<?php echo $libro['id']; ?>" data-confirmar="¿Seguro que quieres eliminar este libro?">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN LISTADO DE LIBROS -->
