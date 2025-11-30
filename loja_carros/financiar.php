<?php
// Apenas para ligar os erros, se houver algum
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Financiamento - Borges Carros</title>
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
            <h2>Financie seu novo carro conosco</h2>
            <p style="line-height: 1.6;">
                Trabalhamos com os melhores bancos e financeiras do mercado para oferecer a você as taxas mais competitivas na compra do seu veículo.
            </p>
            <p style="line-height: 1.6;">
                O processo é simples:
            </p>
            <ul style="line-height: 1.6;">
                <li>Escolha o veículo dos seus sonhos em nossa loja.</li>
                <li>Converse com um de nossos vendedores.</li>
                <li>Fazemos sua ficha de aprovação na hora.</li>
                <li>Com o crédito aprovado, você já sai de carro novo!</li>
            </ul>
            
            <h3 style="margin-top: 2rem;">Entre em contato</h3>
            <p>
                Para mais informações sobre financiamento, entre em contato com nosso vendedor:
                <br>
                <strong>Ricardo Borges: (45) 99999-8888</strong>
            </p>
        </section>
    </main>
    
    <footer>
        <p><strong>Borges veiculos</strong></p>
        <p>CNPJ: 00.000.000/0001-00</p>
        <p>Endereço: Rua Principal, 123 - Centro - Ubiratã PR, XX</p>
        <p>© <?php echo date('Y'); ?> - Todos os direitos reservados.</p>
    </footer>
</body>
</html>