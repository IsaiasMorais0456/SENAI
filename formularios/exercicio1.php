
<form action="exercicio1.php" method="GET">

    <label for="nome">Nome: </label>
    <input type="text" name="nome" id="nome">

    <label for="idade">Idade: </label>
    <input type="number" name="idade" id="idade">

    <button type="submit">Enviar</button>

</form>

<?php

$nome = $_GET['nome'];
$idade = $_GET['idade'];

echo "Nome: $nome <br>";
echo "Idade: $idade <br>";

?>













