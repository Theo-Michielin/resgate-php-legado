<?php

use Balcao\Clientes;
use Balcao\Conexao;
use Balcao\Csrf;
use Balcao\Sessao;

require __DIR__ . '/../src/inicio.php';

Sessao::exigirLogin();

$clientes = new Clientes(Conexao::abrir());
$cliente = ['nome' => '', 'telefone' => '', 'email' => '', 'endereco' => ''];
$id = null;
$erros = [];

if (isset($_GET['id'])) {
    $id = numero($_GET['id']);
    $cliente = $clientes->encontrar($id) ?? naoEncontrado('Cliente não encontrado');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::conferir();

    foreach (['nome', 'telefone', 'email', 'endereco'] as $campo) {
        $cliente[$campo] = texto($_POST[$campo] ?? '');
    }
    $erros = $clientes->validar($cliente);

    if (!$erros) {
        if ($id) {
            $clientes->alterar($id, $cliente);
        } else {
            $id = $clientes->cadastrar($cliente);
        }
        Sessao::avisar('Cliente salvo.');
        header("Location: cliente_ver.php?id=$id");
        exit;
    }
}

tela('cliente_form', $id ? 'Editar cliente' : 'Novo cliente', [
    'id' => $id,
    'cliente' => $cliente,
    'erros' => $erros,
]);
