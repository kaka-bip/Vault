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
$resumo = $usuarioController->obterResumo($usuario['id']);
$transacoes = $usuarioController->listarTransacoes($usuario['id']);
$erro = $_GET['erro'] ?? '';

function moeda($valor)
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
    <title>Dashboard | Vault</title>
</head>
<body>
    <nav class="navbar">
        <a href="home.php"><strong>Vault</strong></a>
        <ul class="navlink">
            <li><a href="#resumo" id="active">Dashboard</a></li>
            <li><a href="historico.php">Histórico</a></li>
            <li><a href="lancamentos.php">Movimentação</a></li>
            <li><a href="organizacao.php">Organização</a></li>
            <li><a href="ajuda.php">Ajuda</a></li>
        </ul>
        <div class="actions">
            <span class="user-name"><?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?></span>
            <a href="../public/index.php?acao=logout" class="logout_link">Sair</a>
        </div>
    </nav>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <div>
                <p class="eyebrow">Visão geral</p>
                <h1>Olá, <?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?>.</h1>
                <p>Acompanhe sua vida financeira em um só lugar.</p>
            </div>
            <div class="header-actions">
                <a class="secondary-action" href="organizacao.php">Nova organização</a>
                <a class="primary-action" href="lancamentos.php">+ Novo lançamento</a>
            </div>
        </header>

        <?php if ($erro === 'transacao'): ?>
            <p class="form-error">Não foi possível salvar. Preencha todos os campos corretamente.</p>
        <?php endif; ?>

        <section class="summary-grid" id="resumo">
            <article class="summary-card income"><span>Receitas</span><strong><?= moeda($resumo['receitas']) ?></strong></article>
            <article class="summary-card balance"><span>Saldo atual</span><strong><?= moeda($resumo['saldo']) ?></strong></article>
            <article class="summary-card expense"><span>Despesas</span><strong><?= moeda($resumo['despesas']) ?></strong></article>
        </section>

        <section class="chart-panel panel">
            <div class="panel-heading"><div><h2>Movimentação</h2><span>Receitas e despesas dos últimos meses</span></div><div class="chart-tools"><div class="chart-legend"><span><i class="legend-income"></i>Receitas</span><span><i class="legend-expense"></i>Despesas</span></div><div class="chart-modes"><button type="button" data-chart-mode="bar" class="chart-mode active">Barras</button><button type="button" data-chart-mode="pie" class="chart-mode">Pizza</button></div></div></div>
            <div class="chart-wrap"><canvas data-finance-chart data-transactions="<?= htmlspecialchars(json_encode($transacoes), ENT_QUOTES, 'UTF-8') ?>"></canvas><p class="chart-empty" data-chart-empty>Nenhum lançamento para exibir.</p></div>
        </section>

        <section class="content-grid">
            <article class="panel" id="lancamento">
                <div class="panel-heading"><h2>Novo lançamento</h2><span>Adicione uma receita ou despesa</span></div>
                <form action="../public/index.php" method="POST" class="transaction-form">
                    <input type="hidden" name="acao" value="transacao">
                    <label>Tipo
                        <select name="tipo" required>
                            <option value="receita">Receita</option>
                            <option value="despesa">Despesa</option>
                        </select>
                    </label>
                    <label>Descrição
                        <input type="text" name="descricao" maxlength="150" required placeholder="Ex.: Salário, aluguel...">
                    </label>
                    <label>Categoria
                        <input type="text" name="categoria" maxlength="60" required placeholder="Ex.: Moradia">
                    </label>
                    <label>Valor
                        <input type="number" name="valor" min="0.01" step="0.01" required placeholder="0,00">
                    </label>
                    <label>Data
                        <input type="date" name="data" required value="<?= date('Y-m-d') ?>">
                    </label>
                    <button type="submit" class="primary-action">Salvar lançamento</button>
                </form>
            </article>

            <article class="panel" id="historico">
                <div class="panel-heading"><h2>Histórico recente</h2><span><?= count($transacoes) ?> lançamentos</span></div>
                <div class="history-filters">
                    <input type="search" placeholder="Buscar lançamento" data-filter-search>
                    <select data-filter-type><option value="">Todos os tipos</option><option value="receita">Receitas</option><option value="despesa">Despesas</option></select>
                </div>
                <?php if (!$transacoes): ?>
                    <p class="empty-state">Você ainda não possui lançamentos.</p>
                <?php else: ?>
                    <div class="transactions">
                        <?php foreach ($transacoes as $transacao): ?>
                            <div class="transaction-row" data-transaction data-type="<?= $transacao['tipo'] ?>" data-search="<?= htmlspecialchars(strtolower($transacao['descricao'] . ' ' . $transacao['categoria']), ENT_QUOTES, 'UTF-8') ?>">
                                <div><strong><?= htmlspecialchars($transacao['descricao'], ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($transacao['categoria'], ENT_QUOTES, 'UTF-8') ?> · <?= date('d/m/Y', strtotime($transacao['data_movimentacao'])) ?></small></div>
                                <strong class="<?= $transacao['tipo'] === 'receita' ? 'positive' : 'negative' ?>"><?= $transacao['tipo'] === 'receita' ? '+' : '-' ?> <?= moeda($transacao['valor']) ?></strong>
                                <button type="button" class="edit-link" data-edit data-id="<?= (int) $transacao['id'] ?>" data-type="<?= $transacao['tipo'] ?>" data-description="<?= htmlspecialchars($transacao['descricao'], ENT_QUOTES, 'UTF-8') ?>" data-category="<?= htmlspecialchars($transacao['categoria'], ENT_QUOTES, 'UTF-8') ?>" data-value="<?= $transacao['valor'] ?>" data-date="<?= $transacao['data_movimentacao'] ?>">Editar</button>
                                <a class="delete-link" href="../public/index.php?acao=excluir-transacao&id=<?= (int) $transacao['id'] ?>" data-delete>Excluir</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </section>
    </main>
    <dialog class="edit-dialog" data-edit-dialog>
        <form action="../public/index.php" method="POST" class="transaction-form">
            <input type="hidden" name="acao" value="editar-transacao"><input type="hidden" name="id" data-edit-id>
            <h2>Editar lançamento</h2>
            <label>Tipo<select name="tipo" data-edit-type><option value="receita">Receita</option><option value="despesa">Despesa</option></select></label>
            <label>Descrição<input type="text" name="descricao" required maxlength="150" data-edit-description></label>
            <label>Categoria<input type="text" name="categoria" required maxlength="60" data-edit-category></label>
            <label>Valor<input type="number" name="valor" required min="0.01" step="0.01" data-edit-value></label>
            <label>Data<input type="date" name="data" required data-edit-date></label>
            <div class="dialog-actions"><button type="button" class="edit-link" data-edit-close>Cancelar</button><button type="submit" class="primary-action">Salvar alterações</button></div>
        </form>
    </dialog>
    <a href="ajuda.php" class="floating-help" aria-label="Abrir central de ajuda" title="Central de ajuda">?</a>
    <script src="../public/js/app.js" defer></script>
</body>
</html>
