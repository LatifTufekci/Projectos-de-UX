<?php
// ================================================================
// INICIO PROCESAR INICIO DE SESION
// ================================================================
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../repositorios/UsuarioRepositorio.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validacion basica
if ($email === '' || $password === '') {
    $_SESSION['mensaje_error'] = 'Introduce el email y la contraseña.';
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$repositorio = new UsuarioRepositorio($pdo);
$usuario = $repositorio->buscarPorEmail($email);

// Comprobamos el usuario y verificamos la contraseña cifrada
if ($usuario && password_verify($password, $usuario['password'])) {
    // Guardamos los datos en la sesion (incluido el rol)
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];
    $_SESSION['usuario_rol'] = $usuario['rol'];
    header('Location: ' . BASE_URL . 'panel.php');
    exit;
} else {
    $_SESSION['mensaje_error'] = 'Email o contraseña incorrectos.';
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}
// ================================================================
// FIN PROCESAR INICIO DE SESION
// ================================================================
