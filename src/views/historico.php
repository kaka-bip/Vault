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
$usuarioController = new UsuarioController(new Usuario($conn));
$transacoes = $usuarioController->listarTransacoes($usuario['id'], 100);

function moedaHistorico($valor)
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/dashboard.css">
    <link rel="stylesheet" href="../public/css/style.css">
    <title>Histórico | Vault</title>
</head>
<body>
    <nav class="navbar">
        <a href="dashboard.php"><strong>Vault</strong></a>
        <ul class="navlink">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="historico.php" id="active">Histórico</a></li>
            <li><a href="lancamentos.php">Movimentação</a></li>
        </ul>
        <div class="actions"><span class="user-name"><?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?></span><a href="../public/index.php?acao=logout" class="logout_link">Sair</a></div>
    </nav>

    <main class="dashboard-main page-main">
        <header class="dashboard-header">
            <div><p class="eyebrow">Histórico</p><h1>Seus lançamentos</h1><p>Consulte tudo o que já foi registrado na sua conta.</p></div>
            <a class="primary-action" href="lancamentos.php">+ Novo lançamento</a>
        </header>

        <section class="panel history-page-panel">
            <div class="history-toolbar"><input type="search" placeholder="Buscar por descrição ou categoria" data-filter-search><select data-filter-type><option value="">Todos os tipos</option><option value="receita">Receitas</option><option value="despesa">Despesas</option></select></div>
            <?php if (!$transacoes): ?>
                <p class="empty-state">Nenhum lançamento encontrado. Comece registrando uma movimentação.</p>
            <?php else: ?>
                <div class="full-history">
                    <?php foreach ($transacoes as $transacao): ?>
                        <div class="transaction-row" data-transaction data-type="<?= $transacao['tipo'] ?>" data-search="<?= htmlspecialchars(strtolower($transacao['descricao'] . ' ' . $transacao['categoria']), ENT_QUOTES, 'UTF-8') ?>">
                            <div><strong><?= htmlspecialchars($transacao['descricao'], ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($transacao['categoria'], ENT_QUOTES, 'UTF-8') ?> · <?= date('d/m/Y', strtotime($transacao['data_movimentacao'])) ?></small></div>
                            <strong class="<?= $transacao['tipo'] === 'receita' ? 'positive' : 'negative' ?>"><?= $transacao['tipo'] === 'receita' ? '+' : '-' ?> <?= moedaHistorico($transacao['valor']) ?></strong>
                            <a class="delete-link" href="../public/index.php?acao=excluir-transacao&id=<?= (int) $transacao['id'] ?>" data-delete>Excluir</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
    <script src="../public/js/app.js" defer></script>
</body>
</html>
