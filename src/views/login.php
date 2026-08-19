<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../public/css/imports.css" />
    <title>Vault | login</title>
  </head>
  <body>
    <div class="container">
      <form action="" method="">
        <h2>Login</h2>
        <p style="font-size: 14px;">Bem-vindo de volta! Por favor, faça login no seu conta.</p>
        <div class="input">
          <label for="">Seu email</label>
          <input type="email" placeholder="Email@gmail.com"/>
          <label for="">Sua senha</label>
          <input type="password" placeholder="1234567"/>
          <div class="lembre">
            <input type="checkbox" name="" id="" style="cursor: pointer;"/>
            <span>Lembrar-me</span>
        </div>
        </div>

        <button type="submit" >Login</button>

        <div class="links">
          <button type="button" class="login"><i class="fa-brands fa-apple"></i>  Apple</button>
          <button type="button" class="login"><i class="fa-brands fa-google"></i> Google</button>
        </div>

        <div class="link">
            <p class="cadastro">Não tem uma conta? <a href="../views/cadastro.php">Cadastre-se</a></p>
            <p class="esqueci"><a href="esqueci-senha.php">Esqueci minha senha</a></p>
        </div>
      </form>
      <img src="../img/Login-view.png" alt="" />
    </div>
  </body>
</html>
