<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />

    <link rel="stylesheet" href="../public/css/imports.css">

    <title>Vault | Login</title>
</head>

<body>

    <div class="container">

        <?php $erro = $_GET['erro'] ?? ''; ?>
        <form action="../public/index.php" method="POST" data-auth-form>

            <h2>Login</h2>

            <p style="font-size: 14px;">
                Bem-vindo de volta! Por favor, faça login na sua conta.
            </p>
            <?php if ($erro === 'login'): ?>
                <p class="form-error">E-mail ou senha incorretos.</p>
            <?php endif; ?>
            <?php if (($_GET['redefinida'] ?? '') === '1'): ?><p class="form-success">Senha redefinida. Faça login novamente.</p><?php endif; ?>
            <?php if (($_GET['erro'] ?? '') === 'oauth'): ?><p class="form-error">Login com <?= htmlspecialchars($_GET['provider'] ?? 'o provedor', ENT_QUOTES, 'UTF-8') ?> ainda não foi configurado neste servidor.</p><?php endif; ?>

            <div class="input">

                <label for="email">
                    Seu email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Email@gmail.com"
                    required
                >


                <label for="senha">
                    Sua senha
                </label>

                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="1234567"
                    required
                >


                <div class="lembre">

                    <input
                        type="checkbox"
                        id="lembrar"
                        name="lembrar"
                    >

                    <label for="lembrar">
                        Lembrar-me
                    </label>

                </div>

            </div>


            <button
                type="submit"
                name="acao"
                value="login"
            >
                Login
            </button>


            <div class="links">

                <a href="../public/oauth.php?provider=apple" class="login oauth-button">
                    <i class="fa-brands fa-apple"></i>
                    Apple
                </a>

                <a href="../public/oauth.php?provider=google" class="login oauth-button">
                    <i class="fa-brands fa-google"></i>
                    Google
                </a>

            </div>


            <div class="link">

                <p class="cadastro">
                    Não tem uma conta?
                    <a href="../views/cadastro.php">
                        Cadastre-se
                    </a>
                </p>

                <p class="esqueci">
                    <a href="esqueci-senha.php">
                        Esqueci minha senha
                    </a>
                </p>

            </div>

        </form>


        <img src="../public/img/Login-view.png" alt="Ilustração da página de login">

    </div>

    <script src="../public/js/app.js" defer></script>

</body>

</html>