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
        Sessao::avisar("O status agora é \"$novo->value\".");
        header("Location: ordem_ver.php?id=$id");
        exit;
    } catch (MudancaNaoPermitida $problema) {
        $erro = $problema->getMessage() . ' Nada foi alterado.';
        $ordem = $ordens->encontrar($id);
    }
}

tela('ordem_ver', "Ordem $id", [
    'ordem' => $ordem,
    'historico' => $ordens->historico($id),
    'atual' => Status::from($ordem['status']),
    'erro' => $erro,
]);
