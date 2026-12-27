<?php

use Balcao\Clientes;
use Balcao\Conexao;
use Balcao\Sessao;

require __DIR__ . '/../src/inicio.php';

Sessao::exigirLogin();

$busca = texto($_GET['busca'] ?? '');
$clientes = (new Clientes(Conexao::abrir()))->buscar($busca);

tela('clientes', 'Clientes', ['busca' => $busca, 'clientes' => $clientes]);
