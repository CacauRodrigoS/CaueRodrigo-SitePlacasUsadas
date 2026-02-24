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
    require "conectarBD.php";  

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
     <div class="menu">
        <a href="index.html">Página Principal</a>
        <a class="ativo" href="products.php">Produtos</a>
        <a href="login.html">Login</a>
        <a href="about.html">Sobre</a>
    </div>
    <div class="conteudoGeral">
        <h1>Todos os nossos produtos!!</h1>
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
                           echo "<td>$row[PlacaNOME]</th>";
                           echo "<td>$row[PlacaDESCRICAO]</th>";
                           echo "<td>$row[PlacaPRECO]</th>";
                           echo "<td><a href='comprarProduto.php?id=$row[PlacaID]'><img class='imgTabelaProdutos' src='img/iconComprar.png' alt='Comprar produto' title ='Comprar produto'></a></td>";
                           echo "</tr>";               
                        } else {
                           echo "Não foram encontrados registros!";
                        }
                  ?>
            </table>  
         </div> 
    </div>
    <footer>
        <a href="#"><img src="img/iconInsta.png" alt=""></a>
        <a href="#"><img src="img/iconFace.png" alt=""></a>
        <a href="#"><img src="img/YouTube.png" alt=""></a>
    </footer>
</body>
</html>