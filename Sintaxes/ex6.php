<form method='post' action='ex6.php'>
    <input type='number' name='nota1' placeholder='Insira a primeira nota'><br>
    <input type='number' name='nota2' placeholder='Insira a segunda nota'><br>
    <input type='number' name='nota3' placeholder='Insira a terceira nota'><br>
    <input type='submit' value='Calcular'>
</form>

<?php
    $nota1 = $_POST['nota1'] ?? 0;
    $nota2 = $_POST['nota2'] ?? 0;
    $nota3 = $_POST['nota3'] ?? 0;

    $media = ($nota1 + $nota2 + $nota3) / 3;

    echo "A média das notas é: $media <br>";

    if($media >= 7){
        echo " Aprovado";
    }elseif($media >= 5){
        echo " Recuperação";
    }else{
        echo " Reprovado";
    }


?>