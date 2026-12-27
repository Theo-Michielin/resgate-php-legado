<?php

namespace Balcao;

use DateTimeImmutable;
use PDO;
use Throwable;

class Ordens
{
    private const COLUNAS_DA_LISTA = 'ordens.id, ordens.aparelho, ordens.status, ordens.data_entrada, clientes.nome AS cliente
         FROM ordens
         JOIN clientes ON clientes.id = ordens.cliente_id';

    private const LIMITES = ['aparelho' => 100, 'defeito' => 2000, 'observacoes' => 2000];

    public function __construct(private PDO $banco)
    {
    }

    public function emAberto(): array
    {
        return $this->consultar(
            'SELECT ' . self::COLUNAS_DA_LISTA . ' WHERE ordens.status <> ? ORDER BY ordens.data_entrada, ordens.id',
            [Status::Entregue->value]
        );
    }

    /** Só números: procura pelo número da ordem. Qualquer outro texto: por cliente ou aparelho. */
    public function buscar(string $texto): array
    {
        if (ctype_digit($texto)) {
            return $this->consultar('SELECT ' . self::COLUNAS_DA_LISTA . ' WHERE ordens.id = ?', [(int) $texto]);
        }

        $trecho = trechoParaLike($texto);

        return $this->consultar(
            'SELECT ' . self::COLUNAS_DA_LISTA . ' WHERE clientes.nome LIKE ? OR ordens.aparelho LIKE ? ORDER BY ordens.id DESC',
            [$trecho, $trecho]
        );
    }

    public function doCliente(int $clienteId): array
    {
        return $this->consultar(
            'SELECT ' . self::COLUNAS_DA_LISTA . ' WHERE ordens.cliente_id = ? ORDER BY ordens.data_entrada DESC, ordens.id DESC',
            [$clienteId]
        );
    }

    public function encontrar(int $id): ?array
    {
        return $this->consultar(
            'SELECT ordens.*, clientes.nome AS cliente, clientes.telefone
             FROM ordens
             JOIN clientes ON clientes.id = ordens.cliente_id
             WHERE ordens.id = ?',
            [$id]
        )[0] ?? null;
    }

    public function historico(int $id): array
    {
        return $this->consultar(
            'SELECT historico_status.status_anterior, historico_status.status_novo, historico_status.mudou_em,
                    funcionarios.nome AS funcionario
             FROM historico_status
             JOIN funcionarios ON funcionarios.id = historico_status.funcionario_id
             WHERE historico_status.ordem_id = ?
             ORDER BY historico_status.id DESC',
            [$id]
        );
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
        if ($dados['aparelho'] === '') {
            $erros['aparelho'] = 'Preencha o aparelho';
        }
        if ($dados['defeito'] === '') {
            $erros['defeito'] = 'Preencha o defeito relatado';
        }
        if (!$this->consultar('SELECT id FROM clientes WHERE id = ?', [numero($dados['cliente_id'])])) {
            $erros['cliente_id'] = 'Escolha um cliente da lista';
        }

        $data = DateTimeImmutable::createFromFormat('!Y-m-d', $dados['data_entrada']);
        if (!$data || $data->format('Y-m-d') !== $dados['data_entrada']) {
            $erros['data_entrada'] = 'Preencha uma data válida';
        } elseif ($data > new DateTimeImmutable('today')) {
            $erros['data_entrada'] = 'A data de entrada não pode ser depois de hoje';
        }

        return $erros;
    }

    /** Abre a ordem e devolve o número dela. */
    public function abrir(array $dados, int $funcionarioId): int
    {
        return $this->emTransacao(function () use ($dados, $funcionarioId): int {
            $this->consultar(
                'INSERT INTO ordens (cliente_id, aparelho, defeito, observacoes, status, data_entrada) VALUES (?, ?, ?, ?, ?, ?)',
                [
                    $dados['cliente_id'],
                    $dados['aparelho'],
                    $dados['defeito'],
                    $dados['observacoes'],
                    Status::Recebido->value,
                    $dados['data_entrada'],
                ]
            );
            $id = (int) $this->banco->lastInsertId();
            $this->registrar($id, null, Status::Recebido, $funcionarioId);

            return $id;
        });
    }

    public function alterar(int $id, array $dados): void
    {
        $this->consultar(
            'UPDATE ordens SET cliente_id = ?, aparelho = ?, defeito = ?, observacoes = ?, data_entrada = ? WHERE id = ?',
            [$dados['cliente_id'], $dados['aparelho'], $dados['defeito'], $dados['observacoes'], $dados['data_entrada'], $id]
        );
    }

    public function alterarStatus(int $id, Status $novo, int $funcionarioId): void
    {
        $this->emTransacao(function () use ($id, $novo, $funcionarioId): void {
            // FOR UPDATE faz um segundo funcionário esperar, em vez de decidir com o status antigo.
            $ordem = $this->consultar('SELECT status FROM ordens WHERE id = ? FOR UPDATE', [$id])[0];
            $atual = Status::from($ordem['status']);

            if (!$atual->podeMudarPara($novo)) {
                throw new MudancaNaoPermitida(
                    $atual === $novo
                        ? "A ordem já está com o status \"$atual->value\"."
                        : "Não é possível mudar de \"$atual->value\" para \"$novo->value\"."
                );
            }

            $this->consultar(
                'UPDATE ordens SET status = ?, data_entrega = ? WHERE id = ?',
                [$novo->value, $novo === Status::Entregue ? date('Y-m-d') : null, $id]
            );
            $this->registrar($id, $atual, $novo, $funcionarioId);
        });
    }

    private function registrar(int $ordemId, ?Status $anterior, Status $novo, int $funcionarioId): void
    {
        $this->consultar(
            'INSERT INTO historico_status (ordem_id, funcionario_id, status_anterior, status_novo, mudou_em) VALUES (?, ?, ?, ?, ?)',
            [$ordemId, $funcionarioId, $anterior?->value, $novo->value, date('Y-m-d H:i:s')]
        );
    }

    /** Ou grava tudo, ou não grava nada: não pode haver mudança de status sem histórico. */
    private function emTransacao(callable $operacao): mixed
    {
        $this->banco->beginTransaction();
        try {
            $resultado = $operacao();
            $this->banco->commit();

            return $resultado;
        } catch (Throwable $erro) {
            $this->banco->rollBack();
            throw $erro;
        }
    }

    private function consultar(string $sql, array $valores): array
    {
        $consulta = $this->banco->prepare($sql);
        $consulta->execute($valores);

        return $consulta->fetchAll();
    }
}
