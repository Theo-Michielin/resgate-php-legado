<?php

use Balcao\Clientes;
use Balcao\Conexao;
use Balcao\Ordens;
use Balcao\Sessao;

require __DIR__ . '/../src/inicio.php';

Sessao::exigirLogin();

$banco = Conexao::abrir();
$cliente = (new Clientes($banco))->encontrar(numero($_GET['id'] ?? '')) ?? naoEncontrado('Cliente não encontrado');

tela('cliente_ver', 'Cliente', ['cliente' => $cliente, 'ordens' => (new Ordens($banco))->doCliente($cliente['id'])]);
