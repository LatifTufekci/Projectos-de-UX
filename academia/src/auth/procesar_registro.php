<?php
// ================================================================
// INICIO PROCESAR REGISTRO DE USUARIO
// ================================================================
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../repositorios/UsuarioRepositorio.php';

// Solo aceptamos el formulario por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'registro.php');
    exit;
}

// Recogemos los datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validaciones basicas
if ($nombre === '' || $email === '' || $password === '') {
    $_SESSION['mensaje_error'] = 'Todos los campos son obligatorios.';
    header('Location: ' . BASE_URL . 'registro.php');
    exit;
}
if (strlen($password) < 4) {
    $_SESSION['mensaje_error'] = 'La contraseña debe tener al menos 4 caracteres.';
    header('Location: ' . BASE_URL . 'registro.php');
    exit;
}

$repositorio = new UsuarioRepositorio($pdo);

// Comprobamos que el email no este ya registrado
if ($repositorio->buscarPorEmail($email)) {
    $_SESSION['mensaje_error'] = 'Ese email ya esta registrado.';
    header('Location: ' . BASE_URL . 'registro.php');
    exit;
}

// Ciframos la contraseña y guardamos el usuario
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$repositorio->crear($nombre, $email, $passwordHash);

$_SESSION['mensaje_exito'] = 'Cuenta creada correctamente. Ya puedes iniciar sesion.';
header('Location: ' . BASE_URL . 'login.php');
exit;
// ================================================================
// FIN PROCESAR REGISTRO DE USUARIO
// ================================================================
