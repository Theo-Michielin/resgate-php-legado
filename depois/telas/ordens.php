    <h2>Ordens de serviço</h2>
    <form method="get" action="ordens.php">
        <label for="busca">Cliente, aparelho ou número:</label>
        <input type="search" id="busca" name="busca" value="<?= e($busca) ?>">
        <button>Buscar</button>
        <a href="ordem_form.php">Nova ordem</a>
    </form>
    <br>
    <?php if (!$ordens) { ?>
        <p>Nenhuma ordem encontrada<?= $busca === '' ? '' : ' para "' . e($busca) . '"' ?>.</p>
    <?php } else {
        require __DIR__ . '/lista_de_ordens.php';
    } ?>
