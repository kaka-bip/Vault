    <?php

    session_start();

    require_once __DIR__ . "/../../config/db.php";
    require_once __DIR__ . "/../models/Usuario.php";
    require_once __DIR__ . "/../controllers/UsuarioController.php";

    if (!isset($conn)){
        die("A conexão não está ligada");
    }

    $usuario = new Usuario($conn);

    $usuarioController = new UsuarioController($usuario);

    if (isset($_GET['acao']) && $_GET['acao'] === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: ../views/login.php');
        exit;
    }

    if (isset($_GET['acao']) && $_GET['acao'] === 'excluir-transacao') {
        if (!isset($_SESSION['usuario'])) {
            header('Location: ../views/login.php');
            exit;
        }

        $usuarioController->excluirTransacao(
            $_SESSION['usuario']['id'],
            $_GET['id'] ?? 0
        );
        header('Location: ../views/dashboard.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $acao = $_POST['acao'] ?? '';

        if($acao === 'cadastrar')
        {
            $nome   = $_POST['nome'] ?? '';
            $email  = $_POST['email'] ?? '';
            $senha  = $_POST['senha'] ?? '';


            try {
                $resultado = $usuarioController->cadastrar(
                    $nome,
                    $email,
                    $senha
                );
            } catch (PDOException $exception) {
                $resultado = false;
            }

            if ($resultado) {
                $usuarioCadastrado = $usuarioController->login($email, $senha);
                $_SESSION['usuario'] = $usuarioCadastrado;
                header("Location: ../views/dashboard.php");
                exit;
            }

            header('Location: ../views/cadastro.php?erro=cadastro');
            exit;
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

            if ($resultado) {
                $_SESSION['usuario'] = $resultado;
                header("Location: ../views/dashboard.php");
                exit;
            }

            header('Location: ../views/login.php?erro=login');
            exit;
        }

        elseif ($acao === 'transacao' && isset($_SESSION['usuario']))
        {
            $resultado = $usuarioController->criarTransacao(
                $_SESSION['usuario']['id'],
                $_POST
            );
            $destino = $resultado
                ? '../views/dashboard.php'
                : '../views/dashboard.php?erro=transacao';
            header("Location: {$destino}");
            exit;
        }

        elseif ($acao === 'editar-transacao' && isset($_SESSION['usuario']))
        {
            $resultado = $usuarioController->atualizarTransacao(
                $_SESSION['usuario']['id'],
                $_POST
            );
            $destino = $resultado
                ? '../views/dashboard.php'
                : '../views/dashboard.php?erro=transacao';
            header("Location: {$destino}");
            exit;
        }
    }