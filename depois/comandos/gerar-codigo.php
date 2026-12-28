<?php
// Gera um código para o funcionário criar a própria senha, no primeiro acesso ou se ela for esquecida.

use Balcao\Conexao;
use Balcao\Funcionarios;

require __DIR__ . '/../vendor/autoload.php';

if ($argc !== 2) {
    fwrite(STDERR, "Informe o usuário. Exemplo: php comandos/gerar-codigo.php marina\n");
    exit(1);
}

try {
    $codigo = (new Funcionarios(Conexao::abrir()))->gerarCodigo($argv[1]);
} catch (InvalidArgumentException $erro) {
    fwrite(STDERR, "{$erro->getMessage()}\n");
    exit(1);
} catch (PDOException $erro) {
    // 42S02 e 42S22: falta a tabela ou uma coluna.
    if (!in_array($erro->getCode(), ['42S02', '42S22'], true)) {
        throw $erro;
    }
    fwrite(STDERR, "\nO banco ainda não está pronto. Rode antes: docker compose run --rm migracao\n");
    exit(1);
}

echo "Código de \"$argv[1]\": $codigo\n";
echo "Vale por 24 horas e só uma vez. Um código gerado antes deixou de valer.\n";
echo "Na tela de entrada, a pessoa clica em \"Tenho um código para criar minha senha\".\n";
