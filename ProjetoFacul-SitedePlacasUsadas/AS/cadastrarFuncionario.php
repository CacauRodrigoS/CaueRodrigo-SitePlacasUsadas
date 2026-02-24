<?php 
    session_start();
    if(!isset($_SESSION ['login'])){                      // Se ainda não houve login
        unset($_SESSION ['nao_autenticado']);
        unset($_SESSION ['mensagem_header'] ); 
        unset($_SESSION ['mensagem'] );
        unset($_SESSION ['mensagem2'] );  
        header('location: /AS/index.html'); 
    }
    if ($_SESSION['UsuarioCARGO']!=1){
        header('location: /AS/listaProdutos.php');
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

<body>
    <div class="cabecalhoPrincipal">
        <img src="img/imagemCabecalhoPrincipal.png" alt="ícone planeta terra">
        <h1>PLACAS USADAS</h1>
     </div>
     <p>Usuário: <?php echo $_SESSION ['login']?></p> 
     <div class="menu">
        <a href="listaUsuarios.php">Lista de Usuários</a>
        <a href="listaProdutos.php">Lista de Produtos</a>
        <a href="listaVendas.php">Lista de Vendas</a>
        <a id="botaoLogout" href="logout.php">Sair</a>   
    </div>
    <div class="conteudoGeral">
        <h1>Cadastre-se!</h1>
        <div class="formulario">
            <form method="POST" action="form_actionPOST.php">
                <div class="formularioCampo">
                    <label for="cargos">Escolha o cargo:</label>
                    <select name="cargos" id="cargo">
                        <option value="1">Gerente</option>
                        <option value="2">Funcionário</option>
                    </select>
                </div>
                <div class="formularioCampo">
                    <label for="name"><img src="img/iconPessoa.png" alt="ícone de uma pessoa"></label>
                    <input type="text" name="name" id="name" placeholder="Digite seu nome!" required>
                </div>
                <div class="formularioCampo">
                    <label for="email"><img src="img/iconEmail.png" alt=""></label>
                    <input type="email" name="email" id="email" placeholder="Digite seu email!" required>
                </div>
                <div class="formularioCampo">
                    <label for="data_nasc"><img src="img/iconData.png" alt=""></label>
                    <input type="date" name="data_nasc" id="data_nasc" placeholder="Digite sua data de nascimento!" required>
                </div>
                <div class="formularioCampo">
                    <label for="phone"><img src="img/iconPhone.png" alt=""></label>
                    <input type="tel" name="phone" id="phone" pattern="\(\d{2}\)\s\d{4,5}-\d{4}$" placeholder="Digite seu telefone!" title="(xx) xxxxx-xxxx" onkeydown="return mascararTelefone(event)" required>
                </div>
                <div class="formularioCampo">
                    <label for="name"><img src="img/iconSenha.png" alt="ícone de uma pessoa"></label>
                    <input type="password" name="senha" id="Senha1" placeholder="Digite sua senha!" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,8}" title="Deve conter ao menos um número, uma letra maiúscula, uma letra minúscula, um caracter especial, e ter de 6 a 8 caracteres" required>
                </div>
                <div class="formularioCampo">
                    <label for="name"><img src="img/iconSenha.png" alt="ícone de uma pessoa"></label>
                    <input type="password" name="senha" id="Senha2" placeholder="Confirme sua senha!" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,8}" title="Deve conter ao menos um número, uma letra maiúscula, uma letra minúscula, um caracter especial, e ter de 6 a 8 caracteres" onkeyup="return validarSenha()" required>
                </div>
                <div class="formularioCampo" id="botaoFormulario">
                    <input class="botaoFormulario" type="submit" value="Enviar!">
                    <input class="botaoFormulario" type="reset" value="Limpar!">
                </div>
                
            </form>
        </div>
    </div>  
    <footer>
        <a href="#"><img src="img/iconInsta.png" alt=""></a>
        <a href="#"><img src="img/iconFace.png" alt=""></a>
        <a href="#"><img src="img/YouTube.png" alt=""></a>
    </footer> 
</body>
</html>