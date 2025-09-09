<form action="idade.php" method="post"> <!-- Formulario pra receber a idade do usuario -->
    <input type="number" name="idade" placeholder="Digite sua idade" required>
    <input type="submit" value="Verificar">
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    function verificarIdade($idade) { // Função pra verificar se o usuario é maior ou menor de idade
        if ($idade < 18) {
            return "Menor de idade";
        } else {
            return "Maior de idade";
        }
    }
    $idade = $_POST['idade']; 
    echo verificarIdade($idade); // Chama a função e exibe o resultado
}