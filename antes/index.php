<?php
$conexao = mysqli_connect(getenv('BANCO_SERVIDOR'), getenv('BANCO_USUARIO'), getenv('BANCO_SENHA'), getenv('BANCO_NOME'));
$resultado = mysqli_query($conexao, 'SELECT DATABASE() AS banco, VERSION() AS versao');
$linha = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Teste do ambiente: antes</title>
</head>
<body>
    <h1>Balcão do Conserto: antes</h1>
    <p>PHP: <?php echo PHP_VERSION; ?></p>
    <p>MySQL: <?php echo $linha['versao']; ?></p>
    <p>Banco: <?php echo $linha['banco']; ?></p>
</body>
</html>
