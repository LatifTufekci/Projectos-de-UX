<?php
// ================================================================
// INICIO PAGINA DE INICIO (LANDING) - CLINICA
// Es la primera pagina que se ve al abrir el proyecto.
// ================================================================
$titulo_pagina = 'Clinica Online - Inicio';
require_once __DIR__ . '/includes/header.php';
?>
<section class="portada">
    <h1 class="portada-titulo">Clinica Online</h1>
    <p class="portada-texto">
        Consulta nuestro cuadro medico, pide cita con el especialista que
        necesites y gestiona tus citas medicas desde tu panel privado.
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
            <h3>Cuadro medico</h3>
            <p>Consulta los medicos disponibles y sus especialidades.</p>
        </div>
        <div class="tarjeta-portada">
            <h3>Pide tu cita</h3>
            <p>Elige medico, fecha y hora en unos pocos clics.</p>
        </div>
        <div class="tarjeta-portada">
            <h3>Tus citas</h3>
            <p>Consulta y cancela tus citas desde tu panel privado.</p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
<!-- FIN PAGINA DE INICIO (LANDING) -->
