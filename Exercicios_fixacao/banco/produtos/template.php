<form action="produtos.php" method="post">
    <fieldset>
        <legend>Cadastro de Produtos</legend>
        <div class="grupo">
            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome" required>
        </div>
        <div class="grupo">
            <label for="preco">Preço</label>
            <input type="text" name="preco" id="preco" required>
        </div>
        <div class="grupo">
            <label for="quantidade">Quantidade</label>
            <input type="text" name="quantidade" id="quantidade" required>
        </div>
        <div class="grupo">
            <button type="submit">Cadastrar</button>
        </div>
        <div class="grupo">
            <button type="button" onclick="window.location.href='listagem.php'">Listagem</button>
        </div>

    </fieldset>
</form>

