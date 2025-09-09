<?php
$peso = 70; // peso em kg
$altura = 1.75; // altura em metros
$imc = $peso / ($altura * $altura); // cálculo do IMC
if ($imc < 18.5) {
    echo "Abaixo do peso! <br>";
} elseif ($imc >= 18.5 && $imc < 24.9) {
    echo "Peso normal! <br>";
} elseif ($imc >= 25 && $imc < 29.9) {
    echo "Sobrepeso! <br>";
} else {
    echo "Obesidade! <br>";
}

?>