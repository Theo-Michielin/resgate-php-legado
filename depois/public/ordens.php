<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['funcionario_id'])) {
    header('Location: login.php');
    exit;
}

$busca = '';
if (isset($_GET['busca'])) {
    $busca = $_GET['busca'];
}

$sql = "SELECT ordens.*, clientes.nome AS cliente FROM ordens, clientes WHERE ordens.cliente_id = clientes.id";

// se nao for numero procura pelo texto
if ($busca == 0) {
    $sql .= " AND (clientes.nome LIKE '%$busca%' OR ordens.aparelho LIKE '%$busca%')";
} else {
    $sql .= " AND ordens.id = '$busca'";
}

$resultado = mysqli_query($conexao, $sql . " ORDER BY ordens.id DESC");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Ordens - Balcão do Conserto</title>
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
    <h2>Ordens de serviço</h2>
    <form method="get" action="ordens.php">
        Cliente, aparelho ou número: <input type="text" name="busca" value="<?php echo $busca; ?>">
        <input type="submit" value="Buscar">
        <a href="ordem_form.php">Nova ordem</a>
    </form>
    <br>
    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <p>Nenhuma ordem encontrada.</p>
    <?php } else { ?>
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
    <?php } ?>
</div>
</body>
</html>
