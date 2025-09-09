<?php
include "banco.php";
$produtos = buscar_produtos($conexao);
?>
<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Preço</th>
            <th>Quantidade</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($produtos as $produto): ?>
            <tr>
                <td><?php echo $produto['id']; ?></td>
                <td><?php echo "<td>{$produto['nome']}</td>"; ?></td>
                <td><?php echo "<td>{$produto['preco']}</td>"; ?></td>
                <td><?php echo "<td>{$produto['quantidade']}</td>"; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <button type="button" onclick="window.location.href='listagem.php?apagar=true&id=<?php echo $produto['id']; ?>'">Apagar registro <?php echo $produto['id'];?></button>
    <button type="button" onclick="window.location.href='produtos.php'">Voltar</button>
</table>
<?php if (isset($_GET['apagar'])): ?>
    <?php apagar_produto($conexao, $_GET['id']); ?> 
    <p>Produto apagado com sucesso</p>
    <?php header("Location: listagem.php"); ?>
<?php endif; 

?>
