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

    public static function exigirLogin(): void
    {
        if (!isset($_SESSION['funcionario_id'])) {
            header('Location: login.php');
            exit;
        }
    }
}
