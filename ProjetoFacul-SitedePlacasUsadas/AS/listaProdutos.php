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

<?php require "conectarBD.php";  ?>


<?php 
    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("<strong> Falha de conexão: </strong>" . $conn->connect_error);
    }
    // Cria o comando SQL adequado para o SELECT
   $sqlSEL = "SELECT PlacaID, PlacaNOME, PlacaDESCRICAO, PlacaPRECO FROM Placas";
   $result = $conn->query($sqlSEL); // Executa o comando SQL
   $conn->close(); // Encerra a conexão com o BD
?>
<body>
    <div class="cabecalhoPrincipal">
        <img src="img/imagemCabecalhoPrincipal.png" alt="ícone planeta terra">
        <h1>PLACAS USADAS</h1>
     </div>
     <p>Usuário: <?php echo $_SESSION ['login']?></p>
     <div class="menu">
         <a href="listaUsuarios.php">Lista de Usuários</a>
         <a class="ativo" href="listaProdutos.php">Lista de Produtos</a>
         <a href="listaVendas.php">Lista de Vendas</a>
         <a id="botaoLogout" href="logout.php">Sair</a>
    </div>
    <div class="conteudoGeral">
        <h1>Lista Produtos</h1>
        <div class="tabelaProdutos">
            <table>
               <tr>
                  <th>Nome</th>
                  <th>Descrição</th>
                  <th>Preço</th>
               </tr>
                  <?php 
                     if ($result->num_rows > 0)
                        while ($row = $result->fetch_assoc()) {
                           echo "<tr>";
                           echo "<td>$row[PlacaNOME]</td>";
                           echo "<td>$row[PlacaDESCRICAO]</td>";
                           echo "<td>$row[PlacaPRECO]</td>";
                           echo "<td><a href='alterarRegistro.php?id=$row[PlacaID]'><img class='imgTabelaProdutos' src='img/iconAlterar.png' alt='Alterar registro' title ='Alterar Registro'></a></td>";
                           echo "<td><a href='excluirRegistro.php?id=$row[PlacaID]'><img class='imgTabelaProdutos' src='img/iconExcluir.png' alt='Excluir registro' title='Excluir Registro'></a></td>";
                           echo "</tr>";           
                        } else {
                           echo "Não foram encontrados registros!";
                        }
                  ?>
            </table>  
         </div>
         <div class="botaoAdicionarRegistro">
            <a href="cadastroProdutos.php"><img src="img/iconAdicionar.png" alt="Botão de adicionar registro" title="Adicionar registro"></a>
         </div>   
    </div>
</body>
</html>