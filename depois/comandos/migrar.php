<?php
// Leva funcionários, clientes e ordens do sistema antigo para o novo. O antigo só é lido.

use Balcao\Conexao;
use Balcao\Migracao;

require __DIR__ . '/../vendor/autoload.php';

function parar(string $mensagem): never
{
    fwrite(STDERR, "$mensagem\n");
    exit(1);
}

function temTabelas(PDO $banco): bool
{
    return (bool) $banco->query("SHOW TABLES LIKE 'funcionarios'")->fetch();
}

$antigo = Conexao::abrir('ANTIGO');
$novo = Conexao::abrir();

if (!temTabelas($antigo)) {
    parar('O sistema antigo ainda não tem dados.');
}
if (temTabelas($novo) && !in_array('--recriar', $argv)) {
    parar('O sistema novo já tem dados. Para apagar tudo o que há nele e migrar de novo, use: --recriar');
}

$migracao = new Migracao($antigo, $novo);

$problemas = $migracao->problemas();
if ($problemas) {
    parar("Nada foi copiado. Corrija antes no sistema antigo:\n- " . implode("\n- ", $problemas));
}

foreach (explode(';', file_get_contents('/banco/estrutura.sql')) as $comando) {
    if (trim($comando) !== '') {
        $novo->exec($comando);
    }
}

try {
    $contagens = $migracao->copiar();
} catch (RuntimeException $erro) {
    parar("A migração parou e nenhum registro foi copiado. O sistema antigo não foi alterado.\n{$erro->getMessage()}");
}

echo "Migração concluída. As quantidades conferem:\n\n";
printf("%-14s %6s %7s\n", 'tabela', 'antes', 'depois');
foreach ($contagens as $tabela => $quantidade) {
    printf("%-14s %6d %7d\n", $tabela, $quantidade['antes'], $quantidade['depois']);
}

echo "\nAs senhas antigas não valem mais. Gere um código para cada funcionário:\n";
foreach ($novo->query('SELECT usuario FROM funcionarios ORDER BY usuario') as $funcionario) {
    echo "  docker compose exec depois php comandos/gerar-codigo.php {$funcionario['usuario']}\n";
}
