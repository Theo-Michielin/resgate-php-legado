<?php

use Balcao\Clientes;
use Balcao\Conexao;
use Balcao\Csrf;
use Balcao\Ordens;
use Balcao\Sessao;

require __DIR__ . '/../src/inicio.php';

Sessao::exigirLogin();

$banco = Conexao::abrir();
$ordens = new Ordens($banco);
$ordem = [
    'cliente_id' => texto($_GET['cliente_id'] ?? ''),
    'aparelho' => '',
    'defeito' => '',
    'observacoes' => '',
    'data_entrada' => date('Y-m-d'),
];
$id = null;
$erros = [];

if (isset($_GET['id'])) {
    $id = numero($_GET['id']);
    $ordem = $ordens->encontrar($id) ?? naoEncontrado('Ordem não encontrada');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::conferir();

    foreach (['cliente_id', 'aparelho', 'defeito', 'observacoes', 'data_entrada'] as $campo) {
        $ordem[$campo] = texto($_POST[$campo] ?? '');
    }
    $erros = $ordens->validar($ordem);

    if (!$erros) {
        if ($id) {
            $ordens->alterar($id, $ordem);
        } else {
            $id = $ordens->abrir($ordem, $_SESSION['funcionario_id']);
        }
        header("Location: ordem_ver.php?id=$id");
        exit;
    }
}

tela('ordem_form', $id ? "Editar ordem $id" : 'Nova ordem', [
    'id' => $id,
    'ordem' => $ordem,
    'erros' => $erros,
    'clientes' => (new Clientes($banco))->buscar(''),
]);
