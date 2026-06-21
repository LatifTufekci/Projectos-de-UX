<?php
// ================================================================
// INICIO REPOSITORIO DE INSCRIPCIONES (funcionalidad secundaria)
// ================================================================
class InscripcionRepositorio {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Comprobar si el usuario ya tiene una inscripcion ACTIVA en ese curso
    public function existeInscripcionActiva($usuarioId, $cursoId) {
        $sql = 'SELECT id FROM inscripciones
                WHERE usuario_id = ? AND curso_id = ? AND estado = "activa"';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId, $cursoId]);
        return $stmt->fetch() ? true : false;
    }

    // Crear una inscripcion
    public function crear($usuarioId, $cursoId) {
        $sql = 'INSERT INTO inscripciones (usuario_id, curso_id, fecha_inscripcion, estado)
                VALUES (?, ?, CURDATE(), "activa")';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$usuarioId, $cursoId]);
    }

    // Cancelar una inscripcion (solo si pertenece al usuario)
    public function cancelar($inscripcionId, $usuarioId) {
        $sql = 'UPDATE inscripciones SET estado = "cancelada"
                WHERE id = ? AND usuario_id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$inscripcionId, $usuarioId]);
    }

    // Listar las inscripciones de un usuario junto con los datos del curso
    public function listarPorUsuario($usuarioId) {
        $sql = 'SELECT i.id, i.fecha_inscripcion, i.estado,
                       c.nombre, c.horas, c.precio
                FROM inscripciones i
                INNER JOIN cursos c ON c.id = i.curso_id
                WHERE i.usuario_id = ?
                ORDER BY i.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }

    // Contar inscripciones activas del usuario (para el panel)
    public function contarActivasDeUsuario($usuarioId) {
        $sql = 'SELECT COUNT(*) AS total FROM inscripciones
                WHERE usuario_id = ? AND estado = "activa"';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId]);
        $fila = $stmt->fetch();
        return $fila['total'];
    }
}
// ================================================================
// FIN REPOSITORIO DE INSCRIPCIONES
// ================================================================
