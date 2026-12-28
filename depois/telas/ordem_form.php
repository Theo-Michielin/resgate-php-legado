    <h1><?= e($titulo) ?></h1>
    <?php if ($erros) { ?>
    <p class="mensagem erro" role="alert">Nada foi salvo. Corrija o que está marcado abaixo.</p>
    <?php } ?>
    <form method="post" action="ordem_form.php<?= $id ? '?id=' . e($id) : '' ?>" class="formulario">
        <?= Balcao\Csrf::campo() ?>
        <div class="campo">
            <label for="cliente_id">Cliente</label>
            <select id="cliente_id" name="cliente_id" required<?= atributosDoErro($erros, 'cliente_id') ?>>
                <option value="">Escolha</option>
                <?php foreach ($clientes as $cliente) { ?>
                <option value="<?= e($cliente['id']) ?>"<?= (string) $cliente['id'] === (string) $ordem['cliente_id'] ? ' selected' : '' ?>><?= e($cliente['nome']) ?></option>
                <?php } ?>
            </select>
            <?= avisoDoErro($erros, 'cliente_id') ?>
            <?php if (!$id) { ?>
            <div class="dica">Não está na lista? <a href="cliente_form.php">Cadastre o cliente</a> primeiro.</div>
            <?php } ?>
        </div>
        <div class="campo">
            <label for="aparelho">Aparelho</label>
            <input type="text" id="aparelho" name="aparelho" value="<?= e($ordem['aparelho']) ?>" autocomplete="off" required<?= atributosDoErro($erros, 'aparelho') ?>>
            <?= avisoDoErro($erros, 'aparelho') ?>
        </div>
        <div class="campo">
            <label for="defeito">Defeito relatado</label>
            <textarea id="defeito" name="defeito" rows="3" required<?= atributosDoErro($erros, 'defeito') ?>><?= e($ordem['defeito']) ?></textarea>
            <?= avisoDoErro($erros, 'defeito') ?>
        </div>
        <div class="campo">
            <label for="observacoes">Observações <span class="dica">(opcional)</span></label>
            <textarea id="observacoes" name="observacoes" rows="3"<?= atributosDoErro($erros, 'observacoes') ?>><?= e($ordem['observacoes']) ?></textarea>
            <?= avisoDoErro($erros, 'observacoes') ?>
        </div>
        <div class="campo">
            <label for="data_entrada">Data de entrada</label>
            <input type="date" id="data_entrada" name="data_entrada" value="<?= e($ordem['data_entrada']) ?>" max="<?= date('Y-m-d') ?>" required<?= atributosDoErro($erros, 'data_entrada') ?>>
            <?= avisoDoErro($erros, 'data_entrada') ?>
        </div>
        <div class="acoes">
            <button>Salvar</button>
            <a class="botao secundario" href="<?= $id ? 'ordem_ver.php?id=' . e($id) : 'ordens.php' ?>">Cancelar</a>
        </div>
    </form>
