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
$cliente = array('nome' => '', 'telefone' => '', 'email' => '', 'endereco' => '');

if (isset($_POST['nome'])) {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $endereco = $_POST['endereco'];

    if ($nome == '') {
        $erro = 'Preencha o nome do cliente';
        $cliente = $_POST;
    } else {
        if ($id == '') {
            mysqli_query($conexao, "INSERT INTO clientes (nome, telefone, email, endereco) VALUES ('$nome', '$telefone', '$email', '$endereco')");
        } else {
            mysqli_query($conexao, "UPDATE clientes SET nome = '$nome', telefone = '$telefone', email = '$email', endereco = '$endereco' WHERE id = $id");
        }
        header('Location: clientes.php');
        exit;
    }
} elseif ($id != '') {
    $resultado = mysqli_query($conexao, "SELECT * FROM clientes WHERE id = $id");
    $cliente = mysqli_fetch_assoc($resultado);
}

$campos = array('nome' => 'Nome', 'telefone' => 'Telefone', 'email' => 'E-mail', 'endereco' => 'Endereço');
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
    <h2><?php echo $id == '' ? 'Novo cliente' : 'Editar cliente'; ?></h2>
    <?php if ($erro != '') { ?>
        <p class="erro"><?php echo $erro; ?></p>
    <?php } ?>
    <form method="post" action="cliente_form.php<?php if ($id != '') echo '?id=' . $id; ?>">
        <table>
            <?php while (list($campo, $rotulo) = each($campos)) { ?>
            <tr>
                <td><?php echo $rotulo; ?>:</td>
                <td><input type="text" name="<?php echo $campo; ?>" size="40" value="<?php echo $cliente[$campo]; ?>"></td>
            </tr>
            <?php } ?>
            <tr>
                <td></td>
                <td><input type="submit" value="Salvar"></td>
            </tr>
        </table>
    </form>
</div>
</body>
</html>
