<?php
include '../config/database.php';
include '../models/Equipamento.php';

$equip = new Equipamento($conn);

// CADASTRAR
if ($_POST) {
    $equip->create([
        $_POST['nome'],
        $_POST['categoria'],
        $_POST['patrimonio'],
        $_POST['estado']
    ]);
}

// EXCLUIR
if (isset($_GET['delete'])) {
    $equip->delete($_GET['delete']);
}

// BUSCA
$busca = $_GET['busca'] ?? '';

if ($busca) {
    $stmt = $conn->prepare("SELECT * FROM equipamentos WHERE nome LIKE ?");
    $stmt->execute(["%$busca%"]);
    $lista = $stmt;
} else {
    $lista = $equip->read();
}
?>

<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/pages.css">
<script src="../js/animations.js" defer></script>

<div class="container">
    <a href="../index.php" class="btn-back">← Voltar</a>
    <div class="card">
        <h2>Cadastrar Equipamento</h2>

        <form method="POST" class="form-grid">

            <input type="text" name="nome" placeholder="Nome" required>
            <input type="text" name="categoria" placeholder="Categoria" required>
            <input type="text" name="patrimonio" placeholder="Patrimônio" required>

            <select name="estado">
                <option>Novo</option>
                <option>Bom</option>
                <option>Regular</option>
            </select>

            <div class="form-actions">
                <button class="btn">Cadastrar</button>
            </div>

        </form>
    </div>

    <div class="card">
        <h2>Equipamentos</h2>

        <!-- BUSCA -->
        <form method="GET" class="search-box">
            <input type="text" name="busca" placeholder="Buscar equipamento...">
            <button class="btn">Buscar</button>
        </form>

        <table class="table">
            <tr>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Patrimônio</th>
                <th>Estado</th>
                <th>Ação</th>
            </tr>

            <?php foreach ($lista as $e): ?>
                    <tr>
                        <td><?= $e['nome'] ?></td>
                        <td><?= $e['categoria'] ?></td>
                        <td><?= $e['patrimonio'] ?></td>
                        <td class="estado-<?= strtolower($e['estado']) ?>">
                            <?= $e['estado'] ?>
                        </td>
                        <td>
                            <a href="?delete=<?= $e['id'] ?>">
                                <button>Excluir</button>
                            </a>
                        </td>
                    </tr>
            <?php endforeach; ?>
        </table>
    </div>

</div>