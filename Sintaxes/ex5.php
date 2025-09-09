<form method='post' action='ex5.php'>
    <input type='number' name='number' placeholder='Insira um número'><br>
    <input type='submit' value='Verificar'>
</form>

<table border="1">
    <tr>
        <th>Operação</th>
        <th>Resultado</th>
    </tr>
    <?php
        $numero = $_POST['number'];
        for($i = 1; $i <= 10; $i++) {
            $resultado = $numero * $i;
            echo "<tr>";
            echo "<td>$numero x $i</td>";
            echo "<td>$resultado</td>";
            echo "</tr>";
        }
?>
</table>