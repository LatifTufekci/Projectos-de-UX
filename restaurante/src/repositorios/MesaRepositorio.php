<?php
// ================================================================
// INICIO REPOSITORIO DE MESAS (CRUD principal)
// ================================================================
class MesaRepositorio {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Listar todas las mesas
    public function listarTodos() {
        $stmt = $this->pdo->query('SELECT * FROM mesas ORDER BY numero');
        return $stmt->fetchAll();
    }

    // Buscar una mesa por su id
    public function buscarPorId($id) {
        $stmt = $this->pdo->prepare('SELECT * FROM mesas WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Crear una mesa nueva
    public function crear($numero, $capacidad, $ubicacion) {
        $sql = 'INSERT INTO mesas (numero, capacidad, ubicacion) VALUES (?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$numero, $capacidad, $ubicacion]);
    }

    // Actualizar una mesa existente
    public function actualizar($id, $numero, $capacidad, $ubicacion) {
        $sql = 'UPDATE mesas SET numero = ?, capacidad = ?, ubicacion = ? WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$numero, $capacidad, $ubicacion, $id]);
    }

    // Eliminar una mesa
    public function eliminar($id) {
        $stmt = $this->pdo->prepare('DELETE FROM mesas WHERE id = ?');
        return $stmt->execute([$id]);
    }

    // Contar cuantas mesas hay (para el panel)
    public function contar() {
        $stmt = $this->pdo->query('SELECT COUNT(*) AS total FROM mesas');
        $fila = $stmt->fetch();
        return $fila['total'];
    }
}
// ================================================================
// FIN REPOSITORIO DE MESAS
// ================================================================
