    <?php 

    require_once __DIR__ . "/../../config/db.php";
    require_once __DIR__ . "/../models/Usuario.php";
    require_once __DIR__ . "/../controllers/UsuarioController.php";

    if (!isset($conn)){
        die("A conexão não está ligada");
    }

    $usuario = new Usuario($conn);

    $usuarioController = new UsuarioController($usuario);

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $acao = $_POST['acao'] ?? '';

        if($acao === 'cadastrar')
        {
            $nome   = $_POST['nome'] ?? '';
            $email  = $_POST['email'] ?? '';
            $senha  = $_POST['senha'] ?? '';


            $resultado = $usuarioController->cadastrar(
                $nome,
                $email,
                $senha
            );

            if($resultado){
                header("Location: ../views/dashboard.php");
                exit;
            }

            echo 'Error ao cadastrar';
        }

        // Login

        elseif ($acao === 'login')
        {
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';

            $resultado = $usuarioController->login
            (
                $email,
                $senha
            );

            if($resultado)
                {
                    header("Location: ../views/dashboard.php");
                    exit;
                }

                echo "E-mail ou senha incorretos.";
        }
    }