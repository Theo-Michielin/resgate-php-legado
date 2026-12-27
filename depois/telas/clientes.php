    <h2>Clientes</h2>
    <form method="get" action="clientes.php">
        <label for="busca">Nome ou telefone:</label>
        <input type="search" id="busca" name="busca" value="<?= e($busca) ?>">
        <button>Buscar</button>
        <a href="cliente_form.php">Novo cliente</a>
    </form>
    <br>
    <?php if (!$clientes) { ?>
        <p>Nenhum cliente encontrado<?= $busca === '' ? '' : ' para "' . e($busca) . '"' ?>.</p>
    <?php } else { ?>
    <table class="lista">
        <tr>
            <th>Nome</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($clientes as $cliente) { ?>
        <tr>
            <td><?= e($cliente['nome']) ?></td>
            <td><?= e($cliente['telefone']) ?></td>
            <td>
                <a href="cliente_ver.php?id=<?= e($cliente['id']) ?>">Ver</a> |
                <a href="cliente_form.php?id=<?= e($cliente['id']) ?>">Editar</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>
