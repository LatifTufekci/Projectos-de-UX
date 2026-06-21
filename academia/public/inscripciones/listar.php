<?php
// ================================================================
// INICIO LISTADO DE INSCRIPCIONES (funcionalidad secundaria)
// ================================================================
$titulo_pagina = 'Mis inscripciones - Academia';
require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../src/repositorios/CursoRepositorio.php';
require_once __DIR__ . '/../../src/repositorios/InscripcionRepositorio.php';

$cursoRepo = new CursoRepositorio($pdo);
$inscripcionRepo = new InscripcionRepositorio($pdo);

$cursos = $cursoRepo->listarTodos();
$misInscripciones = $inscripcionRepo->listarPorUsuario($_SESSION['usuario_id']);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<h1>Cursos disponibles</h1>

<?php require_once __DIR__ . '/../../includes/mensajes.php'; ?>

<!-- Tabla de cursos disponibles para inscribirse -->
<table class="tabla-datos">
    <thead>
        <tr><th>Curso</th><th>Horas</th><th>Precio</th><th>Accion</th></tr>
    </thead>
    <tbody>
        <?php foreach ($cursos as $curso): ?>
        <tr>
            <td><?php echo htmlspecialchars($curso['nombre']); ?></td>
            <td><?php echo (int)$curso['horas']; ?> h</td>
            <td><?php echo number_format($curso['precio'], 2); ?> &euro;</td>
            <td>
                <?php if ($inscripcionRepo->existeInscripcionActiva($_SESSION['usuario_id'], $curso['id'])): ?>
                    <span class="etiqueta-inscrito">Ya inscrito</span>
                <?php else: ?>
                    <form class="formulario-en-linea" method="POST" action="<?php echo BASE_URL; ?>inscripciones/inscribir.php">
                        <input type="hidden" name="curso_id" value="<?php echo $curso['id']; ?>">
                        <button type="submit" class="boton-principal">Inscribirme</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Mis inscripciones</h2>

<!-- Tabla con las inscripciones del usuario -->
<table class="tabla-datos">
    <thead>
        <tr><th>Curso</th><th>Fecha</th><th>Estado</th><th>Accion</th></tr>
    </thead>
    <tbody>
        <?php if (count($misInscripciones) === 0): ?>
            <tr><td colspan="4">Todavia no te has inscrito a ningun curso.</td></tr>
        <?php else: ?>
            <?php foreach ($misInscripciones as $ins): ?>
            <tr>
                <td><?php echo htmlspecialchars($ins['nombre']); ?></td>
                <td><?php echo htmlspecialchars($ins['fecha_inscripcion']); ?></td>
                <td>
                    <?php if ($ins['estado'] === 'activa'): ?>
                        <span class="estado-activa">Activa</span>
                    <?php else: ?>
                        <span class="estado-cancelada">Cancelada</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($ins['estado'] === 'activa'): ?>
                        <form class="formulario-en-linea" method="POST" action="<?php echo BASE_URL; ?>inscripciones/cancelar.php">
                            <input type="hidden" name="inscripcion_id" value="<?php echo $ins['id']; ?>">
                            <button type="submit" class="boton-peligro" data-confirmar="¿Cancelar esta inscripcion?">Cancelar</button>
                        </form>
                    <?php else: ?>
                        <span>-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<!-- FIN LISTADO DE INSCRIPCIONES -->
