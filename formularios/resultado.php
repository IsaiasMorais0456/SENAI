<?php

$numero1 = $_POST['numero1'];
$numero2 = $_POST['numero2'];
$operacao = $_POST['operacao'];

switch($operacao) {
    case 'soma':
        $resultado = $numero1 + $numero2;
        break;
    case 'subtracao':
        $resultado = $numero1 - $numero2;
        break;
    case 'multiplicacao':
        $resultado = $numero1 * $numero2;
        break;
    case 'divisao':
        $resultado = $numero1 / $numero2;
        break;
    default:
        $resultado = 'Operação inválida';
        break;
}

echo "O resultado da operação é: " . $resultado;

    echo "<br>";
?>