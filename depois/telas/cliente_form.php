    <h1><?= e($titulo) ?></h1>
    <?php if ($erros) { ?>
    <p class="mensagem erro" role="alert">Nada foi salvo. Corrija o que está marcado abaixo.</p>
    <?php } ?>
    <form method="post" action="cliente_form.php<?= $id ? '?id=' . e($id) : '' ?>" class="formulario">
        <?= Balcao\Csrf::campo() ?>
        <?php foreach (['nome' => ['Nome', 'text'], 'telefone' => ['Telefone', 'tel'], 'email' => ['E-mail', 'email'], 'endereco' => ['Endereço', 'text']] as $campo => [$rotulo, $tipo]) { ?>
        <div class="campo">
            <label for="<?= $campo ?>"><?= $rotulo ?><?= $campo === 'nome' ? '' : ' <span class="dica">(opcional)</span>' ?></label>
            <input type="<?= $tipo ?>" id="<?= $campo ?>" name="<?= $campo ?>" value="<?= e($cliente[$campo]) ?>" autocomplete="off"<?= $campo === 'nome' ? ' required' : '' ?><?= atributosDoErro($erros, $campo) ?>>
            <?= avisoDoErro($erros, $campo) ?>
        </div>
        <?php } ?>
        <div class="acoes">
            <button>Salvar</button>
            <a class="botao secundario" href="<?= $id ? 'cliente_ver.php?id=' . e($id) : 'clientes.php' ?>">Cancelar</a>
        </div>
    </form>
