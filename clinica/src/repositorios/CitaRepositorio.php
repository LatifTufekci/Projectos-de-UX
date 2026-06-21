<?php
// ================================================================
// INICIO REPOSITORIO DE CITAS (funcionalidad secundaria)
// ================================================================
class CitaRepositorio {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // REGLA: comprobar si el medico ya tiene una cita ACTIVA en esa fecha y hora
    public function existeCitaEnFranja($medicoId, $fecha, $hora) {
        $sql = 'SELECT id FROM citas
                WHERE medico_id = ? AND fecha = ? AND hora = ? AND estado = "activa"';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$medicoId, $fecha, $hora]);
        return $stmt->fetch() ? true : false;
    }

    // Crear una cita
    public function crear($usuarioId, $medicoId, $fecha, $hora) {
        $sql = 'INSERT INTO citas (usuario_id, medico_id, fecha, hora, estado)
                VALUES (?, ?, ?, ?, "activa")';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$usuarioId, $medicoId, $fecha, $hora]);
    }

    // Cancelar una cita (solo si pertenece al usuario)
    public function cancelar($citaId, $usuarioId) {
        $sql = 'UPDATE citas SET estado = "cancelada"
                WHERE id = ? AND usuario_id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$citaId, $usuarioId]);
    }

    // Listar las citas de un usuario junto con los datos del medico
    public function listarPorUsuario($usuarioId) {
        $sql = 'SELECT c.id, c.fecha, c.hora, c.estado,
                       m.nombre, m.especialidad
                FROM citas c
                INNER JOIN medicos m ON m.id = c.medico_id
                WHERE c.usuario_id = ?
                ORDER BY c.fecha DESC, c.hora DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }

    // Contar citas activas del usuario (para el panel)
    public function contarActivasDeUsuario($usuarioId) {
        $sql = 'SELECT COUNT(*) AS total FROM citas
                WHERE usuario_id = ? AND estado = "activa"';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId]);
        $fila = $stmt->fetch();
        return $fila['total'];
    }
}
// ================================================================
// FIN REPOSITORIO DE CITAS
// ================================================================
