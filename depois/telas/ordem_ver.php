    <h2>Ordem número <?= e($ordem['id']) ?></h2>
    <?php if ($erro !== '') { ?>
        <p class="erro"><?= e($erro) ?></p>
    <?php } ?>
    <table class="lista">
        <tr><th>Cliente</th><td><?= e($ordem['cliente']) ?></td></tr>
        <tr><th>Telefone</th><td><?= e($ordem['telefone']) ?></td></tr>
        <tr><th>Aparelho</th><td><?= e($ordem['aparelho']) ?></td></tr>
        <tr><th>Defeito relatado</th><td><?= nl2br(e($ordem['defeito'])) ?></td></tr>
        <tr><th>Observações</th><td><?= nl2br(e($ordem['observacoes'])) ?></td></tr>
        <tr><th>Entrada</th><td><?= data($ordem['data_entrada']) ?></td></tr>
        <?php if ($ordem['data_entrega']) { ?>
        <tr><th>Entrega</th><td><?= data($ordem['data_entrega']) ?></td></tr>
        <?php } ?>
        <tr class="destaque"><th>Status</th><td><?= e($ordem['status']) ?></td></tr>
    </table>
    <p><a href="ordem_form.php?id=<?= e($ordem['id']) ?>">Editar ordem</a></p>
    <?php foreach (['Mudar para' => $proximo, 'Voltar para' => $anterior] as $acao => $status) {
        if ($status) { ?>
    <form method="post" action="ordem_ver.php?id=<?= e($ordem['id']) ?>" class="mudar-status">
        <?= Balcao\Csrf::campo() ?>
        <input type="hidden" name="status" value="<?= e($status->value) ?>">
        <button><?= $acao ?> "<?= e($status->value) ?>"</button>
    </form>
    <?php }
    } ?>
    <h2>Histórico</h2>
    <?php if (!$historico) { ?>
        <p>Nenhuma mudança registrada para esta ordem.</p>
    <?php } else { ?>
    <table class="lista">
        <tr>
            <th>Data</th>
            <th>De</th>
            <th>Para</th>
            <th>Funcionário</th>
        </tr>
        <?php foreach ($historico as $mudanca) { ?>
        <tr>
            <td><?= data($mudanca['mudou_em'], 'd/m/Y H:i') ?></td>
            <td><?= e($mudanca['status_anterior'] ?? 'ordem aberta') ?></td>
            <td><?= e($mudanca['status_novo']) ?></td>
            <td><?= e($mudanca['funcionario']) ?></td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>
