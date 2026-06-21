<?php
// ================================================================
// INICIO REPOSITORIO DE RESERVAS (funcionalidad secundaria)
// ================================================================
class ReservaRepositorio {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // REGLA: comprobar si la mesa ya esta reservada (activa) en esa fecha y hora
    public function existeReservaEnFranja($mesaId, $fecha, $hora) {
        $sql = 'SELECT id FROM reservas
                WHERE mesa_id = ? AND fecha = ? AND hora = ? AND estado = "activa"';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$mesaId, $fecha, $hora]);
        return $stmt->fetch() ? true : false;
    }

    // Crear una reserva
    public function crear($usuarioId, $mesaId, $fecha, $hora) {
        $sql = 'INSERT INTO reservas (usuario_id, mesa_id, fecha, hora, estado)
                VALUES (?, ?, ?, ?, "activa")';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$usuarioId, $mesaId, $fecha, $hora]);
    }

    // Cancelar una reserva (solo si pertenece al usuario)
    public function cancelar($reservaId, $usuarioId) {
        $sql = 'UPDATE reservas SET estado = "cancelada"
                WHERE id = ? AND usuario_id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$reservaId, $usuarioId]);
    }

    // Listar las reservas de un usuario junto con los datos de la mesa
    public function listarPorUsuario($usuarioId) {
        $sql = 'SELECT r.id, r.fecha, r.hora, r.estado,
                       m.numero, m.capacidad, m.ubicacion
                FROM reservas r
                INNER JOIN mesas m ON m.id = r.mesa_id
                WHERE r.usuario_id = ?
                ORDER BY r.fecha DESC, r.hora DESC';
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
