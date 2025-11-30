<?php
// db_connect.php
$host = 'localhost'; // Servidor
$db_user = 'root';   // Usuário padrão do XAMPP
$db_pass = '';       // Senha padrão do XAMPP (em branco)
$db_name = 'minha_loja'; // O banco que você criou

$conexao = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}
?>