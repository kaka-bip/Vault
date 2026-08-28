<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../public/css/imports.css" />
    <title>Vault | Cadastro</title>
  </head>
  <body>
    <div class="container">
      <?php $erro = $_GET['erro'] ?? ''; ?>
      <form action="../public/index.php" method="POST" data-auth-form>
        <h2>Cadastro</h2>
        <p style="font-size: 14px;">Bem-vindo! Por favor, crie uma nova conta.</p>
        <?php if ($erro === 'cadastro'): ?>
          <p class="form-error">Não foi possível cadastrar. Verifique os dados ou use outro e-mail.</p>
        <?php endif; ?>
        <div class="input">
            <label for="">Seu nome</label>
            <input type="text" placeholder="Nome" name="nome" required maxlength="100"/>

          <label for="">Seu email</label>
          <input type="email" placeholder="Email@gmail.com" name="email" required maxlength="250"/>

          <label for="">Sua senha</label>
          <input type="password" placeholder="Mínimo de 6 caracteres" name="senha" required minlength="6"/>

          <div class="lembre">
            <input type="checkbox" name="" id="" style="cursor: pointer;"/>
            <span>Lembrar-me</span>
        </div>
        </div>

        <button type="submit" name="acao" value="cadastrar">
          Cadastrar
        </button>

        <div class="link">
            <p class="cadastro"><a href="login.php">Login</a></p>
            <p class="esqueci"><a href="esqueci-senha.php">Esqueci minha senha</a></p>
        </div>
      </form>
      <img src="../public/img/Login-view.png" alt="" />
    </div>
    <script src="../public/js/app.js" defer></script>
  </body>
</html>
