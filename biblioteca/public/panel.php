<?php
// ================================================================
// INICIO PANEL PRIVADO
// ================================================================
$titulo_pagina = 'Panel - Biblioteca';

// Protegemos la pagina (si no hay sesion, manda al login)
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../src/repositorios/LibroRepositorio.php';
require_once __DIR__ . '/../src/repositorios/PrestamoRepositorio.php';

$libroRepo = new LibroRepositorio($pdo);
$prestamoRepo = new PrestamoRepositorio($pdo);

// Saber si es administrador
$esAdmin = (($_SESSION['usuario_rol'] ?? 'usuario') === 'admin');

// Datos resumen para las tarjetas
$totalLibros = $libroRepo->contar();
$misPrestamos = $prestamoRepo->contarActivosDeUsuario($_SESSION['usuario_id']);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
    <small>(<?php echo $esAdmin ? 'Administrador' : 'Usuario'; ?>)</small>
</h1>

<?php require_once __DIR__ . '/../includes/mensajes.php'; ?>

<div class="panel-resumen">
    <div class="tarjeta-resumen">
        <h2><?php echo $totalLibros; ?></h2>
        <p>Libros en el catalogo</p>
        <?php if ($esAdmin): ?>
            <a class="boton-principal" href="<?php echo BASE_URL; ?>libros/listar.php">Gestionar libros</a>
        <?php else: ?>
            <a class="boton-principal" href="<?php echo BASE_URL; ?>prestamos/listar.php">Ver y pedir prestado</a>
        <?php endif; ?>
    </div>

    <div class="tarjeta-resumen">
        <h2><?php echo $misPrestamos; ?></h2>
        <p>Mis prestamos activos</p>
        <a class="boton-principal" href="<?php echo BASE_URL; ?>prestamos/listar.php">Ver prestamos</a>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<!-- FIN PANEL PRIVADO -->
