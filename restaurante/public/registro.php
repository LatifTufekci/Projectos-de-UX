<?php
// ================================================================
// INICIO PAGINA DE REGISTRO
// ================================================================
$titulo_pagina = 'Registro - Restaurante';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="caja-login">
    <h1>Crear cuenta</h1>

    <?php require_once __DIR__ . '/../includes/mensajes.php'; ?>

    <form class="formulario-login" action="<?php echo URL_SRC; ?>auth/procesar_registro.php" method="POST">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="boton-principal">Registrarme</button>
    </form>

    <p class="texto-ayuda">¿Ya tienes cuenta? <a href="<?php echo BASE_URL; ?>login.php">Inicia sesion</a></p>
    <p class="texto-ayuda"><a href="<?php echo URL_RAIZ; ?>">&larr; Volver al inicio</a></p>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<!-- FIN PAGINA DE REGISTRO -->
