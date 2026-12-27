<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['funcionario_id'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];

$resultado = mysqli_query($conexao, "SELECT * FROM clientes WHERE id = $id");
$cliente = mysqli_fetch_assoc($resultado);

$resultado = mysqli_query($conexao, "SELECT * FROM ordens WHERE cliente_id = $id ORDER BY data_entrada DESC");
$ordens = [];
while ($linha = mysqli_fetch_assoc($resultado)) {
    $ordens[] = $linha;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Cliente - Balcão do Conserto</title>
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
    <?php if (!$cliente) { ?>
        <p>Cliente não encontrado.</p>
    <?php } else { ?>
    <h2><?php echo $cliente['nome']; ?></h2>
    <p>
        Telefone: <?php echo $cliente['telefone']; ?><br>
        E-mail: <?php echo $cliente['email']; ?><br>
        Endereço: <?php echo $cliente['endereco']; ?>
    </p>
    <p><a href="cliente_form.php?id=<?php echo $cliente['id']; ?>">Editar cliente</a> | <a href="ordem_form.php?cliente_id=<?php echo $cliente['id']; ?>">Nova ordem</a></p>
    <h2>Ordens do cliente (<?php echo count($ordens); ?>)</h2>
    <?php if ($ordens) { ?>
    <table class="lista">
        <tr>
            <th>Número</th>
            <th>Aparelho</th>
            <th>Status</th>
            <th>Entrada</th>
        </tr>
        <?php foreach ($ordens as $ordem) { ?>
        <tr>
            <td><a href="ordem_ver.php?id=<?php echo $ordem['id']; ?>"><?php echo $ordem['id']; ?></a></td>
            <td><?php echo $ordem['aparelho']; ?></td>
            <td><?php echo $ordem['status']; ?></td>
            <td><?php echo date('d/m/Y', strtotime($ordem['data_entrada'])); ?></td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>
    <?php } ?>
</div>
</body>
</html>
