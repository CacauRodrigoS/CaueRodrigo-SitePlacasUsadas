 <?php
    session_start(); // informa ao PHP que iremos trabalhar com sessão
    require 'conectarBD.php';

    // Cria conexão
    $conn = new mysqli($servername, $username, $password, $database);

    // Verifica conexão 
    if ($conn->connect_error) {
        die("<strong> Falha de conexão: </strong>" . $conn->connect_error);
    }

    $login = $conn->real_escape_string($_POST['login']); 
    $senha   = $conn->real_escape_string($_POST['senha']);
    
    // Faz Select na Base de Dados
    $sql = "SELECT UsuarioID, UsuarioNOME, UsuarioCARGO FROM Usuarios WHERE UsuarioNOME = '$login' AND UsuarioSENHA = md5('$senha')";
    
    if ($result = $conn->query($sql)) {
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $_SESSION ['login']  = $login;
            $_SESSION ['UsuarioID']  = $row ['UsuarioID'];
            $_SESSION ['UsuarioNOME'] = $row ['UsuarioNOME'];
            $_SESSION ['UsuarioCARGO'] = $row ['UsuarioCARGO'];
            unset($_SESSION['nao_autenticado']);
            unset($_SESSION ['mensagem_header'] ); 
            unset($_SESSION ['mensagem'] );
            unset($_SESSION ['mensagem2'] );  
            header('location: /AS/listaProdutos.php');
            exit();
            
        }else{
            $_SESSION ['nao_autenticado'] = true;
            $_SESSION ['mensagem_header'] = "Login";
            $_SESSION ['mensagem']        = "ERRO: Login ou Senha inválidos.";
            header('location: /AS/index.html');
            exit();
        }
    }
    else {
        echo "Erro ao acessar o BD: " . mysqli_error($conn);
    }
    $conn->close();  //Encerra conexao com o BD
?>


