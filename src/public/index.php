    <?php

    session_start();

    require_once __DIR__ . "/../../config/db.php";
    require_once __DIR__ . "/../models/Usuario.php";
    require_once __DIR__ . "/../controllers/UsuarioController.php";

    require_once __DIR__ . '/../routes/web.php';
    return;
    if (!isset($conn)){
        die("A conexão não está ligada");
    }

    $usuario = new Usuario($conn);

    $usuarioController = new UsuarioController($usuario);

    if (!isset($_SESSION['usuario']) && isset($_COOKIE['vault_remember'])) {
        $parts = explode(':', $_COOKIE['vault_remember'], 2);
        if (count($parts) === 2) {
            $remembered = $usuario->buscarPorTokenAcesso($parts[0], hash('sha256', $parts[1]));
            if ($remembered) {
                $_SESSION['usuario'] = $remembered;
            } else {
                setcookie('vault_remember', '', time() - 3600, '/', '', false, true);
            }
        }
    }

    if (isset($_GET['acao']) && $_GET['acao'] === 'logout') {
        $_SESSION = [];
        session_destroy();
        setcookie('vault_remember', '', time() - 3600, '/', '', false, true);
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
                if (isset($_POST['lembrar'])) {
                    $selector = bin2hex(random_bytes(9));
                    $token = bin2hex(random_bytes(32));
                    $usuario->criarTokenAcesso($resultado['id'], $selector, hash('sha256', $token), date('Y-m-d H:i:s', time() + 60 * 60 * 24 * 30));
                    setcookie('vault_remember', $selector . ':' . $token, time() + 60 * 60 * 24 * 30, '/', '', false, true);
                }
                header("Location: ../views/dashboard.php");
                exit;
            }

            header('Location: ../views/login.php?erro=login');
            exit;
        }

        elseif ($acao === 'solicitar-recuperacao')
        {
            $email = trim(strtolower($_POST['email'] ?? ''));
            $encontrado = $usuario->buscarPorEmail($email);
            $link = '';
            if ($encontrado) {
                $token = bin2hex(random_bytes(32));
                $usuario->criarTokenRecuperacao($encontrado['id'], hash('sha256', $token), date('Y-m-d H:i:s', time() + 3600));
                $link = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/../views/redefinir-senha.php?token=' . urlencode($token);
                @mail($email, 'Redefinição de senha Vault', "Acesse este link para redefinir sua senha: {$link}");
                if (getenv('APP_ENV') !== 'production') {
                    $_SESSION['link_recuperacao'] = $link;
                }
            }
            header('Location: ../views/esqueci-senha.php?enviado=1');
            exit;
        }

        elseif ($acao === 'redefinir-senha')
        {
            $token = $_POST['token'] ?? '';
            $senha = $_POST['senha'] ?? '';
            $resultado = strlen($senha) >= 6 && $usuario->redefinirSenha(hash('sha256', $token), password_hash($senha, PASSWORD_DEFAULT));
            header('Location: ' . ($resultado ? '../views/login.php?redefinida=1' : '../views/redefinir-senha.php?token=' . urlencode($token) . '&erro=1'));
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