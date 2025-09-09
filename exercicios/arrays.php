<?php

$pessoas = array("Isaias", "João", "Maria");

echo "Nome: " . $pessoas[0] . "<br>";
echo "Nome: " . $pessoas[1] . "<br>";
echo "Nome: " . $pessoas[2] . "<br>";

foreach ($pessoas as $i) {
    echo "Nome: " . $i . "<br>";
}
echo "<br>";

$aluno = array(
    "nome" => "Isaias",
    "idade" => 19,
    "cidade" => "Videira"
); 

echo "O aluno " . $aluno["nome"] . " tem " . $aluno["idade"] . " anos e mora em " . $aluno["cidade"] . "<br>";

echo "<br>";

$frutas = array("Banana", "Maçã", "Pera", "uva", "Abacate", "pitaia", "kiwi", "tomate", "laranja", "manga");
echo "Quantidade de frutas: " . count($frutas) . "<br>";

echo "<br>";

$cidades = array(
    "Videira", 
    "Joinville", 
    "Blumenau", 
    "Florianópolis", 
    "Chapecó", 
    "São Paulo", 
    "Rio de Janeiro",
    "Belo Horizonte", 
    "Salvador", 
    "Recife"
);

foreach ($cidades as $c) {
    echo "Cidade: " . $c . "<br>";
}

echo "<br>";
$numeros = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10);

foreach ($numeros as $n) {
    if ($n % 2 == 0) {
        echo "Número par: " . $n . "<br>";
    }
}

echo "<br>";

$produto = [
    "nome" => "Notebook",
    "preco" => 2000,
    "quantidade" => 10
];

echo "O produto " . $produto["nome"] . " custa " . $produto["preco"] . " reais e tem " . $produto["quantidade"] . " unidades em estoque.<br>";

echo "<br>";

function mostrarAlunos($lista) {
    $contador = 1;
    foreach ($lista as $aluno) {
        echo "Aluno " . $contador . ": " . $aluno . "<br>";
        $contador++;
    }
}

echo "<br>";

$alunos = array("Isaias", "João", "Maria", "José", "Ana", "Pedro", "Paula", "Marcos", "Lucas", "Carla");

mostrarAlunos($alunos);

echo "<br>";

$turma = array(
    ["nome" => "Isaias", "nota" => 8.5],
    ["nome" => "João", "nota" => 7.5],
    ["nome" => "Maria", "nota" => 9.0],
    ["nome" => "José", "nota" => 6.5]
);

foreach ($turma as $aluno) {
    echo "Aluno: " . $aluno["nome"] . " | Nota: " . $aluno["nota"] . "<br>";
}

echo "<br>";

function melhorAluno($turma) {
    $maiorNota = 0;
    $melhor = "";
    
    foreach ($turma as $aluno) {
        if ($aluno["nota"] > $maiorNota) {
            $maiorNota = $aluno["nota"];
            $melhor = $aluno["nome"];
        }
    }
    return $melhor;
}

echo "O melhor aluno é: " . melhorAluno($turma) . "<br>";

?> 