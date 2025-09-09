<?php
include 'conexao.php'; // Inclui o arquivo de conexão
$alunos = buscar_alunos($conexao); // Chama a função para buscar os alunos
?>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Idade</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($alunos as $aluno) : ?>
            <tr>
                <td><?php echo htmlspecialchars($aluno['id']); ?></td>
                <td><?php echo htmlspecialchars($aluno['nome']); ?></td>
                <td><?php echo htmlspecialchars($aluno['idade']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
