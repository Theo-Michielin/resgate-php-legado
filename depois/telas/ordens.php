    <div class="linha-do-titulo">
        <h1>Ordens de serviço</h1>
        <a class="botao" href="ordem_form.php">Nova ordem</a>
    </div>
    <form method="get" action="ordens.php" class="busca" role="search">
        <label for="busca">Cliente, aparelho ou número da ordem</label>
        <div>
            <input type="search" id="busca" name="busca" value="<?= e($busca) ?>">
            <button>Buscar</button>
        </div>
    </form>
    <?php if (!$ordens && $busca !== '') { ?>
    <div class="vazio">
        <p>Nenhuma ordem encontrada para "<?= e($busca) ?>". Tente só uma parte do nome ou do aparelho.</p>
        <p><a class="solto" href="ordens.php">Ver todas as ordens</a></p>
    </div>
    <?php } elseif (!$ordens) { ?>
    <div class="vazio">
        <p>Ainda não há ordens. Quando um aparelho chegar, clique em "Nova ordem".</p>
    </div>
    <?php } else {
        require __DIR__ . '/lista_de_ordens.php';
    } ?>
