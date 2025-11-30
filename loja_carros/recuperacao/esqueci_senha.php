<?php
// Inclui o arquivo de conexão, que está uma pasta acima
include('../db_connect.php'); 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Senha</title>
</head>
<body>
    <h2>Recuperação de Senha</h2>
    <p>Informe o e-mail cadastrado para receber o link de redefinição.</p>

    <form action="enviar_token.php" method="POST">
        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required><br><br>
        <button type="submit">Enviar Link</button>
    </form>
    <p style="color:red;"><?php 
        if(isset($_GET['msg'])) echo htmlspecialchars($_GET['msg']); 
    ?></p>
    <p><a href="../login.php">Voltar para o Login</a></p>
</body>
</html>