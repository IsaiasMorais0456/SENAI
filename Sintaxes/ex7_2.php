<?php
if(isset($_GET['user']) && isset($_GET['pass'])) {
    $user = $_GET['user'];
    $pass = $_GET['pass'];

    if($user == "admin" && $pass == "123") {
        echo "<div style='color:green'>Bem-vindo, admin!</div>";
    } else {
        echo "<div style='color:red'>Acesso negado!</div>";
    }
}
?>
