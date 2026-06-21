<?php
// ================================================================
// INICIO MENSAJES DE EXITO Y ERROR
// Muestra los mensajes guardados en la sesion y luego los borra
// ================================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mensaje de exito
if (isset($_SESSION['mensaje_exito'])) {
    echo '<p class="mensaje-exito">' . htmlspecialchars($_SESSION['mensaje_exito']) . '</p>';
    unset($_SESSION['mensaje_exito']);
}

// Mensaje de error
if (isset($_SESSION['mensaje_error'])) {
    echo '<p class="mensaje-error">' . htmlspecialchars($_SESSION['mensaje_error']) . '</p>';
    unset($_SESSION['mensaje_error']);
}
// ================================================================
// FIN MENSAJES DE EXITO Y ERROR
// ================================================================
