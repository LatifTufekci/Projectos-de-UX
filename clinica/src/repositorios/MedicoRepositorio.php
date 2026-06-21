<?php
// ================================================================
// INICIO REPOSITORIO DE MEDICOS (CRUD principal)
// ================================================================
class MedicoRepositorio {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Listar todos los medicos
    public function listarTodos() {
        $stmt = $this->pdo->query('SELECT * FROM medicos ORDER BY nombre');
        return $stmt->fetchAll();
    }

    // Buscar un medico por su id
    public function buscarPorId($id) {
        $stmt = $this->pdo->prepare('SELECT * FROM medicos WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Crear un medico nuevo
    public function crear($nombre, $especialidad, $consulta) {
        $sql = 'INSERT INTO medicos (nombre, especialidad, consulta) VALUES (?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nombre, $especialidad, $consulta]);
    }

    // Actualizar un medico existente
    public function actualizar($id, $nombre, $especialidad, $consulta) {
        $sql = 'UPDATE medicos SET nombre = ?, especialidad = ?, consulta = ? WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nombre, $especialidad, $consulta, $id]);
    }

    // Eliminar un medico
    public function eliminar($id) {
        $stmt = $this->pdo->prepare('DELETE FROM medicos WHERE id = ?');
        return $stmt->execute([$id]);
    }

    // Contar cuantos medicos hay (para el panel)
    public function contar() {
        $stmt = $this->pdo->query('SELECT COUNT(*) AS total FROM medicos');
        $fila = $stmt->fetch();
        return $fila['total'];
    }
}
// ================================================================
// FIN REPOSITORIO DE MEDICOS
// ================================================================
