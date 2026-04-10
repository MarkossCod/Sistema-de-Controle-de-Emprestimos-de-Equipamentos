<?php
include '../config/database.php';
include '../models/Emprestimo.php';

$emp = new Emprestimo($conn);

// LISTAR USUÁRIOS E EQUIPAMENTOS
$usuarios = $conn->query("SELECT * FROM usuarios");
$equipamentos = $conn->query("SELECT * FROM equipamentos");

// CADASTRAR EMPRÉSTIMO
$msg = "";
if ($_POST) {
    $msg = $emp->create(
        $_POST['usuario'],
        $_POST['equipamento'],
        $_POST['data_emprestimo'],
        $_POST['data_prevista']
    );
}

// DEVOLVER
if (isset($_GET['devolver'])) {
    $emp->devolver($_GET['devolver']);
}

// FILTRO POR STATUS
$filtro = $_GET['status'] ?? '';

$sql = "SELECT e.*, u.nome as usuario, eq.nome as equipamento 
        FROM emprestimos e
        JOIN usuarios u ON e.usuario_id = u.id
        JOIN equipamentos eq ON e.equipamento_id = eq.id";

if ($filtro) {
    $sql .= " WHERE e.status = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$filtro]);
    $lista = $stmt;
} else {
    $lista = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Empréstimos</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/pages.css">

    <!-- JS -->
    <script src="../js/animations.js" defer></script>
</head>
<body>

<div class="container">
    <a href="../index.php" class="btn-back">← Voltar</a>
    <!-- FORMULÁRIO -->
    <div class="card">
        <h2>Novo Empréstimo</h2>

        <?php if ($msg): ?>
            <p><?= $msg ?></p>
        <?php endif; ?>

        <form method="POST" class="form-grid">

            <select name="usuario" required>
                <option value="">Selecionar usuário</option>
                <?php foreach ($usuarios as $u): ?>
                    <option value="<?= $u['id'] ?>"><?= $u['nome'] ?></option>
                <?php endforeach; ?>
            </select>

            <select name="equipamento" required>
                <option value="">Selecionar equipamento</option>
                <?php foreach ($equipamentos as $e): ?>
                    <option value="<?= $e['id'] ?>"><?= $e['nome'] ?></option>
                <?php endforeach; ?>
            </select>

            <input type="date" name="data_emprestimo" required>
            <input type="date" name="data_prevista" required>

            <div class="form-actions">
                <button class="btn">Registrar</button>
            </div>

        </form>
    </div>

    <!-- LISTAGEM -->
    <div class="card">
        <h2>Empréstimos</h2>

        <!-- FILTRO -->
        <form method="GET" class="search-box">
            <select name="status">
                <option value="">Todos</option>
                <option value="emprestado">Emprestado</option>
                <option value="devolvido">Devolvido</option>
            </select>

            <button class="btn">Filtrar</button>
        </form>

        <table class="table">
            <tr>
                <th>Usuário</th>
                <th>Equipamento</th>
                <th>Data</th>
                <th>Status</th>
                <th>Ação</th>
            </tr>

            <?php foreach ($lista as $e): 
                $atrasado = ($e['status'] == 'emprestado' && $e['data_prevista'] < date('Y-m-d'));
            ?>

                <tr>
                    <td><?= $e['usuario'] ?></td>
                    <td><?= $e['equipamento'] ?></td>
                    <td><?= $e['data_emprestimo'] ?></td>

                    <td class="<?= $atrasado ? 'status-alert' : 'status-ok' ?>">
                        <?= $atrasado ? 'Atrasado' : $e['status'] ?>
                    </td>

                    <td>
                        <?php if ($e['status'] == 'emprestado'): ?>
                            <a href="?devolver=<?= $e['id'] ?>">
                                <button class="btn">Devolver</button>
                            </a>
                        <?php else: ?>
                            ✔
                        <?php endif; ?>
                    </td>
                </tr>

            <?php endforeach; ?>
        </table>
    </div>

</div>

</body>
</html>