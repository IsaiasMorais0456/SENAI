<form action="alunos.php" method="post"> <!-- Formulario pra receber o nome e a idade do aluno -->
    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome" required>

    <label for="idade">Idade:</label>
    <input type="number" id="idade" name="idade" required>

    <input type="submit" value="Enviar">
</form>
 <button type="button" onclick="window.location.href='listagem.php'">Listagem</button>

