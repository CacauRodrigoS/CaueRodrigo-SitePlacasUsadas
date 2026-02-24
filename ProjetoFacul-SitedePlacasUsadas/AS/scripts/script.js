function abrirModal(placa){
    let texto1 = document.getElementById("texto1");
    let texto2 = document.getElementById("texto2");
    let texto3 = document.getElementById("texto3");
    switch (placa){
        case 'RTX 5090':
            texto1.innerHTML = "RTX 5090";
            texto2.innerHTML = "Placa HighEnd muito forte pra rodar de tudo!";
            texto3.innerHTML = "Preço: R$11.999,00";
            break;
        case 'RTX 5070':
            texto1.innerHTML = "RTX 5070";
            texto2.innerHTML = "Placa muito forte pra rodar de tudo!";
            texto3.innerHTML = "Preço: R$2.499,00";
            break;
        case 'RTX 4070':
            texto1.innerHTML = "RTX 4070";
            texto2.innerHTML = "Muito boa placa pra rodar bastante coisa!";
            texto3.innerHTML = "Preço: R$2.299,00";
            break;
        case 'RX 6600':
            texto1.innerHTML = "RX 6600";
            texto2.innerHTML = "Muito boa placa pra rodar bastante coisa, mas não tudo!";
            texto3.innerHTML = "Preço: R$849,00";
            break;
        case 'RX 590':
            texto1.innerHTML = "RX 590";
            texto2.innerHTML = "Placa de entrada muito bacana!";
            texto3.innerHTML = "Preço: R$449,00";
            break;
        case 'GEFORCE 1030':
            texto1.innerHTML = "GEFORCE 1030";
            texto2.innerHTML = "Placa de entrada pra dar vídeo (não é boa para jogos)!";
            texto3.innerHTML = "Preço: R$129,00";
            break;         
    }
    document.getElementById("modalSaibaMais").style.display="inline-block";
}

function fecharModal(){
    document.getElementById("modalSaibaMais").style.display="none";
}

function mascararTelefone(event) {
  let tecla = event.key; // Ler a tecla digitada pelo usuário
  let telefone = event.target.value.replace(/\D+/g, ""); // Se o que o usuário digitou for diferente de um número qualquer, trocar por um espaço em branco

  if (/^[0-9]$/i.test(tecla)) {
    telefone = telefone + tecla;
    let tamanho = telefone.length;

    if (tamanho >= 12) { // Se telefone com 12 ou mais caracteres, não faz mais nada
      return false;
    }

    if (tamanho > 10) { 
      telefone = telefone.replace(/^(\d\d)(\d{5})(\d{4}).*/, "($1) $2-$3");
    } else if (tamanho > 5) { 
      telefone = telefone.replace(/^(\d\d)(\d{4})(\d{0,4}).*/, "($1) $2-$3");
    } else if (tamanho > 2) { 
      telefone = telefone.replace(/^(\d\d)(\d{0,5})/, "($1) $2");
    } else {
      telefone = telefone.replace(/^(\d*)/, "($1");
    }

    event.target.value = telefone;
  }

  if (!["Backspace", "Delete", "Tab"].includes(tecla)) {
    return false;
  }
}

function validarSenha() {
  var senha  = document.getElementById("Senha1");
  var senha2 = document.getElementById("Senha2");

  if (senha.value != senha2.value) {
    senha2.setCustomValidity("Senhas diferentes!");
    senha2.reportValidity();
    return false;
  } else {
    senha2.setCustomValidity("");
    return true;
  }
}

/*
function mostrarMsgForm(){
  let usuinfos = new URLSearchParams(window.location.search);
  let nome = usuinfos.get('name');
  let email = usuinfos.get('email');
  let telefone = usuinfos.get('phone');

  if (nome && email && telefone){
    document.getElementById("mensagemFormularioPreenchido").innerHTML=`Obrigado, ${nome}! Suas informações foram recebidas! Entraremos em contato pelo seu email (${email}) ou pelo seu telefone (${telefone})!`
  } else {
    document.getElementById("mensagemFormularioPreenchido").innerHTML="Parece que aconteceu algum erro! Por favor, tente novamente."
  }
}
document.addEventListener('DOMContentLoaded', mostrarMsgForm);
*/