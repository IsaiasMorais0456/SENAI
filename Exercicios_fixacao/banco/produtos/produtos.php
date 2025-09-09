<?php

session_start();
include "banco.php";

if (array_key_exists('nome', $_POST) && $_POST['nome'] != ''){
    $produto = [];
    $produto['nome'] = $_POST['nome'] ?? '';

    if (array_key_exists('preco', $_POST)){
        $produto['preco'] = $_POST['preco'] ?? '';
    }

    if (array_key_exists('quantidade', $_POST)){
        $produto['quantidade'] = $_POST['quantidade'];
    }else{
        $produto['quantidade'] = '';
    }

    try {
        gravar_produto($conexao, $produto);
        $_SESSION['lista_produtos'][] = $produto;
        $_SESSION['sucesso'] = 'Produto cadastrado com sucesso!';
    } catch (Throwable $e) {
        $_SESSION['erro'] = $e->getMessage();
    }
}

include "template.php";

