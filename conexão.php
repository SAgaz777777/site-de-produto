<?php
$servidor = "localhost";
$usuario = "seu_usuario";    // Altere para seu usuário do MySQL
$senha = "sua_senha";        // Altere para sua senha do MySQL
$banco = "mafiashop";        // Altere para o nome do seu banco de dados

// Criar conexão
$conn = new mysqli($servidor, $usuario, $senha, $banco);

// Checar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>