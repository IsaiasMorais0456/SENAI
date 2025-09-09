<form method='post' action='ex8.php'>
    <input type='number' name='age' placeholder='Insira a sua idade'><br>
    <input type='submit' value='Verificar'>
</form>

<?php
    function verificarIdade($idade){
        switch($idade){
            case ($idade >= 0 && $idade <= 12):
                return "infantil";
            case ($idade >= 13 && $idade <= 17):
                return "Adolescente";
            case ($idade >= 18 && $idade <= 59):
                return "Adulto";
            case ($idade >= 60):
                return "Idoso";
            default:
                return "Idade inválida";
        }
    }
    if (isset($_POST['age'])) {
        $idade = $_POST['age'];
        $categoria = verificarIdade($idade);
        echo "A categoria que você se encaixa é " . $categoria;
    }
?>