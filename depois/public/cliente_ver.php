<?php

use Balcao\Clientes;
use Balcao\Conexao;
use Balcao\Sessao;

require __DIR__ . '/../src/inicio.php';

Sessao::exigirLogin();

$clientes = new Clientes(Conexao::abrir());
$cliente = $clientes->encontrar(numero($_GET['id'] ?? ''));

if (!$cliente) {
    naoEncontrado('Cliente não encontrado');
}

tela('cliente_ver', 'Cliente', ['cliente' => $cliente, 'ordens' => $clientes->ordens($cliente['id'])]);
