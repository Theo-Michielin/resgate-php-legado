<?php

namespace Balcao;

use PDO;

class Clientes
{
    private const LIMITES = ['nome' => 100, 'telefone' => 20, 'email' => 100, 'endereco' => 200];

    public function __construct(private PDO $banco)
    {
    }

    public function buscar(string $texto): array
    {
        // % e _ são curingas do LIKE; aqui devem valer como texto comum.
        $trecho = '%' . addcslashes($texto, '%_\\') . '%';
        $consulta = $this->banco->prepare(
            'SELECT id, nome, telefone FROM clientes WHERE nome LIKE ? OR telefone LIKE ? ORDER BY nome'
        );
        $consulta->execute([$trecho, $trecho]);

        return $consulta->fetchAll();
    }

    public function encontrar(int $id): ?array
    {
        $consulta = $this->banco->prepare('SELECT id, nome, telefone, email, endereco FROM clientes WHERE id = ?');
        $consulta->execute([$id]);

        return $consulta->fetch() ?: null;
    }

    public function ordens(int $id): array
    {
        $consulta = $this->banco->prepare(
            'SELECT id, aparelho, status, data_entrada FROM ordens WHERE cliente_id = ? ORDER BY data_entrada DESC'
        );
        $consulta->execute([$id]);

        return $consulta->fetchAll();
    }

    /** Devolve uma mensagem para cada campo com problema. */
    public function validar(array $dados): array
    {
        $erros = [];

        foreach (self::LIMITES as $campo => $limite) {
            if (mb_strlen($dados[$campo]) > $limite) {
                $erros[$campo] = "Use no máximo $limite caracteres";
            }
        }
        if ($dados['nome'] === '') {
            $erros['nome'] = 'Preencha o nome do cliente';
        }
        if ($dados['email'] !== '' && !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            $erros['email'] ??= 'Confira o e-mail. Exemplo: nome@example.com';
        }

        return $erros;
    }

    public function cadastrar(array $dados): void
    {
        $this->banco
            ->prepare('INSERT INTO clientes (nome, telefone, email, endereco) VALUES (?, ?, ?, ?)')
            ->execute([$dados['nome'], $dados['telefone'], $dados['email'], $dados['endereco']]);
    }

    public function alterar(int $id, array $dados): void
    {
        $this->banco
            ->prepare('UPDATE clientes SET nome = ?, telefone = ?, email = ?, endereco = ? WHERE id = ?')
            ->execute([$dados['nome'], $dados['telefone'], $dados['email'], $dados['endereco'], $id]);
    }
}
