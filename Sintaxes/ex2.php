
<form method='post' action='ex1.php'>
    <input type='number' name='num1' placeholder='Digite o primeiro número'><br>
    <input type='number' name='num2' placeholder='Digite o segundo número'><br>

    <select name='Operacao'>
        <option value='soma'>Soma</option>
        <option value='subtracao'>Subtração</option>
        <option value='multiplicacao'>Multiplicação</option>
        <option value='divisao'>Divisão</option>
    </select>
    <input type='submit' value='Calcular'>
</form>

<?php
$num1 = $_POST['num1'] ?? 0;
$num2 = $_POST['num2'] ?? 0;
$operacao = $_POST['Operacao'] ?? 'soma';

if($operacao == 'soma'){
    $resultado = $num1 + $num2;
}elseif($operacao == 'subtracao'){
    $resultado = $num1 - $num2;
}elseif($operacao == 'multiplicacao'){
    $resultado = $num1 * $num2;
}elseif($operacao == 'divisao'){
    $resultado = $num1 / $num2;
}

echo "O resultado da operação é: $resultado";
?>