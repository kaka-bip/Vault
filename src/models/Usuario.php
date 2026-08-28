<?php

class Usuario
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function cadastrarUsuario($nome, $email, $senha)
    {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios (nome, email, senha_hash)  VALUES (:nome, :email, :senha_hash)";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':senha_hash', $senha_hash);

            return $stmt->execute();
    }
    public function buscarPorEmail($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':email', $email);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

