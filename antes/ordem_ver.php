<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['funcionario_id'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];

if (isset($_POST['status'])) {
    $status = $_POST['status'];
    if ($status == 'entregue') {
        $hoje = date('Y-m-d');
        mysqli_query($conexao, "UPDATE ordens SET status = '$status', data_entrega = '$hoje' WHERE id = $id");
    } else {
        mysqli_query($conexao, "UPDATE ordens SET status = '$status', data_entrega = NULL WHERE id = $id");
    }
    header('Location: ordem_ver.php?id=' . $id);
    exit;
}

$resultado = mysqli_query($conexao, "SELECT ordens.*, clientes.nome AS cliente, clientes.telefone FROM ordens, clientes WHERE ordens.cliente_id = clientes.id AND ordens.id = $id");
$ordem = mysqli_fetch_assoc($resultado);

$lista_status = array('recebido', 'em conserto', 'pronto', 'entregue');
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
    <?php include 'funcoes.php'; ?>
    <?php if (!$ordem) { ?>
        <p>Ordem não encontrada.</p>
    <?php } else { ?>
    <h2>Ordem número <?php echo $ordem['id']; ?></h2>
    <table class="lista">
        <?php
        linha('', 'Cliente', $ordem['cliente']);
        linha('', 'Telefone', $ordem['telefone']);
        linha('', 'Aparelho', $ordem['aparelho']);
        linha('', 'Defeito relatado', nl2br($ordem['defeito']));
        linha('', 'Observações', nl2br($ordem['observacoes']));
        linha('', 'Entrada', date('d/m/Y', strtotime($ordem['data_entrada'])));
        if ($ordem['data_entrega'] != '') {
            linha('', 'Entrega', date('d/m/Y', strtotime($ordem['data_entrega'])));
        }
        linha('destaque', 'Status', $ordem['status']);
        ?>
    </table>
    <p><a href="ordem_form.php?id=<?php echo $ordem['id']; ?>">Editar ordem</a></p>
    <form method="post" action="ordem_ver.php?id=<?php echo $ordem['id']; ?>">
        Mudar status para:
        <select name="status">
            <?php foreach ($lista_status as $status) { ?>
            <option <?php if ($status == $ordem['status']) echo 'selected'; ?>><?php echo $status; ?></option>
            <?php } ?>
        </select>
        <input type="submit" value="Mudar">
    </form>
    <?php } ?>
</div>
</body>
</html>
