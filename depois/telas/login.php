    <h1>Entrar no sistema</h1>
    <?php if ($erro !== '') { ?>
    <p class="mensagem erro" role="alert"><?= e($erro) ?></p>
    <?php } ?>
    <form method="post" action="login.php" class="formulario">
        <?= Balcao\Csrf::campo() ?>
        <div class="campo">
            <label for="usuario">Usuário</label>
            <input type="text" id="usuario" name="usuario" autocomplete="username" autocapitalize="none" required autofocus>
        </div>
        <div class="campo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" autocomplete="current-password" required>
        </div>
        <button>Entrar</button>
    </form>
    <p><a class="solto" href="primeiro_acesso.php">Tenho um código para criar minha senha</a></p>
