<?php

namespace Balcao;

use PDO;
use RuntimeException;

/** Copia os dados do sistema antigo. As senhas ficam para trás: MD5 não protege mais. */
class Migracao
{
    // Clientes vêm antes das ordens, que dependem deles.
    private const COLUNAS = [
        'funcionarios' => ['id', 'nome', 'usuario'],
        'clientes' => ['id', 'nome', 'telefone', 'email', 'endereco'],
        'ordens' => ['id', 'cliente_id', 'aparelho', 'defeito', 'observacoes', 'status', 'data_entrada', 'data_entrega'],
    ];

    // O sistema antigo aceitava estes casos. O novo, não.
    private const PROBLEMAS = [
        'Funcionário %d está sem nome ou usuário' =>
            "SELECT id FROM funcionarios WHERE COALESCE(TRIM(nome), '') = '' OR COALESCE(TRIM(usuario), '') = ''",
        'Funcionário %d tem o mesmo usuário de outro' =>
            'SELECT id FROM funcionarios WHERE usuario IN (SELECT usuario FROM funcionarios GROUP BY usuario HAVING COUNT(*) > 1)',
        'Cliente %d está sem nome' =>
            "SELECT id FROM clientes WHERE COALESCE(TRIM(nome), '') = ''",
        'Ordem %d é de um cliente que não existe' =>
            'SELECT ordens.id FROM ordens LEFT JOIN clientes ON clientes.id = ordens.cliente_id WHERE clientes.id IS NULL',
        'Ordem %d está sem aparelho, defeito ou data de entrada' =>
            "SELECT id FROM ordens WHERE COALESCE(TRIM(aparelho), '') = '' OR COALESCE(TRIM(defeito), '') = '' OR data_entrada IS NULL",
    ];

    public function __construct(private PDO $antigo, private PDO $novo)
    {
        // Daqui em diante o banco antigo só pode ser lido, e não muda no meio da cópia.
        $this->antigo->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT, READ ONLY');
    }

    /** Lista o que precisa ser corrigido no sistema antigo antes da cópia. */
    public function problemas(): array
    {
        $problemas = [];

        foreach (self::PROBLEMAS as $mensagem => $consulta) {
            foreach ($this->antigo->query($consulta)->fetchAll(PDO::FETCH_COLUMN) as $id) {
                $problemas[] = sprintf($mensagem, $id);
            }
        }
        foreach ($this->antigo->query('SELECT id, status FROM ordens') as $ordem) {
            if (!Status::tryFrom((string) $ordem['status'])) {
                $problemas[] = "Ordem {$ordem['id']} tem um status desconhecido: \"{$ordem['status']}\"";
            }
        }

        return $problemas;
    }

    /** Copia tudo ou nada. Devolve quantos registros havia no antigo e quantos chegaram ao novo. */
    public function copiar(): array
    {
        $contagens = [];
        $this->novo->beginTransaction();

        foreach (self::COLUNAS as $tabela => $colunas) {
            $this->copiarTabela($tabela, $colunas);

            $contagens[$tabela] = ['antes' => $this->contar($this->antigo, $tabela), 'depois' => $this->contar($this->novo, $tabela)];
            if ($contagens[$tabela]['antes'] !== $contagens[$tabela]['depois']) {
                $this->novo->rollBack();
                throw new RuntimeException("A quantidade de $tabela não confere.");
            }
        }
        $this->novo->commit();

        return $contagens;
    }

    private function copiarTabela(string $tabela, array $colunas): void
    {
        $nomes = implode(', ', $colunas);
        $inserir = $this->novo->prepare(
            "INSERT INTO $tabela ($nomes) VALUES (" . implode(', ', array_fill(0, count($colunas), '?')) . ')'
        );

        foreach ($this->antigo->query("SELECT $nomes FROM $tabela") as $linha) {
            $inserir->execute(array_values($linha));
        }
    }

    private function contar(PDO $banco, string $tabela): int
    {
        return (int) $banco->query("SELECT COUNT(*) FROM $tabela")->fetchColumn();
    }
}
