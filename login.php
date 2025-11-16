<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// login.php
session_start();
include 'db_connect.php'; // Inclui a conexão com o banco

$erro_login = false;

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_digitado = $_POST['usuario'];
    $senha_digitada = $_POST['senha'];

    // 1. Buscar o usuário no banco de dados
    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $usuario_digitado);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {
        // 2. Usuário encontrado! Agora, verificar a senha
        $usuario = $resultado->fetch_assoc();
        
        // 3. Compara a senha digitada com o "hash" salvo no banco
        if (password_verify($senha_digitada, $usuario['senha_hash'])) {
            // Senha correta!
            $_SESSION['logado'] = true;
            $_SESSION['usuario_id'] = $usuario['id']; // Salva o ID do usuário
            $_SESSION['usuario_nome'] = $usuario['usuario']; // Salva o nome
            
            header("Location: admin.php"); // Manda para o admin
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
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Painel de Controle</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            max-width: 400px; margin: 5rem auto; background: white;
            padding: 2rem; border-radius: 5px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .login-container h1 { text-align: center; margin-bottom: 1.5rem; }
        .login-container .mensagem-erro {
            background-color: #f8d7da; color: #721c24; padding: 1rem;
            border-radius: 5px; margin-bottom: 1rem;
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
    </div>
    
    <footer>
        <p><strong>Borges Veiculos</strong></p>
        <p>CNPJ: 00.000.000/0001-00</p>
        <p>Endereço: Rua Principal, 123 - Centro - Ubiratã, Pr.</p>
        <p>© <?php echo date('Y'); ?> - Todos os direitos reservados.</p>
    </footer>
</body>
</html>