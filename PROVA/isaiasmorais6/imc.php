<form action="imc.php" method="post"> <!-- Formulario pra receber o peso e a altura do usuario -->
  <label for="peso">Peso (kg):</label>
  <input type="number" id="peso" name="peso" step="0.1" required>
  <br>
  <label for="altura">Altura (m):</label>
  <input type="number" id="altura" name="altura" step="0.01" required>
  <br>
  <input type="submit" value="Calcular IMC">
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    function calcularIMC($peso, $altura) { // Função pra calcular o IMC
        return $peso / ($altura * $altura);
    }
    $peso = $_POST['peso'];
    $altura = $_POST['altura'];

    if ($altura > 0) { // Verifica se a altura é maior que zero pra evitar divisão por zero
        $imc = calcularIMC($peso, $altura);
        echo "Seu IMC é: " . number_format($imc, 2); // Formata o IMC com 2 casas decimais
    } else {
        echo "Altura deve ser maior que zero.";
    }
}    