<?php
// ================================================================
// INICIO PAGINA DE INICIO (LANDING) - GIMNASIO
// Es la primera pagina que se ve al abrir el proyecto.
// ================================================================
$titulo_pagina = 'Gimnasio Online - Inicio';
require_once __DIR__ . '/includes/header.php';
?>
<section class="portada">
    <h1 class="portada-titulo">Gimnasio Online</h1>
    <p class="portada-texto">
        Apuntate a nuestras clases. Consulta el horario de actividades,
        reserva tu plaza y gestiona tus reservas desde tu panel privado.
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
            <h3>Nuestras actividades</h3>
            <p>Consulta el horario, el dia y las plazas de cada clase.</p>
        </div>
        <div class="tarjeta-portada">
            <h3>Reserva tu plaza</h3>
            <p>Reserva la actividad que quieras con un solo clic.</p>
        </div>
        <div class="tarjeta-portada">
            <h3>Tus reservas</h3>
            <p>Consulta y cancela tus reservas desde tu panel privado.</p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
<!-- FIN PAGINA DE INICIO (LANDING) -->
