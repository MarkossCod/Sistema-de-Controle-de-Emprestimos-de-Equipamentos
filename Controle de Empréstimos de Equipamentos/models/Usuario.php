<?php
class Usuario {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        $sql = "INSERT INTO usuarios (nome, email, telefone, tipo) VALUES (?, ?, ?, ?)";
        return $this->conn->prepare($sql)->execute($data);
    }

    public function read() {
        return $this->conn->query("SELECT * FROM usuarios");
    }
}
?>