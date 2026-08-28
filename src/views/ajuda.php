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
    <title>Ajuda | Vault</title>
</head>
<body>
    <nav class="navbar">
        <a href="dashboard.php"><strong>Vault</strong></a>
        <ul class="navlink"><li><a href="dashboard.php">Dashboard</a></li><li><a href="organizacao.php">Organização</a></li><li><a href="ajuda.php" id="active">Ajuda</a></li></ul>
        <div class="actions"><span class="user-name"><?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?></span><a href="../public/index.php?acao=logout" class="logout_link">Sair</a></div>
    </nav>
    <main class="dashboard-main page-main">
        <header class="dashboard-header"><div><p class="eyebrow">Central de ajuda</p><h1>Como podemos ajudar?</h1><p>Consulte as respostas ou converse com o assistente Vault.</p></div></header>
        <section class="help-layout">
            <article class="panel faq-panel"><h2>Perguntas frequentes</h2><details open><summary>Como crio um lançamento?</summary><p>Acesse Movimentação, escolha receita ou despesa, preencha os dados e clique em salvar.</p></details><details><summary>Como vejo meu saldo?</summary><p>O saldo é calculado automaticamente no Dashboard com base nas receitas menos as despesas.</p></details><details><summary>Onde encontro meus lançamentos?</summary><p>Abra Histórico para pesquisar, filtrar, editar ou excluir movimentações.</p></details></article>
            <article class="panel ai-panel"><div class="ai-heading"><span class="ai-badge">IA</span><div><h2>Assistente Vault</h2><span>Orientação financeira rápida</span></div></div><div class="ai-messages" data-ai-messages><div class="ai-message assistant">Olá! Posso ajudar você a entender o saldo, organizar categorias ou usar o Vault.</div></div><form class="ai-form" data-ai-form><input type="text" name="pergunta" placeholder="Ex.: como organizar minhas despesas?" autocomplete="off" required><button type="submit" class="primary-action">Enviar</button></form></article>
        </section>
    </main>
    <script src="../public/js/app.js" defer></script>
</body>
</html>
