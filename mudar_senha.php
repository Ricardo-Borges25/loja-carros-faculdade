<?php
// mudar_senha.php
session_start();
include 'db_connect.php';

// 1. Verifica se o usuário está logado
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit;
}

// Pega o ID do usuário logado na sessão
$usuario_id = $_SESSION['usuario_id'];
$mensagem = '';
$erro = false;

// 2. Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $senha_antiga = $_POST['senha_antiga'];
    $senha_nova = $_POST['senha_nova'];
    $senha_nova_confirma = $_POST['senha_nova_confirma'];

    // 3. Busca o hash da senha antiga no banco
    $sql = "SELECT senha_hash FROM usuarios WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();

    // 4. Verifica se a "senha antiga" digitada está correta
    if (password_verify($senha_antiga, $usuario['senha_hash'])) {
        
        // 5. Verifica se as duas senhas novas são iguais
        if ($senha_nova == $senha_nova_confirma) {
            
            // 6. Cria o novo hash e atualiza o banco
            $novo_hash = password_hash($senha_nova, PASSWORD_DEFAULT);
            
            $sql_update = "UPDATE usuarios SET senha_hash = ? WHERE id = ?";
            $stmt_update = $conexao->prepare($sql_update);
            $stmt_update->bind_param("si", $novo_hash, $usuario_id);
            
            if ($stmt_update->execute()) {
                $mensagem = "Senha alterada com sucesso!";
                $erro = false;
            } else {
                $mensagem = "Erro ao atualizar a senha.";
                $erro = true;
            }
        } else {
            $mensagem = "A nova senha e a confirmação não são iguais.";
            $erro = true;
        }
    } else {
        $mensagem = "A senha antiga está incorreta.";
        $erro = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mudar Senha</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
       <h1>Borges Carros</h1>
    <nav>
        <a href="/loja_carros/index.php">Comprar</a>
        <a href="/loja_carros/financiar.php">Financiar</a>
        <a href="/loja_carros/vender.php">Vender</a>
        <a href="https://veiculos.fipe.org.br/" target="_blank">Tabela Fipe</a>
        <a href="/loja_carros/admin.php" style="margin-left: 50px; background-color: #444; padding: 5px 8px; border-radius: 5px;">Admin ➔</a>
    </nav>
    </header>
    <main>
        <section class="form-container">
            <h3>Mudar Minha Senha</h3>
            
            <?php if (!empty($mensagem)): ?>
                <p class="mensagem" style="<?php echo $erro ? 'background-color: #f8d7da; color: #721c24;' : ''; ?>">
                    <?php echo $mensagem; ?>
                </p>
            <?php endif; ?>

            <form action="mudar_senha.php" method="POST">
                <input type="password" name="senha_antiga" placeholder="Sua Senha Atual" required>
                <input type="password" name="senha_nova" placeholder="Nova Senha" required>
                <input type="password" name="senha_nova_confirma" placeholder="Confirme a Nova Senha" required>
                <button type="submit">Alterar Senha</button>
            </form>
        </section>
    </main>
    
    <footer>
        <p><strong>Borges Carros</strong></p>
        <p>CNPJ: 00.000.000/0001-00</p>
        <p>Endereço: Rua Principal, 123 - Centro - Sua Cidade, XX</p>
        <p>© <?php echo date('Y'); ?> - Todos os direitos reservados.</p>
    </footer>
</body>
</html>