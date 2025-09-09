<form method='post' action='ex4.php'>
    <input type='text' name='nome' placeholder='Digite seu nome'><br>
    <input type='number' name='idade' placeholder='Digite sua idade'><br>
    <input type='submit' value='Verificar'>
</form>

<?php
if(isset($_POST['nome']) && isset($_POST['idade'])) {
$nome = $_POST['nome'];
$idade = (int)$_POST['idade'];

if($idade >= 18) {
    echo "Olá $nome, você é maior de idade!";
} else {
    echo "Olá $nome, você é menor de idade!";
    }
}
?>