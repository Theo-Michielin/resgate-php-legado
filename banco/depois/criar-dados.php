<?php
// Cria as tabelas e os dados inventados do depois/.
// Fica fora da pasta public/ para não poder ser aberto pelo navegador.

$banco = new PDO(
    'mysql:host=' . getenv('BANCO_SERVIDOR') . ';dbname=' . getenv('BANCO_NOME') . ';charset=utf8mb4',
    getenv('BANCO_USUARIO'),
    getenv('BANCO_SENHA')
);

$jaExiste = $banco->query("SHOW TABLES LIKE 'funcionarios'")->fetch();
if ($jaExiste && !in_array('--recriar', $argv)) {
    echo "O banco já tem dados. Para apagar tudo, inclusive os funcionários, e criar de novo, use: --recriar\n";
    exit(1);
}

foreach (explode(';', file_get_contents(__DIR__ . '/estrutura.sql')) as $comando) {
    if (trim($comando) !== '') {
        $banco->exec($comando);
    }
}

function inserir(PDO $banco, string $sql, array $linhas): void
{
    $comando = $banco->prepare($sql);
    foreach ($linhas as $linha) {
        $comando->execute($linha);
    }
}

// O DDD 00 não existe, e example.com é reservado para exemplos.
inserir($banco, 'INSERT INTO clientes (nome, telefone, email, endereco) VALUES (?, ?, ?, ?)', [
    ['Ana Paula Ferreira', '(00) 90000-0001', 'ana@example.com', 'Rua Inventada, 10'],
    ['João Batista Nunes', '(00) 90000-0002', 'joao@example.com', 'Rua Inventada, 25'],
    ["Helena D'Ávila", '(00) 90000-0003', 'helena@example.com', 'Avenida Fictícia, 300'],
    ['Carlos Eduardo Pires', '(00) 90000-0004', '', 'Travessa do Exemplo, 7'],
    ['Mercado Dois Irmãos', '(00) 90000-0005', 'mercado@example.com', 'Avenida Fictícia, 512'],
    ['Sônia Regina Alves', '(00) 90000-0006', '', ''],
]);

inserir($banco, 'INSERT INTO ordens (cliente_id, aparelho, defeito, observacoes, status, data_entrada, data_entrega) VALUES (?, ?, ?, ?, ?, ?, ?)', [
    [1, 'Notebook 15 polegadas', 'Não liga', 'Veio com carregador', 'entregue', '2026-11-03', '2026-11-10'],
    [2, 'Celular', 'Tela quebrada', '', 'entregue', '2026-11-12', '2026-11-14'],
    [5, 'Impressora térmica', 'Imprime falhado', 'Cliente usa no caixa, tem pressa', 'pronto', '2026-12-01', null],
    [3, 'Tablet', 'Bateria descarrega rápido', '', 'pronto', '2026-12-04', null],
    [1, 'Celular', 'Não carrega', 'Conector com folga', 'em conserto', '2026-12-09', null],
    [4, 'Computador de mesa', 'Desliga sozinho', 'Só o gabinete, sem cabos', 'em conserto', '2026-12-11', null],
    [5, 'Monitor', 'Imagem piscando', '', 'recebido', '2026-12-15', null],
    [2, 'Notebook 14 polegadas', 'Teclado com teclas que não funcionam', '', 'recebido', '2026-12-16', null],
]);

echo "Dados criados: 6 clientes e 8 ordens.\n";
echo "Agora crie um funcionário: php comandos/criar-funcionario.php\n";
