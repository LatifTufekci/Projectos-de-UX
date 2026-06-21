<?php
// ================================================================
// INICIO PAGINA DE INICIO (LANDING) - BIBLIOTECA
// Es la primera pagina que se ve al abrir el proyecto.
// ================================================================
$titulo_pagina = 'Biblioteca Online - Inicio';
require_once __DIR__ . '/includes/header.php';
?>
<section class="portada">
    <h1 class="portada-titulo">Biblioteca Online</h1>
    <p class="portada-texto">
        Descubre nuestro catalogo de libros, pide prestados los que esten
        disponibles y consulta tus prestamos activos y devueltos desde tu
        panel privado.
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
            <h3>Catalogo de libros</h3>
            <p>Consulta todos los libros con su autor y disponibilidad.</p>
        </div>
        <div class="tarjeta-portada">
            <h3>Prestamos faciles</h3>
            <p>Pide prestado un libro disponible y devuelvelo cuando quieras.</p>
        </div>
        <div class="tarjeta-portada">
            <h3>Tu historial</h3>
            <p>Revisa tus prestamos activos y finalizados en tu panel.</p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
<!-- FIN PAGINA DE INICIO (LANDING) -->
