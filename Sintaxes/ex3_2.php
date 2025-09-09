<?php
if(isset($_POST['submit'])){
    $nome = $_POST['nome'] ?? '';
    $preco = $_POST['preco'] ?? 0;
    $quantidade = $_POST['quantidade'] ?? 0;

    if($nome == '' || $preco == 0 || $quantidade == 0){
        echo "Por favor, preencha todos os campos";
    }else{
        $total = $preco * $quantidade;
        
    }
}
?>

<table border="1">
    <tr>    
        <td>Nome</td>
        <td>Preço</td>
        <td>Quantidade</td>
        <td>Total</td>
    </tr>
    <tr>
        <td ><?php echo $nome; ?></td>
        <td><?php echo $preco; ?></td>
        <td><?php echo $quantidade; ?></td>
        <td><?php echo $total; ?></td>
    </tr>
</table>