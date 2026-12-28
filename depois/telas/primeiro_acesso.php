    <h2>Criar minha senha</h2>
    <p>Use o código que você recebeu do responsável. Ele vale por 24 horas e só uma vez.</p>
    <?php if ($erro !== '') { ?>
        <p class="erro"><?= e($erro) ?></p>
    <?php } ?>
    <form method="post" action="primeiro_acesso.php">
        <?= Balcao\Csrf::campo() ?>
        <table>
            <tr>
                <td><label for="usuario">Usuário:</label></td>
                <td><input type="text" id="usuario" name="usuario" value="<?= e($usuario) ?>" autocomplete="username" required></td>
            </tr>
            <tr>
                <td><label for="codigo">Código:</label></td>
                <td><input type="text" id="codigo" name="codigo" autocomplete="one-time-code" required></td>
            </tr>
            <tr>
                <td><label for="senha">Nova senha, com pelo menos 8 caracteres:</label></td>
                <td><input type="password" id="senha" name="senha" minlength="8" autocomplete="new-password" required></td>
            </tr>
            <tr>
                <td><label for="repetida">Repita a senha:</label></td>
                <td><input type="password" id="repetida" name="repetida" minlength="8" autocomplete="new-password" required></td>
            </tr>
            <tr>
                <td></td>
                <td><button>Criar senha e entrar</button></td>
            </tr>
        </table>
    </form>
    <p><a href="login.php">Voltar para a entrada</a></p>
