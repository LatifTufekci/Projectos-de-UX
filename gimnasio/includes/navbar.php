<?php
// ================================================================
// INICIO BARRA DE NAVEGACION (solo para usuarios con sesion)
// ================================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Comprobamos si el usuario es administrador
$esAdmin = (($_SESSION['usuario_rol'] ?? 'usuario') === 'admin');
?>
<nav class="barra-navegacion">
    <span class="titulo-navegacion">Gimnasio</span>

    <ul class="menu-navegacion">
        <li><a href="<?php echo BASE_URL; ?>panel.php">Panel</a></li>
        <?php if ($esAdmin): ?>
            <!-- Solo el administrador puede gestionar el contenido -->
            <li><a href="<?php echo BASE_URL; ?>actividades/listar.php">Gestionar actividades</a></li>
        <?php endif; ?>
        <li><a href="<?php echo BASE_URL; ?>reservas/listar.php">Actividades y reservas</a></li>
    </ul>

    <div class="usuario-navegacion">
        <span><?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? ''); ?>
            <small class="etiqueta-rol"><?php echo $esAdmin ? 'Admin' : 'Usuario'; ?></small>
        </span>
        <a class="enlace-salir" href="<?php echo BASE_URL; ?>logout.php">Salir</a>
    </div>
</nav>
<!-- FIN BARRA DE NAVEGACION -->
