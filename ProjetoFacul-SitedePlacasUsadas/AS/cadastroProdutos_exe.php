<?php
    require "verificarLogin.php";
    require "conectarBD.php";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("<strong> Falha de conexão: </strong>" . $conn->connect_error);
    }

    $nome    = $_POST["name"];
    $descricao   = $_POST["descricao"];
    $preco = $_POST["preco"];

    $sqlINS = "INSERT INTO Placas (PlacaNOME, PlacaDESCRICAO, PlacaPRECO)
    VALUES ('$nome','$descricao','$preco')";
    // Executa o código e testa se o comando foi bem sucedido
    if ($conn->query($sqlINS) === TRUE) {
        header('location: /AS/listaProdutos.php');
        exit();
        echo "Registro gravado com sucesso";
    } else {
        header('location: /AS/cadastroProduto.php');
        exit();
        echo "Erro: " . $sqlINS . "" . $conn->error;
    }
    $conn->close(); // Encerra a conexão com o BD
?>