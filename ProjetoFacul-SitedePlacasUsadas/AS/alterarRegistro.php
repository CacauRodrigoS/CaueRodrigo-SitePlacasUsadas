<?php 
    session_start();
    if(!isset($_SESSION ['login'])){                      // Se ainda não houve login
        unset($_SESSION ['nao_autenticado']);
        unset($_SESSION ['mensagem_header'] ); 
        unset($_SESSION ['mensagem'] ); 
        header('location: /AS/index.html'); 
    }
?>
<?php require "conectarBD.php";  ?>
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
<?php

    $ID = $_GET["id"];

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("<strong> Falha de conexão: </strong>" . $conn->connect_error);
    }
    // Cria o comando SQL adequado para o SELECT
   $sqlSEL = "SELECT PlacaID, PlacaNOME, PlacaDESCRICAO, PlacaPRECO FROM Placas WHERE PlacaID = '$ID'";
   $result = $conn->query($sqlSEL); // Executa o comando SQL
   $conn->close(); // Encerra a conexão com o BD

   if ($result->num_rows > 0)
        while ($row = $result->fetch_assoc()) {
                           
        $nome = $row["PlacaNOME"];
        $descricao = $row["PlacaDESCRICAO"];
        $preco = $row["PlacaPRECO"];
            } else {
                echo "Não foram encontrados registros!";
            }
?>
<body>
    <div class="cabecalhoPrincipal">
        <img src="img/imagemCabecalhoPrincipal.png" alt="ícone planeta terra">
        <h1>PLACAS USADAS</h1>
     </div>
     <p>Funcionário: <?php echo $_SESSION ['login']?></p>
     <div class="menu">
         <a href="cadastroProdutos.php">Cadastro de Produtos</a>
         <a href="listaProdutos.php">Lista de Produtos</a>
         <a href="listaVendas.php">Lista de Vendas</a>
         <a id="botaoLogout" href="logout.php">Sair</a>
    </div>
    <div class="conteudoGeral">
        <h1>Altere o registro!</h1>
        <div class="formularioCadastro">
            <form method="POST" action="alterarRegistro_exe.php">
                <input type="hidden" name="id" value="<?php echo $ID ?>">
                <div class="todosOsCamposCadastro">
                    <div class="formularioCampoCadastro">
                            <h2>Digite o nome da placa!</h2>
                            <input type="text" name="name" id="name" value="<?php echo $nome?>" required>
                        </div>
                        <div class="formularioCampoCadastro">
                            <h2>Digite a descrição da placa!</h2>
                            <input type="text" name="descricao" id="descricao" value="<?php echo $descricao ?>">
                        </div>
                        <div class="formularioCampoCadastro">
                            <h2>Digite o preço da placa!</h2>
                            <input type="number" name="preco" id="preco" value="<?php echo $preco ?>" pattern="^\d{1,8}([.,]\d{1,2})?$" required>
                        </div>
                        <div class="formularioCampoCadastro">
                            <input id="botaoCadastrar" type="submit" value="Alterar">
                        </div>
                    </div>
            </form>
        </div>
    </div>
</body>
</html>