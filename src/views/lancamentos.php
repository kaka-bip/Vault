<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';

$usuario = $_SESSION['usuario'];
$erro = $_GET['erro'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/dashboard.css">
    <link rel="stylesheet" href="../public/css/style.css">
    <title>Novo lançamento | Vault</title>
</head>
<body>
    <nav class="navbar">
        <a href="dashboard.php"><strong>Vault</strong></a>
        <ul class="navlink">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="historico.php">Histórico</a></li>
            <li><a href="lancamentos.php" id="active">Movimentação</a></li>
        </ul>
        <div class="actions"><span class="user-name"><?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?></span><a href="../public/index.php?acao=logout" class="logout_link">Sair</a></div>
    </nav>

    <main class="dashboard-main page-main">
        <header class="dashboard-header">
            <div><p class="eyebrow">Movimentação</p><h1>Novo lançamento</h1><p>Registre uma entrada ou saída do seu dinheiro.</p></div>
            <a class="secondary-action" href="historico.php">Ver histórico</a>
        </header>

        <?php if ($erro === 'transacao'): ?><p class="form-error">Confira os dados informados e tente novamente.</p><?php endif; ?>

        <section class="panel standalone-panel">
            <form action="../public/index.php" method="POST" class="transaction-form" data-transaction-form>
                <input type="hidden" name="acao" value="transacao">
                <div class="form-grid">
                    <label>Tipo
                        <select name="tipo" required><option value="receita">Receita</option><option value="despesa">Despesa</option></select>
                    </label>
                    <label>Valor
                        <input type="number" name="valor" min="0.01" step="0.01" required placeholder="0,00">
                    </label>
                    <label>Descrição
                        <input type="text" name="descricao" maxlength="150" required placeholder="Ex.: Salário, aluguel...">
                    </label>
                    <label>Categoria
                        <input type="text" name="categoria" maxlength="60" required placeholder="Ex.: Moradia, alimentação...">
                    </label>
                    <label>Data
                        <input type="date" name="data" required value="<?= date('Y-m-d') ?>">
                    </label>
                </div>
                <div class="form-actions"><a class="secondary-action" href="dashboard.php">Cancelar</a><button type="submit" class="primary-action">Salvar lançamento</button></div>
            </form>
        </section>
    </main>
    <script src="../public/js/app.js" defer></script>
</body>
</html>
