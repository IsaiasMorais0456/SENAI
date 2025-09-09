<?php
$bdServidor = "127.0.0.1"; // localhost
$bdUsuario = 'root'; // aparentemente o meu nome de usuario
$bdSenha = ''; // senha vazia
$bdBanco = 'prova_php'; // nome do meu banco


$conexao = mysqli_connect($bdServidor, $bdUsuario, $bdSenha, $bdBanco); // Conexão com o banco de dados

if(mysqli_connect_errno()) { // pra ver se a conexão foi bem-sucedida
    echo "Problemas para conectar no banco. Erro: ";
    echo mysqli_connect_error();
    die(); // Encerra a execução do script
}else {
    echo "Conexão bem-sucedida!";
}

function buscar_alunos($conexao) { // Incluir arquivo de conexão
    $sql = "SELECT * FROM alunos";
    $result = mysqli_query($conexao, $sql);
    return $result;
}


function gravar_aluno($conexao, $aluno) { // Função para gravar o aluno no banco de dados
    $nome = isset($aluno['nome']) ? trim($aluno['nome']) : ''; 
    $idade = isset($aluno['idade']) ? trim($aluno['idade']) : '';

    if ($nome === '' || $idade === '') { // Pra ver se não tem nenhum campo vazio
        throw new InvalidArgumentException('Campos obrigatórios ausentes: nome, idade.');
    }

    if (!is_numeric($idade)) { // Pra ver se a idade é um número
        throw new InvalidArgumentException('Idade inválida.');
    }

    $idade = (int)$idade; // Converte a idade para inteiro

    $stmt = mysqli_prepare($conexao, "INSERT INTO alunos (nome, idade) VALUES (?, ?)"); // Prepara a query para inserir o aluno no banco de dados

    if ($stmt === false) { // Pra ver se a query foi preparada corretamente
        throw new RuntimeException('Falha ao preparar statement: ' . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param($stmt, 'si', $nome, $idade); // Vai pegar os valores do nome e idade e vai inserir no banco de dados

    if (!mysqli_stmt_execute($stmt)) { // Pra ver se a execução da query foi bem-sucedida
        throw new RuntimeException('Falha ao executar statement: ' . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt); // Fecha a query
}