    <div class="linha-do-titulo">
        <h1><?= e($cliente['nome']) ?></h1>
        <a class="botao" href="ordem_form.php?cliente_id=<?= e($cliente['id']) ?>">Nova ordem</a>
    </div>
    <p>
        Telefone: <?= informado($cliente['telefone']) ?><br>
        E-mail: <?= informado($cliente['email']) ?><br>
        Endereço: <?= informado($cliente['endereco']) ?>
    </p>
    <p><a class="solto" href="cliente_form.php?id=<?= e($cliente['id']) ?>">Editar cliente</a></p>
    <h2>Ordens do cliente (<?= count($ordens) ?>)</h2>
    <?php if (!$ordens) { ?>
    <div class="vazio">
        <p>Este cliente ainda não tem ordens.</p>
    </div>
    <?php } else {
        $semCliente = true;
        require __DIR__ . '/lista_de_ordens.php';
    } ?>
