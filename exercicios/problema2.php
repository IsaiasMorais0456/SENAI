<?php

$nota1 = 10.0;
$nota2 = 2.5;
$nota3 = 3.0;
$soma = $nota1 + $nota2 + $nota3;
$media = $soma / 3;
echo "A soma das notas é: $soma <br>";
echo "A média das notas é: $media <br>";

if ($media >= 7) {
    echo "Aprovado! <br>";
} elseif ($media >= 5) {
    echo "Recuperação! <br>";
} else {
    echo "Reprovado! <br>";
}
?>