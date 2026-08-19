<?php
$host = "localhost";
$db   = "vault_db";
$user = "root";
$pass = "umasenha8813 ";

// Conexão banco de dados;
    try{
        $conn = new mysqli($host, $user, $pass, $db);

        if($conn->connect_error){
            die("Falha ao conectar ao banco de dados:" . $conn->connect_error);
        }

        echo "Conexão bem-sucedida ao banco de dados";

} catch(Exception $e){
    echo "Erro:" . $e->getMessage();
}
