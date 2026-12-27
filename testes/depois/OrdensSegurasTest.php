<?php

namespace Testes\depois;

use Balcao\Conexao;
use PHPUnit\Framework\Attributes\TestWith;
use Testes\TesteDoSistema;

class OrdensSegurasTest extends TesteDoSistema
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->entrar();
    }

    /** O campo oculto é trocado, como alguém faria pelas ferramentas do navegador. */
    #[TestWith([7, 'recebido', 'pronto'])]
    #[TestWith([7, 'recebido', 'entregue'])]
    #[TestWith([7, 'recebido', 'recebido'])]
    #[TestWith([7, 'recebido', 'cancelado'])]
    #[TestWith([5, 'em conserto', 'entregue'])]
    #[TestWith([1, 'entregue', 'recebido'])]
    public function testNaoPulaEtapas(int $ordem, string $atual, string $novo): void
    {
        $this->navegador->abrir("ordem_ver.php?id=$ordem");
        $this->navegador->enviarFormulario(['status' => $novo]);

        self::assertStringContainsString('Nada foi alterado', $this->navegador->texto());
        self::assertSame($atual, $this->navegador->valorDe('Status'));
        self::assertSame(0, $this->contarHistorico());
    }

    public function testHistoricoMostraDeParaEQuem(): void
    {
        $this->navegador->abrir('ordem_ver.php?id=7');
        self::assertStringContainsString('Nenhuma mudança registrada', $this->navegador->texto());

        $this->navegador->clicar('Mudar para "em conserto"');
        $this->navegador->clicar('Mudar para "pronto"');

        $historico = array_slice($this->navegador->linhas(), -2);
        self::assertSame(['em conserto', 'pronto', 'Marina Lopes'], array_slice($historico[0], 1));
        self::assertSame(['recebido', 'em conserto', 'Marina Lopes'], array_slice($historico[1], 1));
        self::assertMatchesRegularExpression('~^\d{2}/\d{2}/\d{4} \d{2}:\d{2}$~', $historico[0][0]);
    }

    public function testVoltarUmaEtapaCorrigeEnganoEFicaRegistrado(): void
    {
        $this->navegador->abrir('ordem_ver.php?id=3');
        $this->navegador->clicar('Mudar para "entregue"');
        self::assertNotNull($this->navegador->valorDe('Entrega'));
        $this->navegador->clicar('Voltar para "pronto"');

        self::assertSame('pronto', $this->navegador->valorDe('Status'));
        self::assertNull($this->navegador->valorDe('Entrega'));
        self::assertSame(2, $this->contarHistorico());
    }

    public function testOrdemNovaComecaOHistorico(): void
    {
        $this->abrirOrdem([]);

        self::assertSame('recebido', $this->navegador->valorDe('Status'));
        self::assertSame(['ordem aberta', 'recebido', 'Marina Lopes'], array_slice($this->navegador->linhas()[7], 1));
    }

    #[TestWith(['ordem_form.php'])]
    #[TestWith(['ordem_form.php?id=7'])]
    #[TestWith(['ordem_ver.php?id=7'])]
    public function testRecusaFormularioDeOutroSite(string $destino): void
    {
        $this->navegador->enviarDireto($destino, [
            'cliente_id' => '1', 'aparelho' => 'Intruso', 'defeito' => 'x', 'observacoes' => '',
            'data_entrada' => '2026-12-01', 'status' => 'em conserto',
        ]);

        self::assertStringContainsString('Este formulário expirou', $this->navegador->texto());
        $this->buscar('Intruso');
        self::assertStringContainsString('Nenhuma ordem encontrada', $this->navegador->texto());
        $this->navegador->abrir('ordem_ver.php?id=7');
        self::assertSame('recebido', $this->navegador->valorDe('Status'));
    }

    public function testCodigoCadastradoApareceComoTexto(): void
    {
        $codigo = '<script>alert(1)</script>';
        $this->abrirOrdem(['aparelho' => "Rádio $codigo", 'defeito' => $codigo, 'observacoes' => $codigo]);
        self::assertSame($codigo, $this->navegador->valorDe('Defeito relatado'));
        self::assertSame($codigo, $this->navegador->valorDe('Observações'));
        self::assertSame(0, $this->navegador->contar('script'));

        $this->navegador->clicar('Editar ordem');
        self::assertSame($codigo, $this->navegador->valorDoCampo('defeito'));
        self::assertSame(0, $this->navegador->contar('script'));

        foreach (['index.php', 'ordens.php', 'cliente_ver.php?id=6'] as $pagina) {
            $this->navegador->abrir($pagina);
            self::assertStringContainsString("Rádio $codigo", $this->navegador->texto());
            self::assertSame(0, $this->navegador->contar('script'));
        }
    }

    #[TestWith(["D'Ávila", ['4']])]
    #[TestWith(['15 polegadas', ['1']])]
    #[TestWith(["' OR 1 = 1 -- ", []])]
    #[TestWith(['%', []])]
    #[TestWith(['99999999999999999999', []])]
    #[TestWith(['"><script>alert(1)</script>', []])]
    public function testBuscaTrataSimbolosComoTexto(string $busca, array $numeros): void
    {
        $this->buscar($busca);

        self::assertSame($numeros, array_column($this->navegador->linhas(), 0));
        self::assertSame(trim($busca), $this->navegador->valorDoCampo('busca'));
        self::assertSame(0, $this->navegador->contar('script'));
    }

    #[TestWith(['aparelho', '', 'Preencha o aparelho'])]
    #[TestWith(['defeito', '   ', 'Preencha o defeito'])]
    #[TestWith(['data_entrada', '2026-02-31', 'data válida'])]
    #[TestWith(['data_entrada', '2999-01-01', 'depois de hoje'])]
    public function testExplicaOProblemaENaoSalva(string $campo, string $valor, string $mensagem): void
    {
        $this->abrirOrdem([$campo => $valor]);

        self::assertStringContainsString($mensagem, $this->navegador->texto());
        $this->navegador->abrir('ordens.php');
        self::assertCount(8, $this->navegador->linhas());
    }

    #[TestWith(['ordem_ver.php?id=1%20OR%201=1'])]
    #[TestWith(['ordem_form.php?id=9999'])]
    public function testAvisaQuandoAOrdemNaoExiste(string $endereco): void
    {
        $this->navegador->abrir($endereco);

        self::assertStringContainsString('Ordem não encontrada', $this->navegador->texto());
    }

    private function abrirOrdem(array $dados): void
    {
        $this->navegador->abrir('ordem_form.php');
        $this->navegador->enviarFormulario($dados + ['cliente_id' => '6', 'aparelho' => 'Rádio', 'defeito' => 'Não liga']);
    }

    private function buscar(string $texto): void
    {
        $this->navegador->abrir('ordens.php');
        $this->navegador->enviarFormulario(['busca' => $texto]);
    }

    private function contarHistorico(): int
    {
        return (int) Conexao::abrir()->query('SELECT COUNT(*) FROM historico_status')->fetchColumn();
    }
}
