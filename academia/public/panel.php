<?php
// ================================================================
// INICIO PANEL PRIVADO
// ================================================================
$titulo_pagina = 'Panel - Academia';

// Protegemos la pagina (si no hay sesion, manda al login)
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../src/repositorios/CursoRepositorio.php';
require_once __DIR__ . '/../src/repositorios/InscripcionRepositorio.php';

$cursoRepo = new CursoRepositorio($pdo);
$inscripcionRepo = new InscripcionRepositorio($pdo);

// Saber si es administrador
$esAdmin = (($_SESSION['usuario_rol'] ?? 'usuario') === 'admin');

// Datos resumen para las tarjetas
$totalCursos = $cursoRepo->contar();
$misInscripciones = $inscripcionRepo->contarActivasDeUsuario($_SESSION['usuario_id']);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
    <small>(<?php echo $esAdmin ? 'Administrador' : 'Usuario'; ?>)</small>
</h1>

<?php require_once __DIR__ . '/../includes/mensajes.php'; ?>

<div class="panel-resumen">
    <div class="tarjeta-resumen">
        <h2><?php echo $totalCursos; ?></h2>
        <p>Cursos disponibles</p>
        <?php if ($esAdmin): ?>
            <a class="boton-principal" href="<?php echo BASE_URL; ?>cursos/listar.php">Gestionar cursos</a>
        <?php else: ?>
            <a class="boton-principal" href="<?php echo BASE_URL; ?>inscripciones/listar.php">Ver e inscribirme</a>
        <?php endif; ?>
    </div>

    <div class="tarjeta-resumen">
        <h2><?php echo $misInscripciones; ?></h2>
        <p>Mis inscripciones activas</p>
        <a class="boton-principal" href="<?php echo BASE_URL; ?>inscripciones/listar.php">Ver inscripciones</a>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<!-- FIN PANEL PRIVADO -->
