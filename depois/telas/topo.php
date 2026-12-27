<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title><?= e($titulo) ?> - Balcão do Conserto</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div id="topo">Balcão do Conserto</div>
<?php if (isset($_SESSION['funcionario_id'])) { ?>
<div id="menu">
    <a href="index.php">Início</a> |
    <a href="clientes.php">Clientes</a> |
    <a href="ordens.php">Ordens</a> |
    <a href="sair.php">Sair</a>
    <span>Funcionário: <?= e($_SESSION['funcionario_nome']) ?></span>
</div>
<?php } ?>
<div id="conteudo">
