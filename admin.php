<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start(); // SEMPRE a primeira linha

// === VERIFICAÇÃO DE LOGIN ===
// Se não existir a sessão 'logado' OU se ela for diferente de 'true'
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    // Redireciona para a tela de login
    header("Location: login.php");
    exit; // Para a execução do script
}
// ============================

include 'db_connect.php'; // Inclui a conexão com o banco

// 1. LÓGICA DE CADASTRO
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $ano = $_POST['ano'];
    $preco = $_POST['preco'];
    $foto_url = $_POST['foto_url'];

    $sql = "INSERT INTO carros (marca, modelo, ano, preco, foto_url) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssids", $marca, $modelo, $ano, $preco, $foto_url);

    if ($stmt->execute()) {
        $mensagem = "Carro cadastrado com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar: " . $stmt->error;
    }
}

// 2. LÓGICA DE EXCLUSÃO
if (isset($_GET['excluir'])) {
    $id_para_excluir = $_GET['excluir'];
    $sql_delete = "DELETE FROM carros WHERE id = ?";
    $stmt_delete = $conexao->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id_para_excluir);
    
    if ($stmt_delete->execute()) {
        $mensagem = "Carro excluído com sucesso!";
    } else {
        $mensagem = "Erro ao excluir: " . $stmt_delete->error;
    }
}

// 3. LÓGICA DE BUSCAR OS CARROS
$sql_select = "SELECT * FROM carros ORDER BY id DESC";
$resultado = $conexao->query($sql_select);
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel de Controle</title>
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
            <h3>Cadastrar Novo Veículo</h3>
            <?php if (isset($mensagem)): ?>
                <p class="mensagem"><?php echo $mensagem; ?></p>
            <?php endif; ?>
            <form action="admin.php" method="POST">
                <input type="text" name="marca" placeholder="Marca" required>
                <input type="text" name="modelo" placeholder="Modelo" required>
                <input type="number" name="ano" placeholder="Ano" required>
                <input type="number" name="preco" placeholder="Preço (ex: 50000.00)" step="0.01" required>
                <input type="text" name="foto_url" placeholder="URL da Foto (completa com http://)">
                <button type="submit">Cadastrar Carro</button>
            </form>
        </section>

        <section>
            <h3>Gerenciar Carros</h3>
            <div class="container-carros-admin">
                <?php while ($carro = $resultado->fetch_assoc()): ?>
                    <div class="carro-card-admin">
                        <strong><?php echo htmlspecialchars($carro['marca'] . ' ' . $carro['modelo']); ?></strong>
                        <span>(Ano: <?php echo $carro['ano']; ?>)</span>
                        <a href="admin.php?excluir=<?php echo $carro['id']; ?>" class="btn-excluir" onclick="return confirm('Tem certeza?')">Excluir</a>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>
    </main>
</body>
</html>