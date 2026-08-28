<?php

session_start();

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';

if (!isset($conn)) {
    die('A conexão não está ligada');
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

$redirect = static function (string $location): never {
    header("Location: {$location}");
    exit;
};

$requireLogin = static function () use ($redirect): void {
    if (!isset($_SESSION['usuario'])) {
        $redirect('../views/login.php');
    }
};

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['acao'] ?? '';

    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        setcookie('vault_remember', '', time() - 3600, '/', '', false, true);
        $redirect('../views/login.php');
    }

    if ($action === 'excluir-transacao') {
        $requireLogin();
        $usuarioController->excluirTransacao(
            $_SESSION['usuario']['id'],
            $_GET['id'] ?? 0
        );
        $redirect('../views/dashboard.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $redirect('../views/home.php');
}

$action = $_POST['acao'] ?? '';

if ($action === 'cadastrar') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    try {
        $resultado = $usuarioController->cadastrar($nome, $email, $senha);
    } catch (PDOException $exception) {
        $resultado = false;
    }

    if ($resultado) {
        $_SESSION['usuario'] = $usuarioController->login($email, $senha);
        $redirect('../views/dashboard.php');
    }

    $redirect('../views/cadastro.php?erro=cadastro');
}

if ($action === 'login') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $resultado = $usuarioController->login($email, $senha);

    if ($resultado) {
        $_SESSION['usuario'] = $resultado;
        if (isset($_POST['lembrar'])) {
            $selector = bin2hex(random_bytes(9));
            $token = bin2hex(random_bytes(32));
            $usuario->criarTokenAcesso(
                $resultado['id'],
                $selector,
                hash('sha256', $token),
                date('Y-m-d H:i:s', time() + 60 * 60 * 24 * 30)
            );
            setcookie('vault_remember', $selector . ':' . $token, time() + 60 * 60 * 24 * 30, '/', '', false, true);
        }
        $redirect('../views/dashboard.php');
    }

    $redirect('../views/login.php?erro=login');
}

if ($action === 'solicitar-recuperacao') {
    $email = trim(strtolower($_POST['email'] ?? ''));
    $encontrado = $usuario->buscarPorEmail($email);
    $link = '';

    if ($encontrado) {
        $token = bin2hex(random_bytes(32));
        $usuario->criarTokenRecuperacao(
            $encontrado['id'],
            hash('sha256', $token),
            date('Y-m-d H:i:s', time() + 3600)
        );
        $link = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/../views/redefinir-senha.php?token=' . urlencode($token);
        @mail($email, 'Redefinição de senha Vault', "Acesse este link para redefinir sua senha: {$link}");
        if (getenv('APP_ENV') !== 'production') {
            $_SESSION['link_recuperacao'] = $link;
        }
    }

    $redirect('../views/esqueci-senha.php?enviado=1');
}

if ($action === 'redefinir-senha') {
    $token = $_POST['token'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $resultado = strlen($senha) >= 6
        && $usuario->redefinirSenha(hash('sha256', $token), password_hash($senha, PASSWORD_DEFAULT));
    $redirect($resultado
        ? '../views/login.php?redefinida=1'
        : '../views/redefinir-senha.php?token=' . urlencode($token) . '&erro=1'
    );
}

if ($action === 'transacao' || $action === 'editar-transacao') {
    $requireLogin();
    $resultado = $action === 'transacao'
        ? $usuarioController->criarTransacao($_SESSION['usuario']['id'], $_POST)
        : $usuarioController->atualizarTransacao($_SESSION['usuario']['id'], $_POST);
    $redirect($resultado
        ? '../views/dashboard.php'
        : '../views/dashboard.php?erro=transacao'
    );
}

$redirect('../views/home.php');
