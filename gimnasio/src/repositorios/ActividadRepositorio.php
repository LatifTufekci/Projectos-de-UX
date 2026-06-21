<?php
// ================================================================
// INICIO REPOSITORIO DE ACTIVIDADES (CRUD principal)
// ================================================================
class ActividadRepositorio {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Listar todas las actividades
    public function listarTodos() {
        $stmt = $this->pdo->query('SELECT * FROM actividades ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    // Buscar una actividad por su id
    public function buscarPorId($id) {
        $stmt = $this->pdo->prepare('SELECT * FROM actividades WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Crear una actividad nueva
    public function crear($nombre, $descripcion, $dia, $hora, $plazas) {
        $sql = 'INSERT INTO actividades (nombre, descripcion, dia, hora, plazas)
                VALUES (?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nombre, $descripcion, $dia, $hora, $plazas]);
    }

    // Actualizar una actividad existente
    public function actualizar($id, $nombre, $descripcion, $dia, $hora, $plazas) {
        $sql = 'UPDATE actividades
                SET nombre = ?, descripcion = ?, dia = ?, hora = ?, plazas = ?
                WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nombre, $descripcion, $dia, $hora, $plazas, $id]);
    }

    // Eliminar una actividad
    public function eliminar($id) {
        $stmt = $this->pdo->prepare('DELETE FROM actividades WHERE id = ?');
        return $stmt->execute([$id]);
    }

    // Contar cuantas actividades hay (para el panel)
    public function contar() {
        $stmt = $this->pdo->query('SELECT COUNT(*) AS total FROM actividades');
        $fila = $stmt->fetch();
        return $fila['total'];
    }
}
// ================================================================
// FIN REPOSITORIO DE ACTIVIDADES
// ================================================================
