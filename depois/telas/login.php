    <h2>Entrar no sistema</h2>
    <?php if ($erro !== '') { ?>
        <p class="erro"><?= e($erro) ?></p>
    <?php } ?>
    <form method="post" action="login.php">
        <?= Balcao\Csrf::campo() ?>
        <table>
            <tr>
                <td><label for="usuario">Usuário:</label></td>
                <td><input type="text" id="usuario" name="usuario" autocomplete="username" required></td>
            </tr>
            <tr>
                <td><label for="senha">Senha:</label></td>
                <td><input type="password" id="senha" name="senha" autocomplete="current-password" required></td>
            </tr>
            <tr>
                <td></td>
                <td><button>Entrar</button></td>
            </tr>
        </table>
    </form>
    <p><a href="primeiro_acesso.php">Tenho um código para criar minha senha</a></p>
