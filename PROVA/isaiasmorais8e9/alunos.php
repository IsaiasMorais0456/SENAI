<?php
session_start();
include "conexao.php"; //Necessário para conectar ao banco de dados

if (array_key_exists('nome', $_POST) && $_POST['nome'] != ''){ // pra ver se o cabra preencheu o nome
    $aluno = []; // Cria um vetor vazio pra guardar os dados do aluno
    $aluno['nome'] = $_POST['nome'] ?? '';

    if (array_key_exists('idade', $_POST)){
        $aluno['idade'] = $_POST['idade'] ?? '';
    }

    try { // Tenta gravar o aluno no banco de dados
        gravar_aluno($conexao, $aluno);
        $_SESSION['lista_alunos'][] = $aluno;
        $_SESSION['sucesso'] = 'Aluno cadastrado com sucesso!';
    } catch (Throwable $e) { //caso de pau ao gravar no banco de dados
        $_SESSION['erro'] = $e->getMessage(); // Armazena a mensagem de erro na sessão
    }
}
include "template.php"; // Inclui o template que tem o header e footer