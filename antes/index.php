<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['funcionario_id'])) {
    header('Location: login.php');
    exit;
}

$sql = "SELECT ordens.*, clientes.nome AS cliente FROM ordens, clientes WHERE ordens.cliente_id = clientes.id AND status <> 'entregue' ORDER BY data_entrada";
$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Início - Balcão do Conserto</title>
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
    <h2>Ordens em aberto</h2>
    <table class="lista">
        <tr>
            <th>Número</th>
            <th>Cliente</th>
            <th>Aparelho</th>
            <th>Status</th>
            <th>Entrada</th>
        </tr>
        <?php while ($ordem = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><a href="ordem_ver.php?id=<?php echo $ordem['id']; ?>"><?php echo $ordem['id']; ?></a></td>
            <td><?php echo $ordem['cliente']; ?></td>
            <td><?php echo $ordem['aparelho']; ?></td>
            <td><?php echo $ordem['status']; ?></td>
            <td><?php echo date('d/m/Y', strtotime($ordem['data_entrada'])); ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
