<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="icon" href="img/ico.png">
    <script src="scripts/script.js"></script> 
    <title>Placas Usadas</title>
</head>
<?php $ID = $_GET["id"]; ?>
<body>
    <div class="cabecalhoPrincipal">
        <img src="img/imagemCabecalhoPrincipal.png" alt="ícone planeta terra">
        <h1>PLACAS USADAS</h1>
     </div>
     <div class="menu">
        <a href="index.html">Página Principal</a>
        <a href="products.php">Produtos</a>
        <a href="login.html">Login</a>
        <a href="about.html">Sobre</a>
    </div>
    <div class="conteudoGeral">
        <h1>Informe seus dados!</h1>
        <div class="formulario">
            <form method="POST" action="comprarProduto_exe.php">
                <input type="hidden" name="id" value="<?php echo $ID ?>">
                <div class="formularioCampo">
                    <label for="name"><img src="img/iconPessoa.png" alt="ícone de uma pessoa"></label>
                    <input type="text" name="name" id="name" placeholder="Digite seu nome!" required>
                </div>
                <div class="formularioCampo">
                    <label for="email"><img src="img/iconEmail.png" alt=""></label>
                    <input type="email" name="email" id="email" placeholder="Digite seu email!" required>
                </div>
                <div class="formularioCampo">
                    <label for="phone"><img src="img/iconPhone.png" alt=""></label>
                    <input type="tel" name="phone" id="phone" pattern="\(\d{2}\)\s\d{4,5}-\d{4}$" placeholder="Digite seu telefone!" title="(xx) xxxxx-xxxx" onkeydown="return mascararTelefone(event)" required>
                </div>
                <div class="formularioCampo">
                    <label for="termos">Eu concordo com <a href="#">termos de serviço.</a></label>
                    <input type="checkbox" name="termos" id="termos" required>
                </div>
                <div class="formularioCampo" id="botaoFormulario">
                    <input class="botaoFormulario" type="submit" value="Enviar!">
                </div>              
            </form>
        </div>
    </div>  
    <footer>
        <a href="#"><img src="img/iconInsta.png" alt=""></a>
        <a href="#"><img src="img/iconFace.png" alt=""></a>
        <a href="#"><img src="img/YouTube.png" alt=""></a>
    </footer> 
</body>
</html>