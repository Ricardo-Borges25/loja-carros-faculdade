<?php
// Linhas de configuração de erro - Úteis para desenvolvimento
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// INÍCIO DA LÓGICA PHP (Tudo aqui deve ser processado antes do HTML)
session_start();
include 'db_connect.php'; // Inclui a conexão com o banco

// Variável para controle de erro (Definida no início para evitar Undefined variable warning)
$erro_login = false;

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $usuario_digitado = $_POST['usuario'];
    $senha_digitada = $_POST['senha'];

    // 1. Buscar o usuário no banco de dados (Usando Prepared Statements por segurança)
    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $usuario_digitado);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {
        // 2. Usuário encontrado! Agora, verificar a senha
        $usuario = $resultado->fetch_assoc();
        
        // 3. Compara a senha digitada com o "hash" salvo no banco
        // NOTA: Se 'senha_hash' é o nome da sua coluna no DB.
        if (password_verify($senha_digitada, $usuario['senha_hash'])) {
            // Senha correta!
            $_SESSION['logado'] = true;
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['usuario'];
            
            // Redireciona para a área administrativa
            header("Location: admin.php"); 
            exit;
        } else {
            // Senha incorreta
            $erro_login = true;
        }
    } else {
        // Usuário não encontrado
        $erro_login = true;
    }
}

// FIM DA LÓGICA PHP. FECHA O BLOCO ANTES DE COMEÇAR O HTML.
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Borges Carros</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .login-container {
            max-width: 400px; 
            margin: 5rem auto; 
            background: white;
            padding: 2rem; 
            border-radius: 8px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .login-container h1 { margin-bottom: 1.5rem; color: #333; }
        .form-container input {
            width: 100%; 
            padding: 10px; 
            margin-bottom: 15px; 
            border: 1px solid #ccc; 
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-container button {
            width: 100%; 
            padding: 10px; 
            background-color: #007bff; /* Azul */
            color: white; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer;
            font-size: 16px;
        }
        .mensagem-erro {
            background-color: #f8d7da; 
            color: #721c24; 
            padding: 1rem;
            border-radius: 5px; 
            margin-bottom: 1rem;
            text-align: left;
            border: 1px solid #f5c6cb;
        }
        .link-recuperacao {
            margin-top: 15px;
            display: block;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-container">

        <h1>Login</h1>
        
        <?php if ($erro_login): ?>
            <p class="mensagem-erro">Usuário ou senha incorretos.</p>
        <?php endif; ?>

        <form action="login.php" method="POST" class="form-container">
            <input type="text" name="usuario" placeholder="Usuário" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">Entrar</button>
        </form>
        
        <a href="recuperacao/esqueci_senha.php" class="link-recuperacao">Esqueci minha senha</a>

    </div>
</body>
</html>