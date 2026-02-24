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
   $sqlSEL = "SELECT UsuarioID, UsuarioNOME, UsuarioEMAIL, UsuarioDATA, UsuarioFONE, UsuarioCARGO FROM Usuarios";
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
         <a class="ativo" href="listaUsuarios.php">Lista de Usuários</a>
         <a href="listaProdutos.php">Lista de Produtos</a>
         <a href="listaVendas.php">Lista de Vendas</a>
         <a id="botaoLogout" href="logout.php">Sair</a>
    </div>
    <div class="conteudoGeral">
        <h1>Lista Usuários</h1>
        <div class="tabelaProdutos">
            <table>
               <tr>
                  <th>ID</th>
                  <th>Nome</th>
                  <th>Email</th>
                  <th>Data de Nascimento</th>
                  <th>Telefone</th>
                  <th>Cargo</th>
               </tr>
                  <?php 
                     if ($result->num_rows > 0)
                        while ($row = $result->fetch_assoc()) {
                           echo "<tr>";
                           echo "<td>$row[UsuarioID]</td>";
                           echo "<td>$row[UsuarioNOME]</td>";
                           echo "<td>$row[UsuarioEMAIL]</td>";
                           echo "<td>$row[UsuarioDATA]</td>";
                           echo "<td>$row[UsuarioFONE]</td>";
                           if ($row["UsuarioCARGO"]==1){
                            echo"<td>Gerente</td>";
                           } elseif($row["UsuarioCARGO"]==2) {
                                echo "<td>Funcionário</td>";
                           } else {
                             echo "<td>Cargo desconhecido</td>";
                           }                            
                        } else {
                           echo "Não foram encontrados registros!";
                        }
                  ?>
            </table>  
         </div>
         <div class="botaoAdicionarRegistro">
            <a href="cadastrarFuncionario.php"><img src="img/iconAdicionar.png" alt="Botão de adicionar registro" title="Adicionar registro"></a>
         </div>   
    </div>
</body>
</html>