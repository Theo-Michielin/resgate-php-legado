<?php
require __DIR__ . '/../vendor/autoload.php';

session_start();
include 'conexao.php';

if (!isset($_SESSION['funcionario_id'])) {
    header('Location: login.php');
    exit;
}

$sql = "SELECT ordens.*, clientes.nome AS cliente FROM ordens, clientes WHERE ordens.cliente_id = clientes.id AND status <> 'entregue' ORDER BY data_entrada";
$resultado = mysqli_query($conexao, $sql);

$titulo = 'Início';
require __DIR__ . '/../telas/topo.php';
?>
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
<?php require __DIR__ . '/../telas/fim.php'; ?>
