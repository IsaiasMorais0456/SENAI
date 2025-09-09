<?php

function media($a, $b, $c) {
    $soma = soma($a, $b, $c);

    foreach ($nota as $notas) {
        $soma += $notas;
    }
    $media = $soma / count($nota);
    return $media;
}



?>