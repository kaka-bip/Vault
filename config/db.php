<?php

$host = 'localhost';
$dbname = 'vault_db';
$user = 'root';
$pass = 'umasenha8813';

try {

    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    die("Erro na conexão: " . $e->getMessage());

}