    <h2><?= e($cliente['nome']) ?></h2>
    <p>
        Telefone: <?= e($cliente['telefone']) ?><br>
        E-mail: <?= e($cliente['email']) ?><br>
        Endereço: <?= e($cliente['endereco']) ?>
    </p>
    <p>
        <a href="cliente_form.php?id=<?= e($cliente['id']) ?>">Editar cliente</a> |
        <a href="ordem_form.php?cliente_id=<?= e($cliente['id']) ?>">Nova ordem</a>
    </p>
    <h2>Ordens do cliente (<?= count($ordens) ?>)</h2>
    <?php if (!$ordens) { ?>
        <p>Este cliente ainda não tem ordens.</p>
    <?php } else { ?>
    <table class="lista">
        <tr>
            <th>Número</th>
            <th>Aparelho</th>
            <th>Status</th>
            <th>Entrada</th>
        </tr>
        <?php foreach ($ordens as $ordem) { ?>
        <tr>
            <td><a href="ordem_ver.php?id=<?= e($ordem['id']) ?>"><?= e($ordem['id']) ?></a></td>
            <td><?= e($ordem['aparelho']) ?></td>
            <td><?= e($ordem['status']) ?></td>
            <td><?= date('d/m/Y', strtotime($ordem['data_entrada'])) ?></td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>
