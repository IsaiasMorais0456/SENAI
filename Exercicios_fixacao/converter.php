<h1>Resultado</h1>
<?php
$historico = array();

    $temperatura = $_POST['temperatura'];
    $unidade = $_POST['unidade'];

    if($unidade == 'celsius'){
        $resultado = ($temperatura * 9/5) + 32;
        echo "A temperatura em Fahrenheit é: $resultado";
    }else{
        $resultado = ($temperatura - 32) * 5/9;
        echo "A temperatura em Celsius é: $resultado";
    }
    $_SESSION['historico'] = $historico;
    $_SESSION['historico'][] = $resultado;
    if(count($_SESSION['historico']) > 3){
        array_shift($_SESSION['historico']);
    }
#armazenar os 3 ultimos resultados com o auxilio do elemento session


echo "<h2>Histórico de conversões</h2>";
echo "<ul>";
foreach($historico as $item){
    echo "<li>$item</li>";
}

?>