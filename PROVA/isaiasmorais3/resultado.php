<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Verifica se o formulário foi enviado via POST
    function somar($num1, $num2) { // Função para somar dois números
        return $num1 + $num2;
    }
    function subtrair($num1, $num2) { // Função para subtrair dois números
        return $num1 - $num2;
    }
    function multiplicar($num1, $num2) { // Função para multiplicar dois números
        return $num1 * $num2;
    }
    function dividir($num1, $num2) { // Função para dividir dois números
        if ($num2 == 0) {
            return "Erro: Divisão por zero."; // Evita divisão por zero
        }
        return $num1 / $num2;
    }
    $numero1 = $_POST['numero1'];
    $numero2 = $_POST['numero2'];
    $operacao = $_POST['operacao'];
    switch ($operacao) { // pra ver qual operação o usuario escolheu e chama a função correspondente
        case 'somar':
            echo "A soma de $numero1 e $numero2 é: " . somar($numero1, $numero2);
            break;
        case 'subtrair':
            echo "A subtração de $numero1 e $numero2 é: " . subtrair($numero1, $numero2);
            break;
        case 'multiplicar':
            echo "A multiplicação de $numero1 e $numero2 é: " . multiplicar($numero1, $numero2);
            break;
        case 'dividir':
            echo "A divisão de $numero1 e $numero2 é: " . dividir($numero1, $numero2);
            break;
        default:
            echo "Operação inválida.";
            break;
    }
}
?>