<?php
// ================================================================
// INICIO REPOSITORIO DE RESERVAS (funcionalidad secundaria)
// ================================================================
class ReservaRepositorio {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // REGLA: comprobar si el usuario ya tiene una reserva ACTIVA en esa actividad
    public function existeReservaActiva($usuarioId, $actividadId) {
        $sql = 'SELECT id FROM reservas
                WHERE usuario_id = ? AND actividad_id = ? AND estado = "activa"';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId, $actividadId]);
        return $stmt->fetch() ? true : false;
    }

    // Crear una reserva
    public function crear($usuarioId, $actividadId) {
        $sql = 'INSERT INTO reservas (usuario_id, actividad_id, fecha_reserva, estado)
                VALUES (?, ?, CURDATE(), "activa")';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$usuarioId, $actividadId]);
    }

    // Cancelar una reserva (solo si pertenece al usuario)
    public function cancelar($reservaId, $usuarioId) {
        $sql = 'UPDATE reservas SET estado = "cancelada"
                WHERE id = ? AND usuario_id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$reservaId, $usuarioId]);
    }

    // Listar las reservas de un usuario junto con los datos de la actividad
    public function listarPorUsuario($usuarioId) {
        $sql = 'SELECT r.id, r.fecha_reserva, r.estado,
                       a.nombre, a.dia, a.hora
                FROM reservas r
                INNER JOIN actividades a ON a.id = r.actividad_id
                WHERE r.usuario_id = ?
                ORDER BY r.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }

    // Contar reservas activas del usuario (para el panel)
    public function contarActivasDeUsuario($usuarioId) {
        $sql = 'SELECT COUNT(*) AS total FROM reservas
                WHERE usuario_id = ? AND estado = "activa"';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId]);
        $fila = $stmt->fetch();
        return $fila['total'];
    }
}
// ================================================================
// FIN REPOSITORIO DE RESERVAS
// ================================================================
