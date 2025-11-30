<?php
// Inclui a conexão
include('../db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. CORRIGIDO: Agora usa $conexao
    $email = $conexao->real_escape_string($_POST['email']);
    $msg = '';

    // 1. Verifica se o e-mail existe na tabela de usuários
    $sql_user = "SELECT id FROM usuarios WHERE email = '$email'";
    // CORRIGIDO: Agora usa $conexao
    $result_user = $conexao->query($sql_user);

    if ($result_user->num_rows > 0) {
        // 2. O e-mail existe, então gera o token de forma segura
        $token = bin2hex(random_bytes(32)); 
        $criado_em = date('Y-m-d H:i:s');

        // Limpa tokens antigos para este e-mail e insere o novo
        // CORRIGIDO: Agora usa $conexao
        $conexao->query("DELETE FROM password_resets WHERE email = '$email'");
        
        $sql_insert = "INSERT INTO password_resets (email, token, criado_em) VALUES ('$email', '$token', '$criado_em')";
        
        // CORRIGIDO: Agora usa $conexao
        if ($conexao->query($sql_insert) === TRUE) {
            
            // ATENÇÃO: Troque "http://localhost/loja_carros" pela URL real do seu site
            $link_redefinicao = "http://localhost/loja_carros/recuperacao/redefinir_senha.php?token=" . $token;

            // Envia o E-mail (Código de envio omitido por simplicidade, mas deve estar aqui)
            // ...

            $msg = "Link de redefinição enviado com sucesso para o seu e-mail.";

        } else {
            $msg = "Erro ao registrar o token: " . $conexao->error;
        }

    } else {
        $msg = "Link de redefinição enviado (se o e-mail estiver em nosso sistema).";
    }

    // Redireciona de volta para o formulário
    header("Location: esqueci_senha.php?msg=" . urlencode($msg));
    exit();
}
?>