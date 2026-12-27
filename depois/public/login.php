<?php
require __DIR__ . '/../vendor/autoload.php';

session_start();
include 'conexao.php';

$erro = '';

if (isset($_POST['usuario'])) {
    $usuario = $_POST['usuario'];
    $senha = md5($_POST['senha']);

    $sql = "SELECT * FROM funcionarios WHERE usuario = '$usuario' AND senha = '$senha'";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $funcionario = mysqli_fetch_assoc($resultado);
        $_SESSION['funcionario_id'] = $funcionario['id'];
        $_SESSION['funcionario_nome'] = $funcionario['nome'];
        header('Location: index.php');
        exit;
    } else {
        $erro = 'Usuário ou senha inválidos';
    }
}

$titulo = 'Entrar';
require __DIR__ . '/../telas/topo.php';
?>
    <h2>Entrar no sistema</h2>
    <?php if ($erro != '') { ?>
        <p class="erro"><?php echo $erro; ?></p>
    <?php } ?>
    <form method="post" action="login.php">
        <table>
            <tr>
                <td>Usuário:</td>
                <td><input type="text" name="usuario"></td>
            </tr>
            <tr>
                <td>Senha:</td>
                <td><input type="password" name="senha"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Entrar"></td>
            </tr>
        </table>
    </form>
<?php require __DIR__ . '/../telas/fim.php'; ?>
