<?php
// ================================================================
// INICIO PAGINA DE INICIO DE SESION
// ================================================================
$titulo_pagina = 'Iniciar sesion - Restaurante';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="caja-login">
    <h1>Iniciar sesion</h1>

    <?php require_once __DIR__ . '/../includes/mensajes.php'; ?>

    <form class="formulario-login" action="<?php echo URL_SRC; ?>auth/procesar_login.php" method="POST">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="boton-principal">Entrar</button>
    </form>

    <p class="texto-ayuda">¿No tienes cuenta? <a href="<?php echo BASE_URL; ?>registro.php">Registrate aqui</a></p>
    <p class="texto-ayuda">
        Admin: admin@test.com / 123456<br>
        Usuario: usuario@test.com / 123456
    </p>
    <p class="texto-ayuda"><a href="<?php echo URL_RAIZ; ?>">&larr; Volver al inicio</a></p>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<!-- FIN PAGINA DE INICIO DE SESION -->
