<?php
// Cria um funcionário. A senha é pedida aqui e não aparece enquanto é digitada.

use Balcao\Conexao;
use Balcao\Funcionarios;

require __DIR__ . '/../vendor/autoload.php';

function perguntar(string $pergunta, bool $esconder = false): string
{
    $esconder = $esconder && stream_isatty(STDIN);

    echo $pergunta;
    if ($esconder) {
        shell_exec('stty -echo');
    }
    $resposta = trim((string) fgets(STDIN));
    if ($esconder) {
        shell_exec('stty echo');
        echo "\n";
    }

    return $resposta;
}

$nome = perguntar('Nome: ');
$usuario = perguntar('Usuário: ');
$senha = perguntar('Senha (pelo menos 8 caracteres): ', true);

if (perguntar('Repita a senha: ', true) !== $senha) {
    fwrite(STDERR, "\nAs senhas não são iguais. Nada foi criado.\n");
    exit(1);
}

try {
    (new Funcionarios(Conexao::abrir()))->criar($nome, $usuario, $senha);
} catch (InvalidArgumentException $erro) {
    fwrite(STDERR, "\n{$erro->getMessage()} Nada foi criado.\n");
    exit(1);
} catch (PDOException $erro) {
    // 42S02 e 42S22: falta a tabela ou uma coluna.
    if (!in_array($erro->getCode(), ['42S02', '42S22'], true)) {
        throw $erro;
    }
    fwrite(STDERR, "\nO banco ainda não está pronto. Rode antes: docker compose run --rm migracao\n");
    exit(1);
}

echo "\nFuncionário criado. Entre com o usuário \"$usuario\".\n";
