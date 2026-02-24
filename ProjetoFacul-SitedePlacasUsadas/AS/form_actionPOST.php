<?php
   require "conectarBD.php";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("<strong> Falha de conexão: </strong>" . $conn->connect_error);
    }

   // Coleta os dados do formulário e os atribui à variáveis
   $nome    = $_POST["name"];
   $email   = $_POST["email"];
   $celular = $_POST["phone"];
   $data    = $_POST["data_nasc"];
   $senha   = $_POST["senha"];
   $cargo = $_POST ["cargos"];  
   // Separa ano, mês e dia de $data
   list($ano, $mes, $dia) = explode('-', $data);
   // Formata data: dia, mês e ano
   $aniversario = $dia . '/' . $mes . '/' . $ano; 
    // Descobre a unix timestamp da data de nascimento da pessoa
   $hoje = mktime(0,0,0, date('m'), date('d'), date('Y'));
   $nascimento = mktime( 0, 0, 0, $mes, $dia, $ano);
   $idade = floor((((($hoje - $nascimento) / 60) / 60) / 24) / 365.25);
   // Faz a conexão com o Banco de Dados
   require "conectarBD.php";
   // Montagem do código pra inserir os dados no BD
   $sqlINS = "INSERT INTO Usuarios (UsuarioNOME, UsuarioEMAIL, UsuarioDATA, UsuarioFONE, UsuarioSENHA, UsuarioCARGO)
   VALUES ('$nome', '$email', '$data', '$celular', md5('$senha'), '$cargo')";
   // Executa o código e testa se o comando foi bem sucedido
   if ($conn->query($sqlINS) === TRUE) {
        echo "<p>Registro excluído com sucesso!</p>";
        header('location: /AS/login.html');
        exit();
    } else {
         echo "<p>Erro: " . $sqlINS . "" . $conn->error . "</p>";
        header('location: /AS/login.html');
        exit();
    }
   $conn->close(); // Encerra a conexão com o BD
?>