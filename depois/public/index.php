<?php

$conexao = new PDO(
    'mysql:host=' . getenv('BANCO_SERVIDOR') . ';dbname=' . getenv('BANCO_NOME') . ';charset=utf8mb4',
    getenv('BANCO_USUARIO'),
    getenv('BANCO_SENHA')
);
$linha = $conexao->query('SELECT DATABASE() AS banco, VERSION() AS versao')->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Teste do ambiente: depois</title>
</head>
<body>
    <h1>Balcão do Conserto: depois</h1>
    <p>PHP: <?= PHP_VERSION ?></p>
    <p>MySQL: <?= htmlspecialchars($linha['versao']) ?></p>
    <p>Banco: <?= htmlspecialchars($linha['banco']) ?></p>
</body>
</html>
