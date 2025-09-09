<?php
$bdServidor = "127.0.0.1"; // localhost
$bdUsuario = 'root'; // aparentemente o meu nome de usuario
$bdSenha = ''; // senha vazia
$bdBanco = 'cadastroprodutos'; // nome do meu banco

$conexao = mysqli_connect($bdServidor, $bdUsuario, $bdSenha, $bdBanco);

if(mysqli_connect_errno()) { // Verifica se a conexão foi bem-sucedida
    echo "Problemas para conectar no banco. Erro: ";
    echo mysqli_connect_error();
    die(); // Encerra a execução do script
}

function buscar_produtos($conexao) { // Incluir arquivo de conexão
    $sql = "SELECT * FROM produtos";
    $result = mysqli_query($conexao, $sql);
    return $result;
}

function gravar_produto($conexao, $produto) {
    // Validação e normalização
    $nome = isset($produto['nome']) ? trim($produto['nome']) : '';
    $preco = isset($produto['preco']) ? str_replace(',', '.', trim($produto['preco'])) : '';
    $quantidade = isset($produto['quantidade']) ? trim($produto['quantidade']) : '';

    if ($nome === '' || $preco === '' || $quantidade === '') {
        throw new InvalidArgumentException('Campos obrigatórios ausentes: nome, preco, quantidade.');
    }

    if (!is_numeric($preco)) {
        throw new InvalidArgumentException('Preço inválido.');
    }

    if (!ctype_digit((string)$quantidade)) {
        throw new InvalidArgumentException('Quantidade inválida.');
    }

    $stmt = mysqli_prepare($conexao, "INSERT INTO produtos (nome, preco, quantidade) VALUES (?, ?, ?)");
    if ($stmt === false) {
        throw new RuntimeException('Falha ao preparar statement: ' . mysqli_error($conexao));
    }

    $precoFloat = (float)$preco;
    $quantidadeInt = (int)$quantidade;

    mysqli_stmt_bind_param($stmt, 'sdi', $nome, $precoFloat, $quantidadeInt);

    if (!mysqli_stmt_execute($stmt)) {
        $erro = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        throw new RuntimeException('Falha ao executar INSERT: ' . $erro);
    }

    mysqli_stmt_close($stmt);
}

function apagar_produto($conexao, $id){
    $sql = "DELETE FROM produtos WHERE id = $id";
    $result = mysqli_query($conexao, $sql);
    return $result;
}

// Removido bloco que executava INSERT automaticamente ao incluir este arquivo

