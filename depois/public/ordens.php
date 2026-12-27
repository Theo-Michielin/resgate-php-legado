<?php

use Balcao\Conexao;
use Balcao\Ordens;
use Balcao\Sessao;

require __DIR__ . '/../src/inicio.php';

Sessao::exigirLogin();

$busca = texto($_GET['busca'] ?? '');
$ordens = (new Ordens(Conexao::abrir()))->buscar($busca);

tela('ordens', 'Ordens', ['busca' => $busca, 'ordens' => $ordens]);
