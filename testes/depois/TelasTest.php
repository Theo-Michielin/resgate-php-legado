<?php

namespace Testes\depois;

use Balcao\Conexao;
use PHPUnit\Framework\Attributes\TestWith;
use Testes\TesteDoSistema;

class TelasTest extends TesteDoSistema
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->entrar();
    }

    public function testClienteSalvoAbreAPaginaDeleEAvisaUmaVez(): void
    {
        $this->navegador->abrir('cliente_form.php');
        $this->navegador->enviarFormulario(['nome' => 'Pedro Teste']);

        self::assertSame('cliente_ver.php?id=7', $this->navegador->endereco());
        self::assertStringContainsString('Cliente salvo.', $this->navegador->texto());

        $this->navegador->abrir('cliente_ver.php?id=7');
        self::assertStringNotContainsString('Cliente salvo.', $this->navegador->texto());
    }

    public function testOrdemAvisaOQueFoiFeito(): void
    {
        $this->navegador->abrir('ordem_form.php?cliente_id=2');
        $this->navegador->enviarFormulario(['aparelho' => 'Rádio', 'defeito' => 'Não liga']);
        self::assertStringContainsString('Ordem aberta. O número dela é 9.', $this->navegador->texto());

        $this->navegador->clicar('Mudar para "em conserto"');
        self::assertStringContainsString('O status agora é "em conserto".', $this->navegador->texto());

        $this->navegador->clicar('Editar ordem');
        $this->navegador->enviarFormulario(['observacoes' => 'Sem pilhas']);
        self::assertStringContainsString('Ordem salva.', $this->navegador->texto());
    }

    public function testDadosQueFaltamAparecemComoNaoInformados(): void
    {
        $this->navegador->abrir('cliente_ver.php?id=6');

        self::assertStringContainsString('E-mail: não informado', $this->navegador->texto());
    }

    #[TestWith(['index.php', 'Nenhuma ordem em aberto'])]
    #[TestWith(['ordens.php', 'Ainda não há ordens'])]
    #[TestWith(['clientes.php', 'Ainda não há clientes'])]
    public function testListaVaziaDizOQueFazer(string $pagina, string $mensagem): void
    {
        Conexao::abrir()->exec('DELETE FROM ordens');
        Conexao::abrir()->exec('DELETE FROM clientes');

        $this->navegador->abrir($pagina);
        self::assertStringContainsString($mensagem, $this->navegador->texto());
    }

    public function testErroInesperadoNaoMostraDetalhes(): void
    {
        Conexao::abrir()->exec('DROP TABLE historico_status');

        $this->navegador->abrir('ordem_ver.php?id=7');
        self::assertStringContainsString('Algo deu errado', $this->navegador->texto());
        self::assertStringNotContainsString('historico_status', $this->navegador->texto());
    }

    /** Sem isto, o celular mostra a página inteira encolhida e o leitor de tela não diz o que é cada campo. */
    #[TestWith(['index.php'])]
    #[TestWith(['clientes.php'])]
    #[TestWith(['cliente_form.php'])]
    #[TestWith(['ordens.php'])]
    #[TestWith(['ordem_form.php'])]
    #[TestWith(['ordem_ver.php?id=5'])]
    #[TestWith(['login.php'])]
    #[TestWith(['primeiro_acesso.php'])]
    public function testPaginaServeParaCelularELeitorDeTela(string $pagina): void
    {
        $this->navegador->abrir($pagina);

        self::assertSame(1, $this->navegador->contar('meta[name="viewport"]'));
        self::assertSame(1, $this->navegador->contar('h1'));
        self::assertSame(
            $this->navegador->contar('input:not([type="hidden"]), select, textarea'),
            $this->navegador->contar('label[for]')
        );
    }
}
