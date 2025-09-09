<?php
    for ($i = 0; $i < 10; $i++){
        echo $i . "<br>";
    }

    while ($i >= 1){
        echo $i . "<br>";
        $i--;
    }
    $nome = "Isaias queiroz pabo lirio";
    $j = 3;
    do {
        echo $nome . "<br>";
        $j--;
    } while ($j > 0);

    $contador = 0;
    $soma = 0;
    while ($contador <= 100){
        $soma += $contador;
        $contador++;
    }
    echo "A soma dos números de 0 a 100 é: $soma <br>";
    
    // Tabuada

    $numero = 2;
    $contador = 1;
    while ($contador <= 10) {
        $resultado = $numero * $contador;
        echo "$numero x $contador = $resultado <br>";
        $contador++;
    }
    $fatorial = 1;
    $numero = 5;
    for ($i = $numero; $i >=1; $i--){
        $fatorial *= $i;
    }
    echo "$numero! = $fatorial <br>";

    $par = 0;
    for ($cont = 1; $cont <= 50; $cont++){
        if ($cont % 2 == 0){
            echo "$cont é par <br>";
        }
        else {
            echo "$cont é ímpar <br>";
        }
    }
    $primo = 0;
    for ($cont = 1; $cont <= 50; $cont++){
        $primo = 0;
        for ($i = 1; $i <= $cont; $i++){
            if ($cont % $i == 0){
                $primo++;
            }
        }
        if ($primo == 2){
            echo "$cont é primo <br>";
        }
    }
?>