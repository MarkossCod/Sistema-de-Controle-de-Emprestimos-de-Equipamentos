<?php
class Equipamento {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        $sql = "INSERT INTO equipamentos (nome, categoria, patrimonio, estado) VALUES (?, ?, ?, ?)";
        return $this->conn->prepare($sql)->execute($data);
    }

    public function read() {
        return $this->conn->query("SELECT * FROM equipamentos");
    }

    public function delete($id) {
        $sql = "DELETE FROM equipamentos WHERE id=?";
        return $this->conn->prepare($sql)->execute([$id]);
    }
}
?>