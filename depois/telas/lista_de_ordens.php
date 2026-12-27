    <table class="lista">
        <tr>
            <th>Número</th>
            <th>Cliente</th>
            <th>Aparelho</th>
            <th>Status</th>
            <th>Entrada</th>
        </tr>
        <?php foreach ($ordens as $ordem) { ?>
        <tr>
            <td><a href="ordem_ver.php?id=<?= e($ordem['id']) ?>"><?= e($ordem['id']) ?></a></td>
            <td><?= e($ordem['cliente']) ?></td>
            <td><?= e($ordem['aparelho']) ?></td>
            <td><?= e($ordem['status']) ?></td>
            <td><?= data($ordem['data_entrada']) ?></td>
        </tr>
        <?php } ?>
    </table>
