<?php

namespace Balcao;

class Sessao
{
    public static function iniciar(): void
    {
        // Nome próprio: em localhost, o antes/ e o depois/ dividiriam o mesmo cookie.
        session_name('balcao');
        session_start([
            'use_strict_mode' => true,
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'cookie_secure' => !empty($_SERVER['HTTPS']),
        ]);
    }

    public static function entrar(array $funcionario): void
    {
        // Um ID conhecido por outra pessoa antes do login deixa de valer.
        session_regenerate_id(true);
        $_SESSION = [
            'funcionario_id' => $funcionario['id'],
            'funcionario_nome' => $funcionario['nome'],
        ];
    }

    public static function sair(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    /** Guarda uma mensagem para a próxima página, que abre depois de salvar. */
    public static function avisar(string $mensagem): void
    {
        $_SESSION['aviso'] = $mensagem;
    }

    /** Devolve a mensagem e a apaga, para aparecer uma vez só. */
    public static function aviso(): string
    {
        $mensagem = $_SESSION['aviso'] ?? '';
        unset($_SESSION['aviso']);

        return $mensagem;
    }

    public static function exigirLogin(): void
    {
        if (!isset($_SESSION['funcionario_id'])) {
            header('Location: login.php');
            exit;
        }
    }
}
