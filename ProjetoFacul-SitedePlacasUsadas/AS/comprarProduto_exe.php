<?php require "conectarBD.php";  ?>
<?php
    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("<strong> Falha de conexão: </strong>" . $conn->connect_error);
    }

    $ID = $_POST ["id"];
    $ClienteNOME = $_POST["name"];
    $ClienteEMAIL = $_POST["email"];
    $ClienteFONE = $_POST["phone"];

    $sqlINS = "INSERT INTO VENDAS (VendaClienteNOME, VendaClienteEMAIL, VendaClienteFONE, VendaPlacaID, VendaSTATUS) VALUES ('$ClienteNOME', '$ClienteEMAIL', '$ClienteFONE', '$ID', '2' )";
    // Executa o código e testa se o comando foi bem sucedido
    if ($conn->query($sqlINS) === TRUE) {
        echo "<p>Registro gravado com sucesso</p>";
        header('location: /AS/confirmacaoCompra.html');
        exit();
    } else {
         echo "<p>Erro: " . $sqlINS . "" . $conn->error . "</p>";
        header('location: /AS/index.html');
        exit();
    }
    $conn->close(); // Encerra a conexão com o BD
?>