<?php
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    // Simulação de verificação de credenciais
    if($usuario === 'admin' && $senha === '123') { // Credenciais que o professor pediu
        $_SESSION['usuario'] = $usuario;
        echo "Login bem-sucedido!";
        exit();
    } else {
        echo "Credenciais inválidas.";
    }
}
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php'); // Redireciona para a página de login se não estiver autenticado
    exit();
}
?>