<form action="resultado.php" method="post"> <!-- Formulario pra receber os numeros e qual a operação que o usuario deseja fazer -->
  <label for="numero1">Número 1:</label>
  <input type="number" id="numero1" name="numero1" required>
  <br>
  <label for="numero2">Número 2:</label>
  <input type="number" id="numero2" name="numero2" required>
  <br>
  <input type="radio" id="somar" name="operacao" value="somar" checked>
  <label for="somar">Somar</label>
  <input type="radio" id="subtrair" name="operacao" value="subtrair">
  <label for="subtrair">Subtrair</label>
  <input type="radio" id="multiplicar" name="operacao" value="multiplicar">
  <label for="multiplicar">Multiplicar</label>
  <input type="radio" id="dividir" name="operacao" value="dividir">
  <label for="dividir">Dividir</label>
  <input type="submit" value="Calcular">
</form>