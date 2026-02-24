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
<?php
    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("<strong> Falha de conexão: </strong>" . $conn->connect_error);
    }

    $ID = $_POST ["id"];
    $NovoNOME = $_POST["name"];
    $NovaDESCRICAO = $_POST["descricao"];
    $NovoPRECO = $_POST["preco"];

    $sqlINS = "UPDATE Placas SET PlacaNOME = '$NovoNOME', PlacaDESCRICAO = '$NovaDESCRICAO', PlacaPRECO = '$NovoPRECO' WHERE PlacaID='$ID'";
    // Executa o código e testa se o comando foi bem sucedido
    if ($conn->query($sqlINS) === TRUE) {
        echo "<p>Registro gravado com sucesso</p>";
        header('location: /AS/listaProdutos.php');
        exit();
    } else {
         echo "<p>Erro: " . $sqlINS . "" . $conn->error . "</p>";
        header('location: /AS/listaProdutos.php');
        exit();
    }
    $conn->close(); // Encerra a conexão com o BD
?>