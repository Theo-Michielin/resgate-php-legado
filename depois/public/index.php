<?php

use Balcao\Conexao;
use Balcao\Sessao;

require __DIR__ . '/../src/inicio.php';

Sessao::exigirLogin();

$ordens = Conexao::abrir()->query(
    "SELECT ordens.id, ordens.aparelho, ordens.status, ordens.data_entrada, clientes.nome AS cliente
     FROM ordens
     JOIN clientes ON clientes.id = ordens.cliente_id
     WHERE ordens.status <> 'entregue'
     ORDER BY ordens.data_entrada"
)->fetchAll();

tela('inicio', 'Início', ['ordens' => $ordens]);
