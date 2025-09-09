<?php
session_start(); 
include "banco.php";
include "ajudantes.php";

if (array_key_exists('limpar', $_POST)) {
	unset($_SESSION['lista_tarefas']);
	header('Location: tarefas.php');
	exit;
}

if (array_key_exists('nome', $_POST) && $_POST['nome'] != ''){
    $tarefa = [];

    $tarefa['nome'] = $_POST['nome'];

    if (array_key_exists('descricao', $_POST)){
        $tarefa['descricao'] = $_POST['descricao'];
    } else{
        $tarefa['descricao'] = '';
    }

    if (array_key_exists('prazo', $_POST)) {
        $tarefa['prazo'] = traduz_data_para_banco($_POST['prazo']);
    } else {
        $tarefa['prazo'] = '';
    }

    if (array_key_exists('prioridade', $_POST)) { 
        $tarefa['prioridade'] = $_POST['prioridade'];
    } else {
        $tarefa['prioridade'] = '';
    }
    $tarefa['concluida'] = $_POST['concluida'] ?? 0;
    if (array_key_exists('concluida', $_POST)){
        $tarefa['concluida'] = 1;
    } else{
        $tarefa['concluida'] = 0;
    }
    gravar_tarefa($conexao, $tarefa);

    $_SESSION['lista_tarefas'][] = $tarefa;
    
}

$lista_tarefas = buscar_tarefas($conexao);

if (array_key_exists('lista_tarefas', $_SESSION)) {
    $lista_tarefas = $_SESSION['lista_tarefas'];
} else{
    $lista_tarefas = [];
}
include "template.php";

?>