<?php

function e(string|int|null $texto): string
{
    return htmlspecialchars((string) $texto);
}

/** Texto vindo do navegador. Se vier uma lista no lugar, é ignorada. */
function texto(mixed $valor): string
{
    return is_string($valor) ? trim($valor) : '';
}

/** Número de um registro vindo do endereço. Zero nunca existe no banco. */
function numero(mixed $valor): int
{
    return is_string($valor) && ctype_digit($valor) ? (int) $valor : 0;
}

/** Trecho para o LIKE. Os curingas % e _ passam a valer como texto comum. */
function trechoParaLike(string $texto): string
{
    return '%' . addcslashes($texto, '%_\\') . '%';
}

function data(string $valor, string $formato = 'd/m/Y'): string
{
    return (new DateTimeImmutable($valor))->format($formato);
}

/** Texto pronto para a tela, com aviso no lugar de um espaço em branco. */
function informado(?string $texto): string
{
    return (string) $texto === '' ? '<span class="nao-informado">não informado</span>' : nl2br(e($texto));
}

/** Liga o campo à mensagem de erro e deixa o cursor em um campo com problema. */
function atributosDoErro(array $erros, string $campo): string
{
    if (!isset($erros[$campo])) {
        return '';
    }

    return " aria-invalid=\"true\" aria-describedby=\"erro-$campo\"" . ($campo === array_key_first($erros) ? ' autofocus' : '');
}

function avisoDoErro(array $erros, string $campo): string
{
    return isset($erros[$campo]) ? "<p class=\"erro\" id=\"erro-$campo\">" . e($erros[$campo]) . '</p>' : '';
}

function naoEncontrado(string $mensagem): never
{
    http_response_code(404);
    tela('nao_encontrado', 'Não encontrado', ['mensagem' => $mensagem]);
    exit;
}

/** Mostra uma tela da pasta telas/ com o cabeçalho e o rodapé comuns. */
function tela(string $nome, string $titulo, array $dados = []): void
{
    extract($dados);
    require __DIR__ . '/../telas/topo.php';
    require __DIR__ . "/../telas/$nome.php";
    require __DIR__ . '/../telas/fim.php';
}
