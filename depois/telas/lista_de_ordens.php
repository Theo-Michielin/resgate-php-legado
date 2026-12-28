    <table class="lista clicavel">
        <thead>
            <tr>
                <th scope="col">Número</th>
                <?php if (empty($semCliente)) { ?><th scope="col">Cliente</th><?php } ?>
                <th scope="col">Aparelho</th>
                <th scope="col">Status</th>
                <th scope="col">Entrada</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ordens as $ordem) { ?>
            <tr>
                <td class="numero"><a href="ordem_ver.php?id=<?= e($ordem['id']) ?>"><?= e($ordem['id']) ?></a></td>
                <?php if (empty($semCliente)) { ?><td class="principal"><?= e($ordem['cliente']) ?></td><?php } ?>
                <td><?= e($ordem['aparelho']) ?></td>
                <td class="andamento"><?php require __DIR__ . '/status.php'; ?></td>
                <td class="data" data-rotulo="Entrada"><?= data($ordem['data_entrada']) ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
