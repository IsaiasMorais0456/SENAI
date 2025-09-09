<?php
$metodo = false; // valor padrão
if (isset($_GET['metodo'])) {
    $metodo = 'GET';
} elseif (isset($_POST['metodo'])) {
    $metodo = 'POST';
}
?>

<h2>Formulário de Contato</h2>
    
<form action="processa.php" method="<?php echo $metodo; ?>">
    <label for="nome">Nome: </label>
    <input type="text" name="nome" id="nome">

    <label for="email">E-mail: </label>
    <input type="email" name="email" id="email">

    <label for="mensagem">Mensagem: </label>
    <textarea name="mensagem" id="mensagem"></textarea>

    <div>
        <label>Método de envio:</label>
        <input type="radio" name="metodo" value="GET" <?php echo ($metodo == 'GET') ? 'checked' : ''; ?>>
        <label for="get">GET</label>
        
        <input type="radio" name="metodo" value="POST" <?php echo ($metodo == 'POST') ? 'checked' : ''; ?>>
        <label for="post">POST</label>
    </div>

    <button type="submit">Enviar</button>
</form>
