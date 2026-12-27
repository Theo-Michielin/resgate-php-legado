<?php

namespace Balcao;

/**
 * Cada formulário leva um código que só esta sessão conhece.
 * Outro site consegue enviar o formulário, mas não consegue descobrir o código.
 */
class Csrf
{
    public static function campo(): string
    {
        $_SESSION['codigo_csrf'] ??= bin2hex(random_bytes(32));

        return '<input type="hidden" name="codigo_csrf" value="' . $_SESSION['codigo_csrf'] . '">';
    }

    public static function conferir(): void
    {
        $recebido = $_POST['codigo_csrf'] ?? '';

        if (!is_string($recebido) || !hash_equals($_SESSION['codigo_csrf'] ?? '', $recebido) || $recebido === '') {
            http_response_code(403);
            tela('formulario_expirado', 'Formulário expirado');
            exit;
        }
    }
}
