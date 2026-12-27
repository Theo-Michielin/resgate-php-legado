<?php

namespace Testes\depois;

use PHPUnit\Framework\Attributes\TestWith;
use Testes\TesteDoSistema;

class ClientesSegurosTest extends TesteDoSistema
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->entrar();
    }

    public function testSalvaEEncontraNomeComApostrofo(): void
    {
        $this->cadastrar(['nome' => "Caio Sant'Anna"]);

        $this->buscar("Sant'Anna");
        self::assertSame("Caio Sant'Anna", $this->navegador->linhas()[0][0]);
    }

    #[TestWith(["' OR 1 = 1 -- "])]
    #[TestWith(['%'])]
    #[TestWith(['_'])]
    public function testBuscaTrataSimbolosComoTexto(string $busca): void
    {
        $this->buscar($busca);

        self::assertStringContainsString('Nenhum cliente encontrado', $this->navegador->texto());
    }

    public function testCodigoCadastradoApareceComoTexto(): void
    {
        $codigo = '<script>alert(1)</script>';
        $this->cadastrar(['nome' => "Rui $codigo", 'telefone' => '<b>9</b>', 'endereco' => $codigo]);
        $this->buscar('Rui');
        $this->conferirCodigoComoTexto($codigo);

        $this->navegador->clicar('Ver');
        $this->conferirCodigoComoTexto($codigo);

        $this->navegador->clicar('Editar cliente');
        self::assertSame("Rui $codigo", $this->navegador->valorDoCampo('nome'));
        self::assertSame(0, $this->navegador->contar('script'));
    }

    public function testCodigoNaBuscaApareceComoTexto(): void
    {
        $codigo = '"><script>alert(1)</script>';
        $this->buscar($codigo);

        self::assertSame($codigo, $this->navegador->valorDoCampo('busca'));
        $this->conferirCodigoComoTexto($codigo);
    }

    #[TestWith(['cliente_form.php'])]
    #[TestWith(['cliente_form.php?id=1'])]
    public function testRecusaFormularioDeOutroSite(string $destino): void
    {
        $this->navegador->enviarDireto($destino, ['nome' => 'Intruso', 'telefone' => '', 'email' => '', 'endereco' => '']);

        self::assertStringContainsString('Este formulário expirou', $this->navegador->texto());
        $this->buscar('Intruso');
        self::assertStringContainsString('Nenhum cliente encontrado', $this->navegador->texto());
    }

    #[TestWith(['email', 'isto-nao-e-email', 'Confira o e-mail'])]
    #[TestWith(['nome', '   ', 'Preencha o nome'])]
    #[TestWith(['telefone', '000000000000000000000', 'no máximo 20 caracteres'])]
    public function testExplicaOProblemaENaoSalva(string $campo, string $valor, string $mensagem): void
    {
        $this->cadastrar([$campo => $valor] + ['nome' => 'Cliente com problema']);

        self::assertStringContainsString($mensagem, $this->navegador->texto());
        $this->navegador->abrir('clientes.php');
        self::assertCount(6, $this->navegador->linhas());
    }

    #[TestWith(['cliente_ver.php?id=1%20OR%201=1'])]
    #[TestWith(['cliente_ver.php'])]
    #[TestWith(['cliente_form.php?id=9999'])]
    #[TestWith(['cliente_form.php?id=abc'])]
    public function testAvisaQuandoOClienteNaoExiste(string $endereco): void
    {
        $this->navegador->abrir($endereco);

        self::assertStringContainsString('Cliente não encontrado', $this->navegador->texto());
    }

    private function cadastrar(array $dados): void
    {
        $this->navegador->abrir('cliente_form.php');
        $this->navegador->enviarFormulario($dados);
    }

    private function buscar(string $texto): void
    {
        $this->navegador->abrir('clientes.php');
        $this->navegador->enviarFormulario(['busca' => $texto]);
    }

    private function conferirCodigoComoTexto(string $codigo): void
    {
        self::assertStringContainsString($codigo, $this->navegador->texto());
        self::assertSame(0, $this->navegador->contar('script, b'));
    }
}
