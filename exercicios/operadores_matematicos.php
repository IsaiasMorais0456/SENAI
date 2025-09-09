<?php 
/* 
    Declare variáveis para 3 notas;
    realize a soma dessas notas;
    encontre a média dessas notas;
*/
$nota1 = 10.0;
$nota2 = 2.5;
$nota3 = 3.0;
$soma = $nota1 + $nota2 + $nota3;
$media = $soma / 3;
echo "A soma das notas é: $soma <br>";
echo "A média das notas é: $media <br>";


/*
    com base na média obtida, informe se o aluno foi aprovado, reprovado ou se ficou de recuperação. 
    Considere que a média para aprovação é 7.0 e para recuperação é 5.0.
*/

if ($media >= 7) {
    echo "Aprovado! <br>";
} elseif ($media >= 5) {
    echo "Recuperação! <br>";
} else {
    echo "Reprovado! <br>";
}

/*
    Escreva um programa que converta minutos em horas, exemplo: 140 minutos = 2 horas e 20 minutos.
*/

$minutos = 140;
$horas = $minutos / 60;
$minutos_restantes = $minutos % 60;
echo "$minutos minutos = ". number_format($horas, 0) ." horas e $minutos_restantes minutos <br>";


$numero = 7;
$resto = $numero % 2;
if ($resto == 0) {
    echo "$numero é par <br>";
} else {
    echo "$numero é ímpar <br>";
}

?>