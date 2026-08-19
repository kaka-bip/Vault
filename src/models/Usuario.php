<?php

require_once '/config/db.php';
$usuario = new Usuario($conn);

class Usuario{
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function cadastrarUsuario($nome, $email, $senha_hash){
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $nome, $email, $senha_hash);
        if($stmt->execute()){
            return true;
        }else{
            return false;
        }

        if(!$stmt->execute()){
            return false;
        };
    }
}