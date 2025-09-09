<h1>Resultado</h1>
<?php

$numero1 = $_POST['numero1'];
$numero2 = $_POST['numero2'];

if($_POST['operacao'] == 'soma'){
    $resultado = $numero1 + $numero2;
}elseif($_POST['operacao'] == 'subtracao'){
    $resultado = $numero1 - $numero2;
}elseif($_POST['operacao'] == 'multiplicacao'){
    $resultado = $numero1 * $numero2;
}elseif($_POST['operacao'] == 'divisao'){
    $resultado = $numero1 / $numero2;
}

echo "O resultado da operação é: " . $resultado;

?>