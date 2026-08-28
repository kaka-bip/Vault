<?php

class UsuarioController
{
    private $usuario;

    public function __construct($usuario)
    {
        $this->usuario = $usuario;
    }

    public function cadastrar($nome, $email, $senha)
    {
        $nome = trim($nome);
        $email = trim(strtolower($email));

        if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {
            return false;
        }

        return $this->usuario->cadastrarUsuario
        (
            $nome,
            $email,
            $senha
        );

    }

    public function login($email, $senha)
    {
        $email = trim(strtolower($email));
        $usuario = $this->usuario->buscarPorEmail($email);

        if(!$usuario){
            return false;
        }

        if(!password_verify($senha, $usuario['senha_hash'])){
            return false;
        }

        return $usuario;
    }

    public function criarTransacao($usuarioId, $dados)
    {
        $tipo = $dados['tipo'] ?? '';
        $descricao = trim($dados['descricao'] ?? '');
        $categoria = trim($dados['categoria'] ?? '');
        $valor = (float) str_replace(',', '.', $dados['valor'] ?? 0);
        $data = $dados['data'] ?? '';

        if (!in_array($tipo, ['receita', 'despesa'], true) || $descricao === '' ||
            $categoria === '' || $valor <= 0 ||
            !DateTime::createFromFormat('Y-m-d', $data)) {
            return false;
        }

        return $this->usuario->criarTransacao(
            $usuarioId,
            $tipo,
            $descricao,
            $categoria,
            $valor,
            $data
        );
    }

    public function listarTransacoes($usuarioId)
    {
        return $this->usuario->listarTransacoes($usuarioId);
    }

    public function obterResumo($usuarioId)
    {
        return $this->usuario->obterResumo($usuarioId);
    }

    public function excluirTransacao($usuarioId, $transacaoId)
    {
        return $this->usuario->excluirTransacao($usuarioId, (int) $transacaoId);
    }

    public function atualizarTransacao($usuarioId, $dados)
    {
        $tipo = $dados['tipo'] ?? '';
        $descricao = trim($dados['descricao'] ?? '');
        $categoria = trim($dados['categoria'] ?? '');
        $valor = (float) str_replace(',', '.', $dados['valor'] ?? 0);
        $data = $dados['data'] ?? '';
        $id = (int) ($dados['id'] ?? 0);

        if ($id <= 0 || !in_array($tipo, ['receita', 'despesa'], true) || $descricao === '' ||
            $categoria === '' || $valor <= 0 || !DateTime::createFromFormat('Y-m-d', $data)) {
            return false;
        }

        return $this->usuario->atualizarTransacao(
            $usuarioId,
            $id,
            $tipo,
            $descricao,
            $categoria,
            $valor,
            $data
        );
    }
}