<?php

function e(string|int|null $texto): string
{
    return htmlspecialchars((string) $texto);
}

/** Mostra uma tela da pasta telas/ com o cabeçalho e o rodapé comuns. */
function tela(string $nome, string $titulo, array $dados = []): void
{
    extract($dados);
    require __DIR__ . '/../telas/topo.php';
    require __DIR__ . "/../telas/$nome.php";
    require __DIR__ . '/../telas/fim.php';
}
