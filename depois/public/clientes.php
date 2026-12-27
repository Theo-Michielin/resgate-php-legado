<?php
require __DIR__ . '/../vendor/autoload.php';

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

$titulo = 'Clientes';
require __DIR__ . '/../telas/topo.php';
?>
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
<?php require __DIR__ . '/../telas/fim.php'; ?>
