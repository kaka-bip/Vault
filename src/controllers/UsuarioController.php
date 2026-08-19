<?php 

class UsuarioController{
    private $usuario;

    public function __construct($usuario){
        $this->usuario = $usuario;
    }

    public function cadastrar($nome, $email, $senha){
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        return $this->usuario->cadastrarUsuario($nome, $email, $senha_hash);;
    }
}