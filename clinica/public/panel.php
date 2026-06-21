<?php
// ================================================================
// INICIO PANEL PRIVADO
// ================================================================
$titulo_pagina = 'Panel - Clinica';

// Protegemos la pagina (si no hay sesion, manda al login)
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../src/repositorios/MedicoRepositorio.php';
require_once __DIR__ . '/../src/repositorios/CitaRepositorio.php';

$medicoRepo = new MedicoRepositorio($pdo);
$citaRepo = new CitaRepositorio($pdo);

// Saber si es administrador
$esAdmin = (($_SESSION['usuario_rol'] ?? 'usuario') === 'admin');

// Datos resumen para las tarjetas
$totalMedicos = $medicoRepo->contar();
$misCitas = $citaRepo->contarActivasDeUsuario($_SESSION['usuario_id']);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
    <small>(<?php echo $esAdmin ? 'Administrador' : 'Usuario'; ?>)</small>
</h1>

<?php require_once __DIR__ . '/../includes/mensajes.php'; ?>

<div class="panel-resumen">
    <div class="tarjeta-resumen">
        <h2><?php echo $totalMedicos; ?></h2>
        <p>Medicos disponibles</p>
        <?php if ($esAdmin): ?>
            <a class="boton-principal" href="<?php echo BASE_URL; ?>medicos/listar.php">Gestionar medicos</a>
        <?php else: ?>
            <a class="boton-principal" href="<?php echo BASE_URL; ?>citas/listar.php">Pedir cita</a>
        <?php endif; ?>
    </div>

    <div class="tarjeta-resumen">
        <h2><?php echo $misCitas; ?></h2>
        <p>Mis citas activas</p>
        <a class="boton-principal" href="<?php echo BASE_URL; ?>citas/listar.php">Ver citas</a>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<!-- FIN PANEL PRIVADO -->
