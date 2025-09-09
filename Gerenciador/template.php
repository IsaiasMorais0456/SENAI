<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="assets/tarefas.css">
    <title>Gerenciador de Tarefas</title>
</head>
<body>
    <h1>Gerenciador de Tarefas</h1>
    <form method="POST">
        <fieldset>
            <legend>Nova Tarefa</legend>
            <label>Tarefa:
                <input type="text" name="nome" placeholder="Tarefa 1">
            </label>
            <label>Descrição:
                <textarea type="text" name="descricao" placeholder="Deve ser feito dessa forma..."></textarea>
            </label>
            <label>Prazo:
                <input type="text" name="prazo" placeholder="20/07/2025">
            </label>
            <label>Prioridade:</label>
            <div class="prioridade-group">
                <input type="radio" name="prioridade" value="1" id="baixo">
                <label for="baixo">Baixo</label>
                <input type="radio" name="prioridade" value="2" id="medio">
                <label for="medio">Médio</label>
                <input type="radio" name="prioridade" value="3" id="alto">
                <label for="alto">Alto</label>
            </div>
            <label>Tarefa concluida:</label>
            <div class="conclusao-group">
                <input type="checkbox" name="concluida" id="concluida" value="Sim">
                <label for="concluida">Sim</label>
            </div>

            <input type="submit" name="limpar" value="limpar tudo">
            <input type="submit" name="cadastrar" value="Cadastrar">
            

        </fieldset>
    </form> 
 
	<div id="tabela">
        <table>
            <tr id="tabela">
                <th>Tarefa</th>
                <th>Descrição</th>
                <th>Prazo</th>
                <th>Prioridade</th>
                <th>Conclusão</th>
            </tr>
            <?php if (isset($lista_tarefas) && is_array($lista_tarefas)) : ?>
                <?php foreach ($lista_tarefas as $tarefa) : ?>
                    <tr>
                        <td><?php echo isset($tarefa['nome']) ? $tarefa['nome'] : ''; ?></td>
                        <td><?php echo isset($tarefa['descricao']) ? $tarefa['descricao'] : ''; ?></td>
                        <td><?php echo (traduz_data_para_exibir($tarefa['prazo'])) ? traduz_data_para_exibir($tarefa['prazo']) : ''; ?></td>
                        <td><?php echo (traduz_prioridade($tarefa['prioridade'])) ? traduz_prioridade($tarefa['prioridade']) : ''; ?></td>
                        <td><?php echo (traduz_concluida($tarefa['concluida'])) ? traduz_concluida($tarefa['concluida']) : ''; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>

        
</body>

</html>