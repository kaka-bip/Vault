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
        return $this->usuario->cadastrarUsuario
        (
            $nome,
            $email,
            $senha
        );

    }

    public function login($email, $senha)
    {
        $usuario = $this->usuario->buscarPorEmail($email);

        if(!$usuario){
            return false;
        }

        if(!password_verify($senha, $usuario['senha_hash'])){
            return false;
        }

        return $usuario;
    }
}