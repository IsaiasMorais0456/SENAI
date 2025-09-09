<h1>Resultado</h1>

<?php

$numero = $_POST['numero'];

if($numero == 1 || $numero == 0){
    echo "O número $numero não é primo";
}elseif($numero == 2){
    echo "O número $numero é primo";
}else{
    $primo = true;
    for($i = 2; $i < $numero; $i++){
        if($numero % $i == 0){
            echo "O número $numero não é primo";
            break;
        }else{
            echo "O número $numero é primo";
            break;
        }
    }
}
?>

