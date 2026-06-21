<?php
// ================================================================
// INICIO PROTECCION SOLO ADMINISTRADOR
// Se incluye en las paginas que solo puede usar el admin (CRUD)
// ================================================================

// Primero exigimos que haya sesion iniciada (esto tambien trae $pdo y las URLs)
require_once __DIR__ . '/auth_guard.php';

// Si el usuario no es administrador, lo mandamos al panel con un aviso
if (($_SESSION['usuario_rol'] ?? 'usuario') !== 'admin') {
    $_SESSION['mensaje_error'] = 'No tienes permisos para acceder a esa pagina.';
    header('Location: ' . BASE_URL . 'panel.php');
    exit;
}

// ================================================================
// FIN PROTECCION SOLO ADMINISTRADOR
// ================================================================
