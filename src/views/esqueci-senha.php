<?php
session_start();
$enviado = ($_GET['enviado'] ?? '') === '1';
$linkLocal = $_SESSION['link_recuperacao'] ?? '';
unset($_SESSION['link_recuperacao']);
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/imports.css"><title>Recuperar senha | Vault</title>
</head>
<body>
    <div class="container">
        <form action="../public/index.php" method="POST" data-auth-form>
            <input type="hidden" name="acao" value="solicitar-recuperacao">
            <h2>Esqueci minha senha</h2>
            <p style="font-size: 14px;">Informe seu e-mail para receber um link de recuperação.</p>
            <?php if ($enviado): ?><p class="form-success">Se o e-mail existir, enviaremos as instruções de recuperação.</p><?php endif; ?>
            <div class="input"><label for="email">Seu email</label><input type="email" id="email" name="email" placeholder="Email@gmail.com" required></div>
            <button type="submit">Enviar link</button>
            <div class="link"><p><a href="login.php">Voltar para o login</a></p></div>
            <?php if ($linkLocal): ?><p class="local-reset-link">Ambiente local: <a href="<?= htmlspecialchars($linkLocal, ENT_QUOTES, 'UTF-8') ?>">abrir redefinição</a></p><?php endif; ?>
        </form>
        <img src="../public/img/Login-view.png" alt="">
    </div>
    <script src="../public/js/app.js" defer></script>
</body>
</html>
