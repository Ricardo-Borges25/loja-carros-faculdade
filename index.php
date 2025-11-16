<?php
// index.php
include 'db_connect.php'; // Inclui a conexão com o banco

// Busca todos os carros
$sql = "SELECT * FROM carros ORDER BY ano DESC";
$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Borges Carros - Loja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>

       <header>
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
    </header>
    <main>
        <h2>Nossos Veículos</h2>
        <div class="container-carros">
            
            <?php while ($carro = $resultado->fetch_assoc()): ?>
                <div class="carro-card">
                    <img src="<?php echo htmlspecialchars($carro['foto_url'] ? $carro['foto_url'] : 'https://via.placeholder.com/300x200?text=Sem+Foto'); ?>" alt="Foto do carro">
                    <div class="carro-card-body">
                        <h3><?php echo htmlspecialchars($carro['marca'] . ' ' . $carro['modelo']); ?></h3>
                        <p>Ano: <?php echo $carro['ano']; ?></p>
                        <p class="preco">R$ <?php echo number_format($carro['preco'], 2, ',', '.'); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
            
            <?php if ($resultado->num_rows == 0): ?>
                <p>Nenhum carro cadastrado no momento.</p>
            <?php endif; ?>

        </div>
    </main>
</body>
</html>
<?php
$conexao->close(); // Fecha a conexão
?>
