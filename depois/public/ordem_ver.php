<?php

use Balcao\Conexao;
use Balcao\Csrf;
use Balcao\MudancaNaoPermitida;
use Balcao\Ordens;
use Balcao\Sessao;
use Balcao\Status;

require __DIR__ . '/../src/inicio.php';

Sessao::exigirLogin();

$ordens = new Ordens(Conexao::abrir());
$id = numero($_GET['id'] ?? '');
$ordem = $ordens->encontrar($id) ?? naoEncontrado('Ordem não encontrada');
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::conferir();

    $novo = Status::tryFrom(texto($_POST['status'] ?? ''));
    try {
        if (!$novo) {
            throw new MudancaNaoPermitida('Esse status não existe.');
        }
        $ordens->alterarStatus($id, $novo, $_SESSION['funcionario_id']);
        header("Location: ordem_ver.php?id=$id");
        exit;
    } catch (MudancaNaoPermitida $problema) {
        $erro = $problema->getMessage() . ' Nada foi alterado.';
        $ordem = $ordens->encontrar($id);
    }
}

$status = Status::from($ordem['status']);

tela('ordem_ver', "Ordem $id", [
    'ordem' => $ordem,
    'historico' => $ordens->historico($id),
    'proximo' => $status->proximo(),
    'anterior' => $status->anterior(),
    'erro' => $erro,
]);
