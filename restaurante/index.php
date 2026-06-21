<?php
// ================================================================
// INICIO PAGINA DE INICIO (LANDING) - RESTAURANTE
// Es la primera pagina que se ve al abrir el proyecto.
// ================================================================
$titulo_pagina = 'Restaurante Online - Inicio';
require_once __DIR__ . '/includes/header.php';
?>
<section class="portada">
    <h1 class="portada-titulo">Restaurante Online</h1>
    <p class="portada-texto">
        Reserva tu mesa de forma rapida. Consulta las mesas disponibles,
        elige fecha y hora y gestiona tus reservas desde tu panel privado.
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
            <h3>Nuestras mesas</h3>
            <p>Consulta las mesas, su capacidad y su ubicacion.</p>
        </div>
        <div class="tarjeta-portada">
            <h3>Reserva facil</h3>
            <p>Elige mesa, fecha y hora en unos pocos clics.</p>
        </div>
        <div class="tarjeta-portada">
            <h3>Tus reservas</h3>
            <p>Consulta y cancela tus reservas desde tu panel privado.</p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
<!-- FIN PAGINA DE INICIO (LANDING) -->
