<?php
// Toda página do sistema começa por aqui.

use Balcao\Sessao;

require __DIR__ . '/../vendor/autoload.php';

date_default_timezone_set('America/Sao_Paulo');

// O detalhe do erro vai para o registro do servidor; a pessoa vê só o necessário.
set_exception_handler(function (Throwable $erro): void {
    error_log((string) $erro);
    http_response_code(500);
    echo '<p>Algo deu errado e a operação pode não ter sido concluída. Volte e confira antes de tentar de novo.</p>';
});

Sessao::iniciar();
