    <h2><?= e($titulo) ?></h2>
    <?php
    $aviso = fn (string $campo): string => isset($erros[$campo])
        ? "<div class=\"erro\" id=\"erro-$campo\">" . e($erros[$campo]) . '</div>'
        : '';
    $ligacao = fn (string $campo): string => isset($erros[$campo])
        ? " aria-invalid=\"true\" aria-describedby=\"erro-$campo\""
        : '';
    ?>
    <form method="post" action="ordem_form.php<?= $id ? '?id=' . e($id) : '' ?>">
        <?= Balcao\Csrf::campo() ?>
        <table>
            <tr>
                <td><label for="cliente_id">Cliente:</label></td>
                <td>
                    <select id="cliente_id" name="cliente_id"<?= $ligacao('cliente_id') ?>>
                        <option value="">Escolha</option>
                        <?php foreach ($clientes as $cliente) { ?>
                        <option value="<?= e($cliente['id']) ?>"<?= (string) $cliente['id'] === (string) $ordem['cliente_id'] ? ' selected' : '' ?>><?= e($cliente['nome']) ?></option>
                        <?php } ?>
                    </select>
                    <?= $aviso('cliente_id') ?>
                </td>
            </tr>
            <tr>
                <td><label for="aparelho">Aparelho:</label></td>
                <td>
                    <input type="text" id="aparelho" name="aparelho" size="40" value="<?= e($ordem['aparelho']) ?>"<?= $ligacao('aparelho') ?>>
                    <?= $aviso('aparelho') ?>
                </td>
            </tr>
            <tr>
                <td><label for="defeito">Defeito relatado:</label></td>
                <td>
                    <textarea id="defeito" name="defeito" rows="3" cols="40"<?= $ligacao('defeito') ?>><?= e($ordem['defeito']) ?></textarea>
                    <?= $aviso('defeito') ?>
                </td>
            </tr>
            <tr>
                <td><label for="observacoes">Observações:</label></td>
                <td>
                    <textarea id="observacoes" name="observacoes" rows="3" cols="40"<?= $ligacao('observacoes') ?>><?= e($ordem['observacoes']) ?></textarea>
                    <?= $aviso('observacoes') ?>
                </td>
            </tr>
            <tr>
                <td><label for="data_entrada">Entrada:</label></td>
                <td>
                    <input type="date" id="data_entrada" name="data_entrada" value="<?= e($ordem['data_entrada']) ?>"<?= $ligacao('data_entrada') ?>>
                    <?= $aviso('data_entrada') ?>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><button>Salvar</button></td>
            </tr>
        </table>
    </form>
