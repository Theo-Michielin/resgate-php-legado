<?php
$pagina = basename($_SERVER['SCRIPT_NAME'], '.php');
$menu = [
    'index' => ['Início', ['index']],
    'clientes' => ['Clientes', ['clientes', 'cliente_form', 'cliente_ver']],
    'ordens' => ['Ordens', ['ordens', 'ordem_form', 'ordem_ver']],
];
$aviso = Balcao\Sessao::aviso();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> - Balcão do Conserto</title>
    <?php // O número muda junto com o arquivo, e o navegador não usa um visual antigo. ?>
    <link rel="stylesheet" href="estilo.css?v=<?= filemtime(__DIR__ . '/../public/estilo.css') ?>">
</head>
<body>
<a class="pular" href="#conteudo">Ir para o conteúdo</a>
<header id="topo">Balcão do Conserto</header>
<?php if (isset($_SESSION['funcionario_id'])) { ?>
<nav id="menu" aria-label="Menu">
    <?php foreach ($menu as $destino => [$rotulo, $paginas]) { ?>
    <a href="<?= $destino ?>.php"<?= in_array($pagina, $paginas, true) ? ' aria-current="true"' : '' ?>><?= $rotulo ?></a>
    <?php } ?>
    <span class="funcionario">Funcionário: <?= e($_SESSION['funcionario_nome']) ?></span>
    <form method="post" action="sair.php">
        <?= Balcao\Csrf::campo() ?>
        <button class="secundario">Sair</button>
    </form>
</nav>
<?php } ?>
<main id="conteudo" tabindex="-1">
    <?php if ($aviso !== '') { ?>
    <p class="mensagem" role="status"><?= e($aviso) ?></p>
    <?php } ?>
