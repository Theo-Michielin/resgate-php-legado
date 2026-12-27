<?php
// Cria as tabelas e os dados inventados do sistema legado.
// Fica fora da pasta antes/ para não poder ser aberto pelo navegador.

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conexao = mysqli_connect(getenv('BANCO_SERVIDOR'), getenv('BANCO_USUARIO'), getenv('BANCO_SENHA'), getenv('BANCO_NOME'));
mysqli_set_charset($conexao, 'utf8mb4');

$jaExiste = mysqli_num_rows(mysqli_query($conexao, "SHOW TABLES LIKE 'funcionarios'")) > 0;
if ($jaExiste && !in_array('--recriar', $argv)) {
    echo "O banco já tem dados. Para apagar tudo e criar de novo, use: --recriar\n";
    exit(1);
}

mysqli_multi_query($conexao, file_get_contents(__DIR__ . '/estrutura.sql'));
while (mysqli_more_results($conexao)) {
    mysqli_next_result($conexao);
}

function inserir($conexao, $sql, $linhas)
{
    $comando = mysqli_prepare($conexao, $sql);
    foreach ($linhas as $linha) {
        mysqli_stmt_bind_param($comando, str_repeat('s', count($linha)), ...$linha);
        mysqli_stmt_execute($comando);
    }
}

$senha = bin2hex(random_bytes(5));
inserir($conexao, 'INSERT INTO funcionarios (nome, usuario, senha) VALUES (?, ?, ?)', [
    ['Marina Lopes', 'marina', md5($senha)],
]);

// O DDD 00 não existe, e example.com é reservado para exemplos.
inserir($conexao, 'INSERT INTO clientes (nome, telefone, email, endereco) VALUES (?, ?, ?, ?)', [
    ['Ana Paula Ferreira', '(00) 90000-0001', 'ana@example.com', 'Rua Inventada, 10'],
    ['João Batista Nunes', '(00) 90000-0002', 'joao@example.com', 'Rua Inventada, 25'],
    ["Helena D'Ávila", '(00) 90000-0003', 'helena@example.com', 'Avenida Fictícia, 300'],
    ['Carlos Eduardo Pires', '(00) 90000-0004', '', 'Travessa do Exemplo, 7'],
    ['Mercado Dois Irmãos', '(00) 90000-0005', 'mercado@example.com', 'Avenida Fictícia, 512'],
    ['Sônia Regina Alves', '(00) 90000-0006', '', ''],
]);

inserir($conexao, 'INSERT INTO ordens (cliente_id, aparelho, defeito, observacoes, status, data_entrada, data_entrega) VALUES (?, ?, ?, ?, ?, ?, ?)', [
    [1, 'Notebook 15 polegadas', 'Não liga', 'Veio com carregador', 'entregue', '2026-11-03', '2026-11-10'],
    [2, 'Celular', 'Tela quebrada', '', 'entregue', '2026-11-12', '2026-11-14'],
    [5, 'Impressora térmica', 'Imprime falhado', 'Cliente usa no caixa, tem pressa', 'pronto', '2026-12-01', null],
    [3, 'Tablet', 'Bateria descarrega rápido', '', 'pronto', '2026-12-04', null],
    [1, 'Celular', 'Não carrega', 'Conector com folga', 'em conserto', '2026-12-09', null],
    [4, 'Computador de mesa', 'Desliga sozinho', 'Só o gabinete, sem cabos', 'em conserto', '2026-12-11', null],
    [5, 'Monitor', 'Imagem piscando', '', 'recebido', '2026-12-15', null],
    [2, 'Notebook 14 polegadas', 'Teclado com teclas que não funcionam', '', 'recebido', '2026-12-16', null],
]);

echo "Dados criados: 1 funcionário, 6 clientes e 8 ordens.\n";
echo "Usuário: marina\n";
echo "Senha:   $senha\n";
echo "Guarde a senha: ela não será mostrada de novo.\n";
