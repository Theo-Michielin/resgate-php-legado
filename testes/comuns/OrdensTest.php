<?php

namespace Testes\comuns;

use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\Attributes\TestWith;
use Testes\TesteDoSistema;

class OrdensTest extends TesteDoSistema
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->entrar();
    }

    public function testInicioMostraSoAsOrdensEmAberto(): void
    {
        self::assertCount(6, $this->navegador->linhas());
        self::assertNotContains('entregue', array_merge(...$this->navegador->linhas()));
    }

    public function testListaTodasAsOrdens(): void
    {
        $this->navegador->abrir('ordens.php');

        self::assertCount(8, $this->navegador->linhas());
    }

    #[TestWith(['celular', ['5', '2']], 'aparelho')]
    #[TestWith(['Ana Paula', ['5', '1']], 'cliente')]
    #[TestWith(['3', ['3']], 'número')]
    public function testBuscaPor(string $busca, array $numeros): void
    {
        $this->buscar($busca);

        self::assertSame($numeros, array_column($this->navegador->linhas(), 0));
    }

    #[TestWith(['zzz'])]
    #[TestWith(['999'])]
    public function testAvisaQuandoNaoEncontra(string $busca): void
    {
        $this->buscar($busca);

        self::assertStringContainsString('Nenhuma ordem encontrada', $this->navegador->texto());
    }

    public function testAbreUmaOrdem(): void
    {
        $this->abrirOrdemNova();

        self::assertSame('Sônia Regina Alves', $this->navegador->valorDe('Cliente'));
        self::assertSame('Rádio de teste', $this->navegador->valorDe('Aparelho'));
        self::assertSame('Não sintoniza', $this->navegador->valorDe('Defeito relatado'));
        self::assertSame('27/12/2026', $this->navegador->valorDe('Entrada'));
        self::assertSame('recebido', $this->navegador->valorDe('Status'));
    }

    public function testExigeOsCamposPrincipais(): void
    {
        $this->navegador->abrir('ordem_form.php');
        $this->navegador->enviarFormulario(['cliente_id' => '', 'aparelho' => '', 'defeito' => 'Não liga']);

        self::assertStringContainsString('Preencha', $this->navegador->texto());
        self::assertSame('Não liga', $this->navegador->valorDoCampo('defeito'));
        $this->navegador->abrir('ordens.php');
        self::assertCount(8, $this->navegador->linhas());
    }

    public function testEditaSemPerderOsOutrosDados(): void
    {
        $this->navegador->abrir('ordem_ver.php?id=5');
        $this->navegador->clicar('Editar ordem');
        $this->navegador->enviarFormulario(['observacoes' => 'Conector trocado']);

        $this->navegador->abrir('ordem_ver.php?id=5');
        self::assertSame('Conector trocado', $this->navegador->valorDe('Observações'));
        self::assertSame('Ana Paula Ferreira', $this->navegador->valorDe('Cliente'));
        self::assertSame('Não carrega', $this->navegador->valorDe('Defeito relatado'));
        self::assertSame('em conserto', $this->navegador->valorDe('Status'));
    }

    public function testStatusVaiDeRecebidoAteEntregue(): void
    {
        $this->abrirOrdemNova();

        foreach (['em conserto', 'pronto', 'entregue'] as $status) {
            self::assertNull($this->navegador->valorDe('Entrega'));
            $this->navegador->enviarFormulario(['status' => $status]);
            self::assertSame($status, $this->navegador->valorDe('Status'));
        }

        $hoje = new DateTimeImmutable('now', new DateTimeZone('America/Sao_Paulo'));
        self::assertSame($hoje->format('d/m/Y'), $this->navegador->valorDe('Entrega'));
    }

    public function testAvisaQuandoAOrdemNaoExiste(): void
    {
        $this->navegador->abrir('ordem_ver.php?id=9999');

        self::assertStringContainsString('Ordem não encontrada', $this->navegador->texto());
    }

    private function buscar(string $texto): void
    {
        $this->navegador->abrir('ordens.php');
        $this->navegador->enviarFormulario(['busca' => $texto]);
    }

    private function abrirOrdemNova(): void
    {
        $this->navegador->abrir('ordem_form.php');
        $this->navegador->enviarFormulario([
            'cliente_id' => '6',
            'aparelho' => 'Rádio de teste',
            'defeito' => 'Não sintoniza',
            'data_entrada' => '2026-12-27',
        ]);
        $this->navegador->abrir('index.php');
        foreach ($this->navegador->linhas() as $linha) {
            if ($linha[2] === 'Rádio de teste') {
                $this->navegador->clicar($linha[0]);
                return;
            }
        }
        self::fail('A ordem nova não apareceu na tela inicial');
    }
}
