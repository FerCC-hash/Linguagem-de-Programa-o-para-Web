function validarForm() {
    var titulo = document.getElementById('titulo').value;
    var genero = document.querySelector("#genero").value;
    var classificacao = document.querySelector("#classificacao").value;
    var diretor = document.querySelector("#diretor").value;
    var lancamento = document.querySelector("#lancamento").value;
    var duracao = document.querySelector("#duracao").value;
    var capa = document.querySelector("#capa").value;

    var erros = [];
    var anoAtual = new Date().getFullYear();

    if(titulo.trim() == '') {
        erros.push("Informe o titulo!");
    } else if(titulo.length < 3) {
        erros.push("O titulo deve ter no minimo 3 caracteres!");
    } else if(titulo.length > 100) {
        erros.push("O titulo deve ter no maximo 100 caracteres!");
    }

    if(genero.trim() == '') {
        erros.push("Selecione o genero!");        
    }

    if(classificacao.trim() == '') {
        erros.push("Selecione a classificacao indicativa!");        
    }

    if(diretor.trim() == '') {
        erros.push("Informe o diretor!");
    } else if(diretor.length < 3) {
        erros.push("O nome do diretor deve ter no minimo 3 caracteres!");
    } else if(diretor.length > 70) {
        erros.push("O nome do diretor deve ter no maximo 70 caracteres!");
    }

    if(lancamento.trim() == '') {
        erros.push("Informe o ano de lancamento!");
    } else {
        var ano = parseInt(lancamento);
        if(ano < 1888) {
            erros.push("Ano de lancamento invalido! O cinema comecou em 1888.");
        } else if(ano > anoAtual) {
            erros.push("Ano de lancamento nao pode ser no futuro!");
        }
    }

    if(duracao.trim() == '') {
        erros.push("Informe a duracao do filme!");
    } else {
        var duracaoInt = parseInt(duracao);
        if(duracaoInt <= 0) {
            erros.push("A duracao deve ser maior que zero!");
        } else if(duracaoInt > 600) {
            erros.push("A duracao nao pode ultrapassar 600 minutos!");
        }
    }
    
    if(capa.trim() != '') {
        var urlPattern = /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/;
        if(!urlPattern.test(capa)) {
            erros.push("A URL da capa nao e valida!");
        }
    }

    if(erros.length > 0) {
        var divMsgErro = document.querySelector("#msgErroFront");
        if(!divMsgErro) {
            divMsgErro = document.createElement('div');
            divMsgErro.id = "msgErroFront";
            divMsgErro.style.cssText = "background: #fee; color: #e74c3c; padding: 10px; border-radius: 8px; margin-top: 15px; border-left: 4px solid #e74c3c;";
            document.querySelector('.form-section form').appendChild(divMsgErro);
        }
        divMsgErro.innerHTML = "<strong>Por favor, corrija os erros:</strong><br>" + erros.join("<br>");
        return false;
    }

    return true;
}

document.addEventListener('DOMContentLoaded', function() {
    var form = document.querySelector('.form-section form');
    if(form) {
        form.onsubmit = validarForm;
    }
});function validarForm() {
    var titulo = document.getElementById('titulo').value;
    var genero = document.querySelector("#genero").value;
    var classificacao = document.querySelector("#classificacao").value;
    var diretor = document.querySelector("#diretor").value;
    var lancamento = document.querySelector("#lancamento").value;
    var duracao = document.querySelector("#duracao").value;
    var capa = document.querySelector("#capa").value;

    var erros = [];
    var anoAtual = new Date().getFullYear();

    if(titulo.trim() == '') {
        erros.push("Informe o titulo!");
    } else if(titulo.length < 3) {
        erros.push("O titulo deve ter no minimo 3 caracteres!");
    }

    if(genero.trim() == '') {
        erros.push("Selecione o genero!");        
    }

    if(classificacao.trim() == '') {
        erros.push("Selecione a classificacao indicativa!");        
    }

    if(diretor.trim() == '') {
        erros.push("Informe o diretor!");
    } else if(diretor.length < 3) {
        erros.push("O nome do diretor deve ter no minimo 3 caracteres!");
    }

    if(lancamento.trim() == '') {
        erros.push("Informe o ano de lancamento!");
    } else {
        var ano = parseInt(lancamento);
        if(ano < 1888) {
            erros.push("Ano de lancamento invalido! O cinema comecou em 1888.");
        } else if(ano > anoAtual) {
            erros.push("Ano de lancamento nao pode ser no futuro!");
        }
    }

    if(duracao.trim() == '') {
        erros.push("Informe a duracao do filme!");
    } else {
        var duracaoInt = parseInt(duracao);
        if(duracaoInt <= 0) {
            erros.push("A duracao deve ser maior que zero!");
        } else if(duracaoInt > 600) {
            erros.push("A duracao nao pode ultrapassar 600 minutos!");
        }
    }
    
    if(capa.trim() != '') {
        var urlPattern = /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/;
        if(!urlPattern.test(capa)) {
            erros.push("A URL da capa nao e valida!");
        }
    }

    if(erros.length > 0) {
        var divMsgErro = document.querySelector("#msgErroFront");
        if(!divMsgErro) {
            divMsgErro = document.createElement('div');
            divMsgErro.id = "msgErroFront";
            divMsgErro.style.cssText = "background: #fee; color: #e74c3c; padding: 10px; border-radius: 8px; margin-top: 15px; border-left: 4px solid #e74c3c;";
            document.querySelector('.form-section form').appendChild(divMsgErro);
        }
        divMsgErro.innerHTML = "<strong>Por favor, corrija os erros:</strong><br>" + erros.join("<br>");
        return false;
    }

    return true;
}

document.addEventListener('DOMContentLoaded', function() {
    var form = document.querySelector('.form-section form');
    if(form) {
        form.onsubmit = validarForm;
    }
});