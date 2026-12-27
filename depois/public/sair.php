<?php

use Balcao\Csrf;
use Balcao\Sessao;

require __DIR__ . '/../src/inicio.php';

// Só sai por formulário: um link em outro site não deve encerrar a sessão de ninguém.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::conferir();
    Sessao::sair();
}

header('Location: index.php');
