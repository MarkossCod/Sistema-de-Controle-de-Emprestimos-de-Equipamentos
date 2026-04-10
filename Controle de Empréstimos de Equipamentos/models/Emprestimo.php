<?php
class Emprestimo {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($usuario, $equipamento, $dataEmp, $dataPrev) {
        // Verifica disponibilidade
        $check = $this->conn->prepare("SELECT * FROM emprestimos WHERE equipamento_id=? AND status='emprestado'");
        $check->execute([$equipamento]);

        if($check->rowCount() > 0) {
            return "Equipamento indisponível";
        }

        $sql = "INSERT INTO emprestimos (usuario_id, equipamento_id, data_emprestimo, data_prevista, status) VALUES (?, ?, ?, ?, 'emprestado')";
        $this->conn->prepare($sql)->execute([$usuario, $equipamento, $dataEmp, $dataPrev]);

        return "Sucesso";
    }

    public function devolver($id) {
        $sql = "UPDATE emprestimos SET status='devolvido', data_devolucao=NOW() WHERE id=?";
        return $this->conn->prepare($sql)->execute([$id]);
    }

    public function read() {
        return $this->conn->query("SELECT e.*, u.nome as usuario, eq.nome as equipamento FROM emprestimos e
        JOIN usuarios u ON e.usuario_id = u.id
        JOIN equipamentos eq ON e.equipamento_id = eq.id");
    }
}
?>