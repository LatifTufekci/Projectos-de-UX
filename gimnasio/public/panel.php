<?php
// ================================================================
// INICIO PANEL PRIVADO
// ================================================================
$titulo_pagina = 'Panel - Gimnasio';

// Protegemos la pagina (si no hay sesion, manda al login)
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../src/repositorios/ActividadRepositorio.php';
require_once __DIR__ . '/../src/repositorios/ReservaRepositorio.php';

$actividadRepo = new ActividadRepositorio($pdo);
$reservaRepo = new ReservaRepositorio($pdo);

// Saber si es administrador
$esAdmin = (($_SESSION['usuario_rol'] ?? 'usuario') === 'admin');

// Datos resumen para las tarjetas
$totalActividades = $actividadRepo->contar();
$misReservas = $reservaRepo->contarActivasDeUsuario($_SESSION['usuario_id']);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
    <small>(<?php echo $esAdmin ? 'Administrador' : 'Usuario'; ?>)</small>
</h1>

<?php require_once __DIR__ . '/../includes/mensajes.php'; ?>

<div class="panel-resumen">
    <div class="tarjeta-resumen">
        <h2><?php echo $totalActividades; ?></h2>
        <p>Actividades disponibles</p>
        <?php if ($esAdmin): ?>
            <a class="boton-principal" href="<?php echo BASE_URL; ?>actividades/listar.php">Gestionar actividades</a>
        <?php else: ?>
            <a class="boton-principal" href="<?php echo BASE_URL; ?>reservas/listar.php">Ver y reservar</a>
        <?php endif; ?>
    </div>

    <div class="tarjeta-resumen">
        <h2><?php echo $misReservas; ?></h2>
        <p>Mis reservas activas</p>
        <a class="boton-principal" href="<?php echo BASE_URL; ?>reservas/listar.php">Ver reservas</a>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<!-- FIN PANEL PRIVADO -->
