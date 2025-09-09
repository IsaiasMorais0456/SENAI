<?php


function soma($a, $b, $c) {
    $soma = $a + $b +$c;
    return $soma;
}
function media($a, $b, $c) {
    $soma = soma($a, $b, $c);
    $media = $soma / 3;
    return $media;
}
echo "A soma dos três números é: ". soma(10, 2.5, 3.0) . "<br>";
echo "A média dos três números é: ". media(10, 2.5, 3.0) . "<br>";
if (media(10, 2.5, 3.0) >= 7) {
    echo "Aprovado! <br>";
} elseif (media(10, 2.5, 3.0) >= 5) {
    echo "Recuperação! <br>";
} else {
    echo "Reprovado! <br>";
}


?>