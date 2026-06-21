<?php
// ================================================================
// INICIO PAGINA DE INICIO (LANDING) - ACADEMIA
// Es la primera pagina que se ve al abrir el proyecto.
// ================================================================
$titulo_pagina = 'Academia Online - Inicio';
require_once __DIR__ . '/includes/header.php';
?>
<section class="portada">
    <h1 class="portada-titulo">Academia Online</h1>
    <p class="portada-texto">
        Aprende a tu ritmo. Consulta nuestro catalogo de cursos,
        inscribete en los que te interesen y gestiona tus inscripciones
        desde tu panel privado.
    </p>

    <div class="portada-acciones">
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a class="boton-principal" href="<?php echo BASE_URL; ?>panel.php">Ir a mi panel</a>
        <?php else: ?>
            <a class="boton-principal" href="<?php echo BASE_URL; ?>login.php">Iniciar sesion</a>
            <a class="boton-secundario" href="<?php echo BASE_URL; ?>registro.php">Crear cuenta</a>
        <?php endif; ?>
    </div>

    <div class="portada-tarjetas">
        <div class="tarjeta-portada">
            <h3>Catalogo de cursos</h3>
            <p>Explora todos los cursos disponibles con sus horas y precio.</p>
        </div>
        <div class="tarjeta-portada">
            <h3>Inscripcion sencilla</h3>
            <p>Inscribete con un clic y cancela cuando quieras.</p>
        </div>
        <div class="tarjeta-portada">
            <h3>Tu panel privado</h3>
            <p>Consulta tus inscripciones activas en cualquier momento.</p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
<!-- FIN PAGINA DE INICIO (LANDING) -->
