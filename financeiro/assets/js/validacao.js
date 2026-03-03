// Validação de Campos: Tela de Login!
function validarLogin(){
    if($("#email").val().trim() == ''){
        alert("Preencher o campo obrigatório E-MAIL DO USUÁRIO!");
        $("#email").focus();
        return false;
    }

    if($("#senha").val().trim() == ''){
        alert("Preencher o campo obrigatório SENHA!");
        $("#senha").focus();
        return false;
    }

    if($("#senha").val().trim().length < 6 || $("#senha").val().trim().length > 8){
        alert("A SENHA deve conter entre 6 e 8 caracteres!");
        $("#senha").focus();
        return false;
    }
}

// Validação de Campos: Tela de Cadastro de Conta!
function ValidarCadastro(){
    if($("#nome").val().trim() == ''){
        alert("Preencher o campo obrigatório NOME DO USUÁRIO!");
        $("#nome").focus();
        return false;
    }

    if($("#email").val().trim() == ''){
        alert("Preencher o campo obrigatório E-MAIL DO USUÁRIO!");
        $("#email").focus();
        return false;
    }

    if($("#senha").val().trim() == ''){
        alert("Preencher o campo obrigatório SENHA!");
        $("#senha").focus();
        return false;
    }

    if($("#repSenha").val().trim() == ''){
        alert("Preencher o campo obrigatório REPETIR SENHA!");
        $("#repSenha").focus();
        return false;
    }

    if($("#senha").val().trim().length < 6 || $("#senha").val().trim().length > 8){
        alert("A SENHA deve conter entre 6 e 8 caracteres!");
        $("#senha").focus();
        return false;
    }

    if($("#senha").val().trim() != $("#repSenha").val().trim()){
        alert("As SENHAS devem ser iguais!");
        $("#repSenha").focus();
        return false;
    }
}

// Validação de Campos: Tela Meus Dados!

function ValidarMeusDados(){
    if($("#nome").val().trim() == ''){
        alert("Preencher o campo obrigatório NOME DO USUÁRIO!");
        $("#nome").focus();
        return false;
    }

    if($("#email").val().trim() == ''){
        alert("Preencher o campo obrigatório E-MAIL DO USUÁRIO!");
        $("#email").focus();
        return false;
    }

    if($("#senha").val().trim() == ''){
        alert("Preencher o campo obrigatório SENHA!");
        $("#senha").focus();
        return false;
    }   
    
    if($("#senha").val().trim().length < 6 || $("#senha").val().trim().length > 8){
        alert("A SENHA deve conter entre 6 e 8 caracteres!");
        $("#senha").focus();
        return false;
    }    
}
// Validação de Campos: Tela Categoria Financeira!
function ValidarCategoria(){
    if($("#nome").val().trim() == ''){
        alert("Preencher o campo obrigatório NOME DA CATEGORIA FINANCEIRA!");
        $("#nome").focus();
        return false;
    }
}

// Validação de Campos: Tela Empresa!
function ValidarEmpresa(){
    if($("#nome").val().trim() == ''){
        alert("Preencher o campo obrigatório NOME DA EMPRESA!");
        $("#nome").focus();
        return false;
    }

    if($("#telefone").val().trim() == ''){
        alert("Preencher o campo obrigatório TELEFONE!");
        $("#telefone").focus();
        return false;
    }

    if($("#endereco").val().trim() == ''){
        alert("Preencher o campo obrigatório ENDEREÇO!");
        $("#endereco").focus();
        return false;
    }
}

// Validação de Campos: Tela Conta Bancária!
// Validação de Campos: Tela Conta Bancária!
function ValidarConta(){
    if($("input[name='banco']").val().trim() == ''){
        alert("Preencher o campo obrigatório NOME DO BANCO!");
        $("input[name='banco']").focus();
        return false;
    }

    if($("input[name='agencia']").val().trim() == ''){
        alert("Preencher o campo obrigatório NUM. DA AGÊNCIA!");
        $("input[name='agencia']").focus();
        return false;
    }

    if($("input[name='numero']").val().trim() == ''){
        alert("Preencher o campo obrigatório NUM. DA CONTA!");
        $("input[name='numero']").focus();
        return false;
    }

    if($("input[name='saldo']").val().trim() == ''){
        alert("Preencher o campo obrigatório SALDO!");
        $("input[name='saldo']").focus();
        return false;
    }
}

// Validação de Campos: Tela Realizar Movimento!
function ValidarRealizarMovimento(){
    if($("#tipo").val().trim() == ''){
        alert("Selecione um TIPO DE MOVIMENTO FINANCEIRO!");
        $("#tipo").focus();
        return false;
    }

    if($("#data").val().trim() == ''){
        alert("Selecione uma DATA!");
        $("#data").focus();
        return false;
    }

    if($("#valor").val().trim() == ''){
        alert("Preencher o campo obrigatório VALOR!");
        $("#valor").focus();
        return false;
    }

    if($("#categoria").val().trim() == ''){
        alert("Selecione uma CATEGORIA FINANCEIRA!");
        $("#categoria").focus();
        return false;
    }    

    if($("#empresa").val().trim() == ''){
        alert("Selecione uma EMPRESA!");
        $("#empresa").focus();
        return false;
    }    

    if($("#conta").val().trim() == ''){
        alert("Selecione uma CONTA BANCÁRIA!");
        $("#conta").focus();
        return false;
    }    
}

// Validação de Campos: Tela Consultar Movimento!
function ValidarConsultarMovimento(){
    if($("#tipoMov").val().trim() == ''){
        alert("Selecione um TIPO DE MOVIMENTO FINANCEIRO!");
        $("#tipoMov").focus();
        return false;
    }

    if($("#dtInicio").val().trim() == ''){
        alert("Selecione uma DATA DE INÍCIO!");
        $("#dtInicio").focus();
        return false;
    }

    if($("#dtFinal").val().trim() == ''){
        alert("Selecione uma DATA FINAL!");
        $("#dtFinal").focus();
        return false;
    }
}