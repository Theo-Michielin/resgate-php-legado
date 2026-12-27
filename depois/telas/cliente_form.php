    <h2><?= e($titulo) ?></h2>
    <form method="post" action="cliente_form.php<?= $id ? '?id=' . e($id) : '' ?>">
        <?= Balcao\Csrf::campo() ?>
        <table>
            <?php foreach (['nome' => 'Nome', 'telefone' => 'Telefone', 'email' => 'E-mail', 'endereco' => 'Endereço'] as $campo => $rotulo) { ?>
            <tr>
                <td><label for="<?= $campo ?>"><?= $rotulo ?>:</label></td>
                <td>
                    <input type="text" id="<?= $campo ?>" name="<?= $campo ?>" size="40" value="<?= e($cliente[$campo]) ?>"<?= isset($erros[$campo]) ? " aria-invalid=\"true\" aria-describedby=\"erro-$campo\"" : '' ?>>
                    <?php if (isset($erros[$campo])) { ?>
                        <div class="erro" id="erro-<?= $campo ?>"><?= e($erros[$campo]) ?></div>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
            <tr>
                <td></td>
                <td><button>Salvar</button></td>
            </tr>
        </table>
    </form>
