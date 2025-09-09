<h1>CALCULADORA</h1>

<form action="resultado.php" method="POST">
    <input type="number" name="numero1" placeholder="Digite o primeiro número">
    <input type="number" name="numero2" placeholder="Digite o segundo número">
    <select name="operacao">
        <option value="soma">Soma</option>
        <option value="subtracao">Subtração</option>
        <option value="multiplicacao">Multiplicação</option>
        <option value="divisao">Divisão</option>
    </select>
    <input type="submit" value="Calcular">
</form>
