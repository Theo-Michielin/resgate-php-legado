<?php

use Balcao\Conexao;
use Balcao\Csrf;
use Balcao\Funcionarios;
use Balcao\Sessao;

require __DIR__ . '/../src/inicio.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::conferir();

    $funcionarios = new Funcionarios(Conexao::abrir());
    $funcionario = $funcionarios->autenticar(texto($_POST['usuario'] ?? ''), texto($_POST['senha'] ?? ''));

    if ($funcionario) {
        Sessao::entrar($funcionario);
        header('Location: index.php');
        exit;
    }
    $erro = 'Usuário ou senha inválidos';
}

tela('login', 'Entrar', ['erro' => $erro]);
