<?php

function e(string|int|null $texto): string
{
    return htmlspecialchars((string) $texto);
}

/** Campo de texto enviado por formulário. Uma lista no lugar do texto é ignorada. */
function texto(string $campo): string
{
    $valor = $_POST[$campo] ?? '';

    return is_string($valor) ? trim($valor) : '';
}

/** Mostra uma tela da pasta telas/ com o cabeçalho e o rodapé comuns. */
function tela(string $nome, string $titulo, array $dados = []): void
{
    extract($dados);
    require __DIR__ . '/../telas/topo.php';
    require __DIR__ . "/../telas/$nome.php";
    require __DIR__ . '/../telas/fim.php';
}
