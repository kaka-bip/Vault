<?php
$token = $_GET['token'] ?? '';
$erro = isset($_GET['erro']);
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/imports.css"><title>Nova senha | Vault</title>
</head>
<body>
    <div class="container">
        <form action="../public/index.php" method="POST" data-auth-form>
            <input type="hidden" name="acao" value="redefinir-senha"><input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
            <h2>Crie uma nova senha</h2><p style="font-size: 14px;">Escolha uma senha com pelo menos 6 caracteres.</p>
            <?php if ($erro): ?><p class="form-error">Este link expirou ou já foi utilizado.</p><?php endif; ?>
            <div class="input"><label for="senha">Nova senha</label><input type="password" id="senha" name="senha" minlength="6" required placeholder="Mínimo de 6 caracteres"></div>
            <button type="submit">Salvar nova senha</button>
            <div class="link"><p><a href="login.php">Voltar para o login</a></p></div>
        </form>
        <img src="../public/img/Login-view.png" alt="">
    </div>
    <script src="../public/js/app.js" defer></script>
</body>
</html>
