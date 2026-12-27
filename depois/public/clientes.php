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

$sql = "SELECT * FROM clientes WHERE nome LIKE '%$busca%' OR telefone LIKE '%$busca%' ORDER BY nome";
$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Clientes - Balcão do Conserto</title>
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
    <h2>Clientes</h2>
    <form method="get" action="clientes.php">
        Nome ou telefone: <input type="text" name="busca" value="<?php echo $busca; ?>">
        <input type="submit" value="Buscar">
        <a href="cliente_form.php">Novo cliente</a>
    </form>
    <br>
    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <p>Nenhum cliente encontrado.</p>
    <?php } else { ?>
    <table class="lista">
        <tr>
            <th>Nome</th>
            <th>Telefone</th>
            <th></th>
        </tr>
        <?php while ($cliente = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?php echo $cliente['nome']; ?></td>
            <td><?php echo $cliente['telefone']; ?></td>
            <td>
                <a href="cliente_ver.php?id=<?php echo $cliente['id']; ?>">Ver</a> |
                <a href="cliente_form.php?id=<?php echo $cliente['id']; ?>">Editar</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>
</div>
</body>
</html>
