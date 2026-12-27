<?php

use Balcao\Conexao;
use Balcao\Ordens;
use Balcao\Sessao;

require __DIR__ . '/../src/inicio.php';

Sessao::exigirLogin();

tela('inicio', 'Início', ['ordens' => (new Ordens(Conexao::abrir()))->emAberto()]);
