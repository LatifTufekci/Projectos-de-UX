<?php
// ================================================================
// INICIO REPOSITORIO DE LIBROS (CRUD principal)
// ================================================================
class LibroRepositorio {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Listar todos los libros
    public function listarTodos() {
        $stmt = $this->pdo->query('SELECT * FROM libros ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    // Listar solo los libros disponibles
    public function listarDisponibles() {
        $stmt = $this->pdo->query('SELECT * FROM libros WHERE disponible = 1 ORDER BY titulo');
        return $stmt->fetchAll();
    }

    // Buscar un libro por su id
    public function buscarPorId($id) {
        $stmt = $this->pdo->prepare('SELECT * FROM libros WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Crear un libro nuevo (siempre nace disponible)
    public function crear($titulo, $autor, $anio) {
        $sql = 'INSERT INTO libros (titulo, autor, anio, disponible) VALUES (?, ?, ?, 1)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$titulo, $autor, $anio]);
    }

    // Actualizar un libro existente
    public function actualizar($id, $titulo, $autor, $anio) {
        $sql = 'UPDATE libros SET titulo = ?, autor = ?, anio = ? WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$titulo, $autor, $anio, $id]);
    }

    // Eliminar un libro
    public function eliminar($id) {
        $stmt = $this->pdo->prepare('DELETE FROM libros WHERE id = ?');
        return $stmt->execute([$id]);
    }

    // Cambiar la disponibilidad de un libro (1 = disponible, 0 = prestado)
    public function cambiarDisponibilidad($id, $disponible) {
        $stmt = $this->pdo->prepare('UPDATE libros SET disponible = ? WHERE id = ?');
        return $stmt->execute([$disponible, $id]);
    }

    // Contar cuantos libros hay (para el panel)
    public function contar() {
        $stmt = $this->pdo->query('SELECT COUNT(*) AS total FROM libros');
        $fila = $stmt->fetch();
        return $fila['total'];
    }
}
// ================================================================
// FIN REPOSITORIO DE LIBROS
// ================================================================
