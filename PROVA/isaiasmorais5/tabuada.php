<form action="tabuada.php" method="post"> <!-- Formulario pra receber o numero que o usuario quer a tabuada -->
  <label for="numero">Número:</label>
  <input type="number" id="numero" name="numero" required>
  <br>
  <input type="submit" value="Calcular Tabuada">
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    function calcularTabuada($numero) { // Função pra calcular a tabuada do numero fornecido
        $tabuada = []; // Tabuada inicializa com um vetor vazio
        for ($i = 1; $i <= 10; $i++) { //for para percorrer de 1 a 10 e calcular o resultado da multiplicação
            $tabuada[] = "$numero x $i = " . ($numero * $i); // Adiciona cada linha da tabuada ao vetor
        }
        return $tabuada;
    }
    $numero = $_POST['numero'];
    $tabuada = calcularTabuada($numero);
    echo "Tabuada do $numero:<br>";
    foreach ($tabuada as $linha) { // Percorre o vetor e exibe cada linha da tabuada
        echo $linha . "<br>";
    }
}
?>