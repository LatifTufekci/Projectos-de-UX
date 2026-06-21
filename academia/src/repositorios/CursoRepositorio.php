<?php
// ================================================================
// INICIO REPOSITORIO DE CURSOS (CRUD principal)
// ================================================================
class CursoRepositorio {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Listar todos los cursos
    public function listarTodos() {
        $stmt = $this->pdo->query('SELECT * FROM cursos ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    // Buscar un curso por su id
    public function buscarPorId($id) {
        $stmt = $this->pdo->prepare('SELECT * FROM cursos WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Crear un curso nuevo
    public function crear($nombre, $descripcion, $horas, $precio, $plazas) {
        $sql = 'INSERT INTO cursos (nombre, descripcion, horas, precio, plazas)
                VALUES (?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nombre, $descripcion, $horas, $precio, $plazas]);
    }

    // Actualizar un curso existente
    public function actualizar($id, $nombre, $descripcion, $horas, $precio, $plazas) {
        $sql = 'UPDATE cursos
                SET nombre = ?, descripcion = ?, horas = ?, precio = ?, plazas = ?
                WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nombre, $descripcion, $horas, $precio, $plazas, $id]);
    }

    // Eliminar un curso
    public function eliminar($id) {
        $stmt = $this->pdo->prepare('DELETE FROM cursos WHERE id = ?');
        return $stmt->execute([$id]);
    }

    // Contar cuantos cursos hay (para el panel)
    public function contar() {
        $stmt = $this->pdo->query('SELECT COUNT(*) AS total FROM cursos');
        $fila = $stmt->fetch();
        return $fila['total'];
    }
}
// ================================================================
// FIN REPOSITORIO DE CURSOS
// ================================================================
