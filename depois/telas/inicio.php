    <h2>Ordens em aberto</h2>
    <?php if (!$ordens) { ?>
        <p>Nenhuma ordem em aberto. <a href="ordem_form.php">Abrir uma ordem</a></p>
    <?php } else {
        require __DIR__ . '/lista_de_ordens.php';
    } ?>
