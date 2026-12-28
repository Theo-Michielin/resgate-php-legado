<?php

use Balcao\Conexao;
use Balcao\Csrf;
use Balcao\Funcionarios;
use Balcao\Sessao;

require __DIR__ . '/../src/inicio.php';

$usuario = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::conferir();

    $usuario = texto($_POST['usuario'] ?? '');
    $senha = texto($_POST['senha'] ?? '');

    try {
        if ($senha !== texto($_POST['repetida'] ?? '')) {
            throw new InvalidArgumentException('As senhas não são iguais.');
        }
        $funcionarios = new Funcionarios(Conexao::abrir());
        Sessao::entrar($funcionarios->criarSenha($usuario, texto($_POST['codigo'] ?? ''), $senha));
        header('Location: index.php');
        exit;
    } catch (InvalidArgumentException $problema) {
        $erro = $problema->getMessage();
    }
}

tela('primeiro_acesso', 'Criar senha', ['usuario' => $usuario, 'erro' => $erro]);
