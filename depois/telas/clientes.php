    <div class="linha-do-titulo">
        <h1>Clientes</h1>
        <a class="botao" href="cliente_form.php">Novo cliente</a>
    </div>
    <form method="get" action="clientes.php" class="busca" role="search">
        <label for="busca">Nome ou telefone</label>
        <div>
            <input type="search" id="busca" name="busca" value="<?= e($busca) ?>">
            <button>Buscar</button>
        </div>
    </form>
    <?php if (!$clientes && $busca !== '') { ?>
    <div class="vazio">
        <p>Nenhum cliente encontrado para "<?= e($busca) ?>". Tente só uma parte do nome ou os últimos números do telefone.</p>
        <p><a class="solto" href="clientes.php">Ver todos os clientes</a></p>
    </div>
    <?php } elseif (!$clientes) { ?>
    <div class="vazio">
        <p>Ainda não há clientes. Cadastre o primeiro para poder abrir uma ordem.</p>
    </div>
    <?php } else { ?>
    <table class="lista">
        <thead>
            <tr>
                <th scope="col">Nome</th>
                <th scope="col">Telefone</th>
                <th scope="col">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clientes as $cliente) { ?>
            <tr>
                <td class="principal"><?= e($cliente['nome']) ?></td>
                <td><?= informado($cliente['telefone']) ?></td>
                <td class="opcoes">
                    <a href="cliente_ver.php?id=<?= e($cliente['id']) ?>" aria-label="Ver <?= e($cliente['nome']) ?>">Ver</a>
                    <a href="cliente_form.php?id=<?= e($cliente['id']) ?>" aria-label="Editar <?= e($cliente['nome']) ?>">Editar</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php } ?>
