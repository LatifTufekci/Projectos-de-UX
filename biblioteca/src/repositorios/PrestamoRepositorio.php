<?php
// ================================================================
// INICIO REPOSITORIO DE PRESTAMOS (funcionalidad secundaria)
// ================================================================
class PrestamoRepositorio {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Crear un prestamo (queda en estado 'activo')
    public function crear($usuarioId, $libroId) {
        $sql = 'INSERT INTO prestamos (usuario_id, libro_id, fecha_prestamo, estado)
                VALUES (?, ?, CURDATE(), "activo")';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$usuarioId, $libroId]);
    }

    // Buscar un prestamo concreto del usuario
    public function buscarPorIdYUsuario($prestamoId, $usuarioId) {
        $sql = 'SELECT * FROM prestamos WHERE id = ? AND usuario_id = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$prestamoId, $usuarioId]);
        return $stmt->fetch();
    }

    // Marcar un prestamo como devuelto (finalizado)
    public function devolver($prestamoId, $usuarioId) {
        $sql = 'UPDATE prestamos
                SET estado = "finalizado", fecha_devolucion = CURDATE()
                WHERE id = ? AND usuario_id = ? AND estado = "activo"';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$prestamoId, $usuarioId]);
    }

    // Listar los prestamos de un usuario junto con los datos del libro
    public function listarPorUsuario($usuarioId) {
        $sql = 'SELECT p.id, p.fecha_prestamo, p.fecha_devolucion, p.estado,
                       l.titulo, l.autor
                FROM prestamos p
                INNER JOIN libros l ON l.id = p.libro_id
                WHERE p.usuario_id = ?
                ORDER BY p.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }

    // Contar prestamos activos del usuario (para el panel)
    public function contarActivosDeUsuario($usuarioId) {
        $sql = 'SELECT COUNT(*) AS total FROM prestamos
                WHERE usuario_id = ? AND estado = "activo"';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId]);
        $fila = $stmt->fetch();
        return $fila['total'];
    }
}
// ================================================================
// FIN REPOSITORIO DE PRESTAMOS
// ================================================================
