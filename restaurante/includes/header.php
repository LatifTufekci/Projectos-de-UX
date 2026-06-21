<?php
// ================================================================
// INICIO CABECERA COMUN
// ================================================================

// Iniciamos sesion si hace falta
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cargamos la configuracion (para usar las constantes de URL)
require_once __DIR__ . '/../config/database.php';

// Titulo de la pagina (cada pagina puede definirlo antes de incluir el header)
if (!isset($titulo_pagina)) {
    $titulo_pagina = 'Restaurante';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo_pagina); ?></title>
    <link rel="stylesheet" href="<?php echo URL_ASSETS; ?>css/estilos.css">
    <!-- El JavaScript se carga con defer (asi el HTML ya esta listo) -->
    <script src="<?php echo URL_ASSETS; ?>js/app.js" defer></script>
</head>
<body>
<div class="contenedor-principal">
<!-- FIN CABECERA COMUN -->
