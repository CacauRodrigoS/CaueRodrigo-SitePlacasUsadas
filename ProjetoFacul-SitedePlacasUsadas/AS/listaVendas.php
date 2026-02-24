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
    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("<strong> Falha de conexão: </strong>" . $conn->connect_error);
    }
    // Cria o comando SQL adequado para o SELECT
   $sqlSEL = "SELECT VendaID, VendaClienteNOME, VendaClienteEMAIL, VendaClienteFONE, VendaPlacaID, VendaSTATUS FROM Vendas";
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
         <a href="listaProdutos.php">Lista de Produtos</a>
         <a class="ativo" href="listaVendas.php">Lista de Vendas</a>
         <a id="botaoLogout" href="logout.php">Sair</a>
    </div>
    <div class="conteudoGeral">
        <h1>Lista Vendas</h1>
        <div class="tabelaProdutos">
            <table>
               <tr>
                  <th>ID</th>
                  <th>Nome do Cliente</th>
                  <th>Email do Cliente</th>
                  <th>Telefone do Cliente</th>
                  <th>ID da Placa Desejada</th>
                  <th>Status da Negociação</th>
               </tr>
                  <?php 
                     if ($result->num_rows > 0)
                        while ($row = $result->fetch_assoc()) {
                           echo "<tr>";
                           echo "<td>$row[VendaID]</td>";
                           echo "<td>$row[VendaClienteNOME]</td>";
                           echo "<td>$row[VendaClienteEMAIL]</td>";
                           echo "<td>$row[VendaClienteFONE]</td>";
                           echo "<td>$row[VendaPlacaID]</td>";
                           if ($row["VendaSTATUS"]==1){
                            echo"<td>Finalizado!</td>";
                           } elseif($row["VendaSTATUS"]==2) {
                                echo "<td>Em andamento</td>";
                           } elseif($row["VendaSTATUS"]=3){
                             echo "<td>Cancelado!</td>";
                           } else {
                             echo "<td>Desconhecido</td>";
                           }                                  
                           echo "<td><a href='alterarStatusVendas.php?id=$row[VendaID]'><img class='imgTabelaProdutos' src='img/iconAlterar.png' alt='Alterar registro' title ='Alterar Registro'></a></td>";           
                        } else {
                           echo "Não foram encontrados registros!";
                        }
                  ?>
            </table>  
         </div>
    </div>
</body>
</html>