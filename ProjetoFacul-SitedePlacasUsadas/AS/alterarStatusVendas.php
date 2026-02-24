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
   $sqlSEL = "SELECT VendaID, VendaClienteNOME, VendaClienteEMAIL, VendaClienteFONE,
   VendaPlacaID FROM Vendas WHERE VendaID = '$ID'";
   $result = $conn->query($sqlSEL); // Executa o comando SQL
   $conn->close(); // Encerra a conexão com o BD

   if ($result->num_rows > 0)
        while ($row = $result->fetch_assoc()) {
                           
        $nomeCliente = $row["VendaClienteNOME"];
        $emailCliente = $row["VendaClienteEMAIL"];
        $foneCliente = $row["VendaClienteFONE"];
        $placaCliente = $row["VendaPlacaID"];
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
        <h1>Alterar o Status!</h1>       
        <h2>Confirme os dados:</h2>
        <div class="listaExcluirDados">
            <ul>
                <li><strong>Nome do Cliente:</strong> <?php echo $nomeCliente ?></li>
                <li><strong>Email do Cliente:</strong> <?php echo $emailCliente ?></li>
                <li><strong>Telefone do Cliente: </strong> <?php echo $foneCliente ?></li>
                <li><strong>ID da placa desejada: </strong> <?php echo $placaCliente ?></li>
            </ul>
        </div>
        <form method="POST" action="alterarStatusVendas_exe.php">
            <input type="hidden" name="id" value="<?php echo $ID ?>">
            <div class="alterarStatus">
                <label for="status">Escolha o status:</label>
                <select name="status" id="status">
                    <option value="1">Finalizado!</option>
                    <option value="2">Em andamento</option>
                    <option value="3">Cancelado!</option>
                </select>
            </div>
            <div class="botaoExcluirRegistro">          
                <input id="botaoAlterarStatus" type="submit" value="Alterar Status">
            </div>
        </form>
    </div>
</body>
</html>