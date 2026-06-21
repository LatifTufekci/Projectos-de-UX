<?php
// ================================================================
// INICIO REPOSITORIO DE USUARIOS
// Aqui estan todas las consultas relacionadas con usuarios
// ================================================================
class UsuarioRepositorio {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Buscar un usuario por su email
    public function buscarPorEmail($email) {
        $sql = 'SELECT * FROM usuarios WHERE email = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    // Crear un usuario nuevo (la contraseña ya viene cifrada)
    public function crear($nombre, $email, $passwordHash) {
        $sql = 'INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nombre, $email, $passwordHash]);
    }
}
// ================================================================
// FIN REPOSITORIO DE USUARIOS
// ================================================================
