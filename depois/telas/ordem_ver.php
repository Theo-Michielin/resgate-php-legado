    <div class="linha-do-titulo">
        <h1>Ordem <?= e($ordem['id']) ?></h1>
        <a class="botao secundario" href="ordem_form.php?id=<?= e($ordem['id']) ?>">Editar ordem</a>
    </div>
    <?php if ($erro !== '') { ?>
    <p class="mensagem erro" role="alert"><?= e($erro) ?></p>
    <?php } ?>
    <ol class="etapas" aria-label="Etapas da ordem">
        <?php foreach (Balcao\Status::cases() as $etapa) { ?>
        <li<?= $etapa === $atual ? ' aria-current="step"' : ($etapa->numero() < $atual->numero() ? ' class="passou"' : '') ?>><?= e($etapa->value) ?></li>
        <?php } ?>
    </ol>
    <div class="acoes">
        <?php foreach (['Mudar para' => $atual->proximo(), 'Voltar para' => $atual->anterior()] as $acao => $status) {
            if ($status) { ?>
        <form method="post" action="ordem_ver.php?id=<?= e($ordem['id']) ?>">
            <?= Balcao\Csrf::campo() ?>
            <input type="hidden" name="status" value="<?= e($status->value) ?>">
            <button<?= $acao === 'Voltar para' ? ' class="secundario"' : '' ?>><?= $acao ?> "<?= e($status->value) ?>"</button>
        </form>
        <?php }
        } ?>
    </div>
    <table class="ficha">
        <tr><th scope="row">Cliente</th><td><a class="solto" href="cliente_ver.php?id=<?= e($ordem['cliente_id']) ?>"><?= e($ordem['cliente']) ?></a></td></tr>
        <tr><th scope="row">Telefone</th><td><?= informado($ordem['telefone']) ?></td></tr>
        <tr><th scope="row">Aparelho</th><td><?= e($ordem['aparelho']) ?></td></tr>
        <tr><th scope="row">Defeito relatado</th><td><?= informado($ordem['defeito']) ?></td></tr>
        <tr><th scope="row">Observações</th><td><?= informado($ordem['observacoes']) ?></td></tr>
        <tr><th scope="row">Entrada</th><td><?= data($ordem['data_entrada']) ?></td></tr>
        <?php if ($ordem['data_entrega']) { ?>
        <tr><th scope="row">Entrega</th><td><?= data($ordem['data_entrega']) ?></td></tr>
        <?php } ?>
        <tr><th scope="row">Status</th><td><?= e($ordem['status']) ?></td></tr>
    </table>
    <h2>Histórico</h2>
    <?php if (!$historico) { ?>
    <div class="vazio">
        <p>Nenhuma mudança registrada para esta ordem. As próximas aparecem aqui, com data e funcionário.</p>
    </div>
    <?php } else { ?>
    <table class="lista">
        <thead>
            <tr>
                <th scope="col">Data</th>
                <th scope="col">De</th>
                <th scope="col">Para</th>
                <th scope="col">Funcionário</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($historico as $mudanca) { ?>
            <tr>
                <td class="data principal"><?= data($mudanca['mudou_em'], 'd/m/Y H:i') ?></td>
                <td data-rotulo="De"><?= e($mudanca['status_anterior'] ?? 'ordem aberta') ?></td>
                <td data-rotulo="Para"><?= e($mudanca['status_novo']) ?></td>
                <td data-rotulo="Funcionário"><?= e($mudanca['funcionario']) ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php } ?>
