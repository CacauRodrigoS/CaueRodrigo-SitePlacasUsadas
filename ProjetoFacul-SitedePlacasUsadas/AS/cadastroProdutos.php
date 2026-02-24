<?php 
    session_start();
    if(!isset($_SESSION ['login'])){                      // Se ainda não houve login
        unset($_SESSION ['nao_autenticado']);
        unset($_SESSION ['mensagem_header'] ); 
        unset($_SESSION ['mensagem'] ); 
        header('location: /AS/index.html'); 
    }
?>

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
<body>
    <div class="cabecalhoPrincipal">
        <img src="img/imagemCabecalhoPrincipal.png" alt="ícone planeta terra">
        <h1>PLACAS USADAS</h1>
     </div>
     <p>Usuário: <?php echo $_SESSION ['login']?></p>
     <div class="menu">
         <a href="listaUsuarios.php">Lista de Usuários</a>
         <a href="listaProdutos.php">Lista de Produtos</a>
         <a href="listaVendas.php">Lista de Vendas</a>
         <a id="botaoLogout" href="logout.php">Sair</a>
    </div>
    <div class="conteudoGeral">
        <h1>Cadastre um produto!</h1>
        <div class="formularioCadastro">
            <form method="POST" action="cadastroProdutos_exe.php">
                <div class="todosOsCamposCadastro">
                    <div class="formularioCampoCadastro">
                        <h2>Digite o nome da placa!</h2>
                        <input type="text" name="name" id="name" placeholder="RX7600, RTX5050" required>
                    </div>
                    <div class="formularioCampoCadastro">
                        <h2>Digite a descrição da placa!</h2>
                        <input type="text" name="descricao" id="descricao" placeholder="Placa muito forte! 8GB de VRAM!">
                    </div>
                    <div class="formularioCampoCadastro">
                        <h2>Digite o preço da placa!</h2>
                        <input type="number" name="preco" id="preco" placeholder="ex: 1234.99; 1234,99" pattern="^\d{1,8}([.,]\d{1,2})?$" required>
                    </div>
                    <div class="formularioCampoCadastro">
                        <input id="botaoCadastrar" type="submit" value="Cadastrar!">
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>