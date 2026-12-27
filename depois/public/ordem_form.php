<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['funcionario_id'])) {
    header('Location: login.php');
    exit;
}

$id = '';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}

$erro = '';
$ordem = array('cliente_id' => '', 'aparelho' => '', 'defeito' => '', 'observacoes' => '', 'data_entrada' => date('Y-m-d'));
if (isset($_GET['cliente_id'])) {
    $ordem['cliente_id'] = $_GET['cliente_id'];
}

if (isset($_POST['aparelho'])) {
    $cliente_id = $_POST['cliente_id'];
    $aparelho = $_POST['aparelho'];
    $defeito = $_POST['defeito'];
    $observacoes = $_POST['observacoes'];
    $data_entrada = $_POST['data_entrada'];

    if ($cliente_id == '' || $aparelho == '' || $defeito == '' || $data_entrada == '') {
        $erro = 'Preencha cliente, aparelho, defeito e data de entrada';
        $ordem = $_POST;
    } else {
        if ($id == '') {
            mysqli_query($conexao, "INSERT INTO ordens (cliente_id, aparelho, defeito, observacoes, status, data_entrada) VALUES ('$cliente_id', '$aparelho', '$defeito', '$observacoes', 'recebido', '$data_entrada')");
        } else {
            mysqli_query($conexao, "UPDATE ordens SET cliente_id = '$cliente_id', aparelho = '$aparelho', defeito = '$defeito', observacoes = '$observacoes', data_entrada = '$data_entrada' WHERE id = $id");
        }
        header('Location: ordens.php');
        exit;
    }
} elseif ($id != '') {
    $resultado = mysqli_query($conexao, "SELECT * FROM ordens WHERE id = $id");
    $ordem = mysqli_fetch_assoc($resultado);
}

$clientes = mysqli_query($conexao, "SELECT id, nome FROM clientes ORDER BY nome");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Ordem - Balcão do Conserto</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div id="topo">Balcão do Conserto</div>
<div id="menu">
    <a href="index.php">Início</a> |
    <a href="clientes.php">Clientes</a> |
    <a href="ordens.php">Ordens</a> |
    <a href="sair.php">Sair</a>
    <span>Funcionário: <?php echo $_SESSION['funcionario_nome']; ?></span>
</div>
<div id="conteudo">
    <h2><?php echo $id == '' ? 'Nova ordem' : 'Editar ordem ' . $id; ?></h2>
    <?php if ($erro != '') { ?>
        <p class="erro"><?php echo $erro; ?></p>
    <?php } ?>
    <form method="post" action="ordem_form.php<?php if ($id != '') echo '?id=' . $id; ?>">
        <table>
            <tr>
                <td>Cliente:</td>
                <td>
                    <select name="cliente_id">
                        <option value="">Escolha</option>
                        <?php while ($cliente = mysqli_fetch_assoc($clientes)) { ?>
                        <option value="<?php echo $cliente['id']; ?>" <?php if ($cliente['id'] == $ordem['cliente_id']) echo 'selected'; ?>><?php echo $cliente['nome']; ?></option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Aparelho:</td>
                <td><input type="text" name="aparelho" size="40" value="<?php echo $ordem['aparelho']; ?>"></td>
            </tr>
            <tr>
                <td>Defeito relatado:</td>
                <td><textarea name="defeito" rows="3" cols="40"><?php echo $ordem['defeito']; ?></textarea></td>
            </tr>
            <tr>
                <td>Observações:</td>
                <td><textarea name="observacoes" rows="3" cols="40"><?php echo $ordem['observacoes']; ?></textarea></td>
            </tr>
            <tr>
                <td>Entrada:</td>
                <td><input type="date" name="data_entrada" value="<?php echo $ordem['data_entrada']; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Salvar"></td>
            </tr>
        </table>
    </form>
</div>
</body>
</html>
