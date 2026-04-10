<?php
include '../config/database.php';
include '../models/Usuario.php';

$user = new Usuario($conn);

// CADASTRAR
if ($_POST) {
    $user->create([
        $_POST['nome'],
        $_POST['email'],
        $_POST['telefone'],
        $_POST['tipo']
    ]);
}

// BUSCA
$busca = $_GET['busca'] ?? '';

if ($busca) {
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE nome LIKE ?");
    $stmt->execute(["%$busca%"]);
    $lista = $stmt;
} else {
    $lista = $user->read();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Usuários</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/pages.css">

    <!-- JS -->
    <script src="../js/animations.js" defer></script>
</head>
<body>

<div class="container">
<a href="../index.php" class="btn-back">← Voltar</a>
    <!-- CADASTRO -->
    <div class="card">
        <h2>Cadastrar Usuário</h2>

            <form method="POST" class="form-grid">
                <input type="text" name="nome" placeholder="Nome completo" class="full-width" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="telefone" placeholder="Telefone" required>
                <select name="tipo" class="full-width">
                    <option>Aluno</option>
                    <option>Professor</option>
                </select>

                <div class="form-actions full-width">
                    <button type="submit">Cadastrar</button>
                </div>

            </form>
    </div>

    <!-- LISTAGEM -->
    <div class="card">
        <h2>Usuários</h2>

        <!-- BUSCA ORGANIZADA -->
        <form method="GET" class="search-box">
            <input type="text" name="busca" placeholder="Buscar usuário...">
            <button>Buscar</button>
        </form>

        <table class="table">
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Tipo</th>
            </tr>

            <?php foreach ($lista as $u): ?>
                <tr>
                    <td><?= $u['nome'] ?></td>
                    <td><?= $u['email'] ?></td>
                    <td><?= $u['telefone'] ?></td>
                    <td><?= $u['tipo'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

</div>

</body>
</html>