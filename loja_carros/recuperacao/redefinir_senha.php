<?php
include('../db_connect.php');

$token = isset($_GET['token']) ? $conn->real_escape_string($_GET['token']) : '';
$msg = '';

if (empty($token)) {
    die("Token de redefinição inválido ou ausente.");
}

// 1. Busca e verifica o token
$sql = "SELECT email, criado_em FROM password_resets WHERE token = '$token'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Token inválido ou já utilizado.");
}

$reset_data = $result->fetch_assoc();
$email_usuario = $reset_data['email'];
$criado_em = new DateTime($reset_data['criado_em']);
$agora = new DateTime();
$horas_expiracao = 2; 

// Verifica a validade (expiração de 2 horas)
if ($criado_em->diff($agora)->h >= $horas_expiracao || $criado_em->diff($agora)->days > 0) {
    $conn->query("DELETE FROM password_resets WHERE token = '$token'");
    die("Este link de redefinição expirou. Por favor, solicite um novo.");
}

// 2. Processa o envio do formulário de nova senha
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nova_senha'])) {
    $nova_senha = $_POST['nova_senha'];
    $confirma_senha = $_POST['confirma_senha'];

    if ($nova_senha !== $confirma_senha) {
        $msg = "As senhas não coincidem!";
    } elseif (strlen($nova_senha) < 6) {
        $msg = "A senha deve ter no mínimo 6 caracteres.";
    } else {
        // 3. Criptografa a nova senha (SEGURANÇA!)
        $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

        // 4. Atualiza a senha na tabela 'usuarios'
        $sql_update = "UPDATE usuarios SET senha = '$senha_hash' WHERE email = '$email_usuario'";
        
        if ($conn->query($sql_update) === TRUE) {
            // 5. Exclui o token usado (IMPEDE REUTILIZAÇÃO)
            $conn->query("DELETE FROM password_resets WHERE token = '$token'");
            $msg = "Senha redefinida com sucesso! Você pode fazer login.";
            
            // Redireciona para a página de login (../login.php)
            header("Location: ../login.php?msg=" . urlencode($msg));
            exit();
        } else {
            $msg = "Erro ao atualizar a senha: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Definir Nova Senha</title>
</head>
<body>
    <h2>Definir Nova Senha</h2>
    <p style="color:red;"><?php echo $msg; ?></p>
    
    <form method="POST">
        <label for="nova_senha">Nova Senha:</label>
        <input type="password" id="nova_senha" name="nova_senha" required><br><br>

        <label for="confirma_senha">Confirmar Senha:</label>
        <input type="password" id="confirma_senha" name="confirma_senha" required><br><br>

        <button type="submit">Atualizar Senha</button>
    </form>
</body>
</html>