<form action="resultado.php" method="post">
    <label for="numero1">Número 1: </label>
    <input type="number" name="numero1" id="numero1">

    <label for="numero2">Número 2: </label>
    <input type="number" name="numero2" id="numero2">

    <label for="operacao">Operação: </label>
    <select name="operacao" id="operacao">
        <option value="soma">Soma</option>
        <option value="subtracao">Subtração</option>
        <option value="multiplicacao">Multiplicação</option>
        <option value="divisao">Divisão</option>
    </select>

    <button type="submit">Calcular</button>
</form>