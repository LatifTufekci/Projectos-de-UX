<?php
// ================================================================
// INICIO LISTADO DE PRESTAMOS (funcionalidad secundaria)
// ================================================================
$titulo_pagina = 'Prestamos - Biblioteca';
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/LibroRepositorio.php';
require_once __DIR__ . '/../../src/repositorios/PrestamoRepositorio.php';

$libroRepo = new LibroRepositorio($pdo);
$prestamoRepo = new PrestamoRepositorio($pdo);

$librosDisponibles = $libroRepo->listarDisponibles();
$misPrestamos = $prestamoRepo->listarPorUsuario($_SESSION['usuario_id']);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Libros disponibles</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<!-- Tabla de libros disponibles para pedir prestado -->
<table class="tabla-datos">
    <thead>
        <tr><th>Titulo</th><th>Autor</th><th>Anio</th><th>Accion</th></tr>
    </thead>
    <tbody>
        <?php if (count($librosDisponibles) === 0): ?>
            <tr><td colspan="4">Ahora mismo no hay libros disponibles.</td></tr>
        <?php else: ?>
            <?php foreach ($librosDisponibles as $libro): ?>
            <tr>
                <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                <td><?php echo htmlspecialchars($libro['autor']); ?></td>
                <td><?php echo (int)$libro['anio']; ?></td>
                <td>
                    <form class="formulario-en-linea" method="POST" action="<?php echo BASE_URL; ?>prestamos/prestar.php">
                        <input type="hidden" name="libro_id" value="<?php echo $libro['id']; ?>">
                        <button type="submit" class="boton-principal">Pedir prestado</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<h2>Mis prestamos</h2>

<!-- Tabla con los prestamos del usuario (activos y finalizados) -->
<table class="tabla-datos">
    <thead>
        <tr><th>Libro</th><th>Fecha prestamo</th><th>Fecha devolucion</th><th>Estado</th><th>Accion</th></tr>
    </thead>
    <tbody>
        <?php if (count($misPrestamos) === 0): ?>
            <tr><td colspan="5">Todavia no has pedido ningun prestamo.</td></tr>
        <?php else: ?>
            <?php foreach ($misPrestamos as $prestamo): ?>
            <tr>
                <td><?php echo htmlspecialchars($prestamo['titulo']); ?></td>
                <td><?php echo htmlspecialchars($prestamo['fecha_prestamo']); ?></td>
                <td><?php echo $prestamo['fecha_devolucion'] ? htmlspecialchars($prestamo['fecha_devolucion']) : '-'; ?></td>
                <td>
                    <?php if ($prestamo['estado'] === 'activo'): ?>
                        <span class="estado-activa">Activo</span>
                    <?php else: ?>
                        <span class="estado-cancelada">Finalizado</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($prestamo['estado'] === 'activo'): ?>
                        <form class="formulario-en-linea" method="POST" action="<?php echo BASE_URL; ?>prestamos/devolver.php">
                            <input type="hidden" name="prestamo_id" value="<?php echo $prestamo['id']; ?>">
                            <button type="submit" class="boton-secundario" data-confirmar="¿Devolver este libro?">Devolver</button>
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
<!-- FIN LISTADO DE PRESTAMOS -->
