<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db_connect.php'; // Inclui a conexão
$mensagem = '';
$erro = false;

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pega os dados do formulário
    $nome = $_POST['nome_cliente'];
    $telefone = $_POST['telefone_cliente'];
    $email = $_POST['email_cliente'];
    $marca = $_POST['carro_marca'];
    $modelo = $_POST['carro_modelo'];
    $ano = $_POST['carro_ano'];
    $km = $_POST['carro_km'];
    
    // Prepara o SQL
    $sql = "INSERT INTO propostas_venda (nome_cliente, telefone_cliente, email_cliente, carro_marca, carro_modelo, carro_ano, carro_km) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sssssii", $nome, $telefone, $email, $marca, $modelo, $ano, $km);

    if ($stmt->execute()) {
        $mensagem = "Proposta enviada com sucesso! Entraremos em contato em breve.";
        $erro = false;
    } else {
        $mensagem = "Erro ao enviar proposta: " . $stmt->error;
        $erro = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Venda seu Carro - Borges Carros</title>
    <link rel="stylesheet" href="/loja_carros/style.css">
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
    </header>
    <main>
        <section class="form-container" style="max-width: 700px; margin: 2rem auto;">
            <h2>Venda seu veículo para nós!</h2>
            <p style="text-align: center; margin-bottom: 1.5rem;">Preencha o formulário abaixo com os dados do seu veículo e entraremos em contato com uma avaliação.</p>
            
            <?php if (!empty($mensagem)): ?>
                <p class="mensagem" style="<?php echo $erro ? 'background-color: #f8d7da; color: #721c24;' : 'background-color: #d4edda; color: #155724;'; ?>">
                    <?php echo $mensagem; ?>
                </p>
            <?php endif; ?>

            <form action="/loja_carros/vender.php" method="POST">
                <h3>Seus Dados</h3>
                <input type="text" name="nome_cliente" placeholder="Seu nome completo" required>
                <input type="text" name="telefone_cliente" placeholder="Seu Telefone/WhatsApp" required>
                <input type="email" name="email_cliente" placeholder="Seu E-mail">
                
                <h3 style="margin-top: 2rem;">Dados do Veículo</h3>
                <input type="text" name="carro_marca" placeholder="Marca (ex: Chevrolet)" required>
                <input type="text" name="carro_modelo" placeholder="Modelo (ex: Onix)" required>
                <input type="number" name="carro_ano" placeholder="Ano (ex: 2019)" required>
                <input type="number" name="carro_km" placeholder="Quilometragem (ex: 45000)">
                
                <button type="submit">Enviar Proposta</button>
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