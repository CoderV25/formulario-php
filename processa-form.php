<?php

//verifica se o formulário foi enviado em método Post

if($_SERVER["REQUEST_METHOD"]== "POST"){

    //Funcção para limpar dados
    function limpar_dado($dado){
        $dado = trim($dado); //Remove os espaços extras
        $dado = stripslashes($dado); //Remove barras invertidas 
        $dado = htmlspecialchars($dado); //Converte caracteres especiais em HTML entities
        return $dado;
    }

//Coletando os dados do formulário usando $_POST

//Campo de Dados Gerais
$nome = limpar_dado(dado: $_POST['nome'] ?? 'Não informado' );
$data_nascimento = limpar_dado(dado: $_POST['data_nascimento'] ?? 'Não informado');
$cpf = limpar_dado(dado: $_POST['cpf'] ?? 'Não informado' );

//Campo de Endereço
$tipo_endereco = limpar_dado(dado: $_POST['tipo_endereco'] ?? 'Não informado' );
$logradouro_endereco = limpar_dado(dado: $_POST['logradouro_endereco'] ?? 'Não informado' );
$numero_endereco = limpar_dado(dado: $_POST['numero_endereco'] ?? 'Não Informado' );
$complemento_endereco = limpar_dado(dado: $_POST['complemento_endereco'] ?? 'Não informado' );

//Campo Fale Conosco
$mensagem = limpar_dado(dado: $_POST['mensagem'] ?? '');

//Aqui vamos apenas exibir os dados na tela
    echo "<h1>Dados Recebidos com Sucesso!</h1>";
    echo "<p><strong>Nome:</strong> " . $nome . "</p>";

    if (!empty($data_nascimento)) {
    // Se a data NÃO estiver vazia, formata para dia/mês/ano
    $data_formatada = date('d/m/Y', strtotime($data_nascimento));
    echo "<p><strong>Data de Nascimento:</strong> " . $data_formatada . "</p>";
    } else {
    // Se estiver vazia, avisa que não foi informada
    echo "<p><strong>Data de Nascimento:</strong> Não informada</p>";
    }

    echo "<p><strong>CPF:</strong> " . $cpf . "</p>";
    
    echo "<h3>Endereço: </h3>";
    echo "<p><strong>Tipo: </strong> " . $tipo_endereco . "</p>";
    echo "<p><strong>Logradouro: </strong> " . $logradouro_endereco . ", " . $numero_endereco . "</p>";
    echo "<p><strong>Complemento: </strong> " . $complemento_endereco . "</p>";

    echo "<h3>Mensagem: </h3>";
    echo "<p>" . $mensagem . "</p>";

    echo "<br><a href='formulario.html'>Voltar</a>";
    
} else {
    // Se alguém tentar abrir o arquivo PHP diretamente sem enviar o formulário
    echo "Erro: Acesso inválido via navegador direto. Por favor, preencha o formulário.";
}
?>
