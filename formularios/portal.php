<?php
session_start(){
    $_SESSION['usuario'] = $_POST['usuario'];
    $_SESSION['logado'] = true;
}

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];


if($usuario == 'admin' && $senha == '123' ){
    echo "Bem-vindo ao portal, " . $usuario;
} else {
    echo "Usuário ou senha inválidos";
}

?>