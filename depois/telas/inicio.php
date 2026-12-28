    <div class="linha-do-titulo">
        <h1>Ordens em aberto</h1>
        <a class="botao" href="ordem_form.php">Nova ordem</a>
    </div>
    <?php if (!$ordens) { ?>
    <div class="vazio">
        <p>Nenhuma ordem em aberto. Quando um aparelho chegar, abra uma ordem para ele aparecer aqui.</p>
        <p><a class="solto" href="ordens.php">Ver as ordens já entregues</a></p>
    </div>
    <?php } else {
        require __DIR__ . '/lista_de_ordens.php';
    } ?>
