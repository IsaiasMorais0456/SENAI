<?php
$metodo = $_SERVER['REQUEST_METHOD'];
$dados = ($metodo == 'GET') ? $_GET : $_POST;

if(isset($dados['nome']) && isset($dados['email'])) {
    $nome = htmlspecialchars($dados['nome']);
    $email = filter_var($dados['email'], FILTER_SANITIZE_EMAIL);
    $mensagem = isset($dados['mensagem']) ? htmlspecialchars($dados['mensagem']) : '';
    $metodoEscolhido = isset($dados['metodo']) ? $dados['metodo'] : $metodo;

    echo "<h3>Dados recebidos via " . $metodoEscolhido . "</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Campo</th><th>Valor</th></tr>";
    echo "<tr><td>Nome</td><td>" . $nome . "</td></tr>";
    echo "<tr><td>Email</td><td>" . $email . "</td></tr>";
    echo "<tr><td>Mensagem</td><td>" . $mensagem . "</td></tr>";
    echo "</table>";
} else {
    echo "Por favor, preencha pelo menos nome e email.";
}
?>