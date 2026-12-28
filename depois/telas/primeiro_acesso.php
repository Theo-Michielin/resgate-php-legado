    <h1>Criar minha senha</h1>
    <p>Use o código que você recebeu do responsável. Ele vale por 24 horas e só uma vez.</p>
    <?php if ($erro !== '') { ?>
    <p class="mensagem erro" role="alert"><?= e($erro) ?></p>
    <?php } ?>
    <form method="post" action="primeiro_acesso.php" class="formulario">
        <?= Balcao\Csrf::campo() ?>
        <div class="campo">
            <label for="usuario">Usuário</label>
            <input type="text" id="usuario" name="usuario" value="<?= e($usuario) ?>" autocomplete="username" autocapitalize="none" required>
        </div>
        <div class="campo">
            <label for="codigo">Código</label>
            <input type="text" id="codigo" name="codigo" autocomplete="one-time-code" autocapitalize="characters" required>
        </div>
        <div class="campo">
            <label for="senha">Nova senha <span class="dica">(pelo menos 8 caracteres)</span></label>
            <input type="password" id="senha" name="senha" minlength="8" autocomplete="new-password" required>
        </div>
        <div class="campo">
            <label for="repetida">Repita a senha</label>
            <input type="password" id="repetida" name="repetida" minlength="8" autocomplete="new-password" required>
        </div>
        <button>Criar senha e entrar</button>
    </form>
    <p><a class="solto" href="login.php">Voltar para a entrada</a></p>
