<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/dashboard.css">
    <link rel="stylesheet" href="../public/css/style.css">
    <title>Organização | Vault</title>
</head>
<body>
    <nav class="navbar">
        <a href="dashboard.php"><strong>Vault</strong></a>
        <ul class="navlink">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="historico.php">Histórico</a></li>
            <li><a href="lancamentos.php">Movimentação</a></li>
            <li><a href="organizacao.php" id="active">Organização</a></li>
        </ul>
        <div class="actions"><span class="user-name"><?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?></span><a href="../public/index.php?acao=logout" class="logout_link">Sair</a></div>
    </nav>
    <main class="dashboard-main page-main">
        <header class="dashboard-header">
            <div><p class="eyebrow">Seu espaço</p><h1>Nova organização</h1><p>Encontre tudo o que precisa para cuidar do seu dinheiro.</p></div>
            <a class="secondary-action" href="ajuda.php">Central de ajuda</a>
        </header>
        <section class="organization-grid">
            <a class="organization-card organization-primary" href="lancamentos.php"><span class="organization-icon">+</span><h2>Novo lançamento</h2><p>Adicione uma receita ou despesa rapidamente.</p></a>
            <a class="organization-card" href="historico.php"><span class="organization-icon">↗</span><h2>Histórico</h2><p>Veja, pesquise e remova suas movimentações.</p></a>
            <a class="organization-card" href="dashboard.php#resumo"><span class="organization-icon">◒</span><h2>Resumo financeiro</h2><p>Acompanhe saldo, receitas, despesas e gráfico.</p></a>
            <a class="organization-card" href="ajuda.php"><span class="organization-icon">?</span><h2>Ajuda e IA</h2><p>Receba orientação para organizar sua vida financeira.</p></a>
        </section>
    </main>
    <script src="../public/js/app.js" defer></script>
</body>
</html>
