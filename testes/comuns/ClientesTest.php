<?php

namespace Testes\comuns;

use PHPUnit\Framework\Attributes\TestWith;
use Testes\TesteDoSistema;

class ClientesTest extends TesteDoSistema
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->entrar();
    }

    public function testListaTodosOsClientes(): void
    {
        $this->navegador->abrir('clientes.php');

        self::assertCount(6, $this->navegador->linhas());
    }

    #[TestWith(['Ana', 'Ana Paula Ferreira'])]
    #[TestWith(['0005', 'Mercado Dois Irmãos'])]
    public function testBuscaPorNomeOuTelefone(string $busca, string $esperado): void
    {
        $this->buscar($busca);

        self::assertCount(1, $this->navegador->linhas());
        self::assertSame($esperado, $this->navegador->linhas()[0][0]);
    }

    public function testAvisaQuandoNaoEncontra(): void
    {
        $this->buscar('zzz');

        self::assertStringContainsString('Nenhum cliente encontrado', $this->navegador->texto());
    }

    public function testCadastra(): void
    {
        $this->navegador->abrir('cliente_form.php');
        $this->navegador->enviarFormulario([
            'nome' => 'Pedro Teste',
            'telefone' => '(00) 90000-0099',
            'email' => 'pedro@example.com',
            'endereco' => 'Rua Inventada, 99',
        ]);

        $this->buscar('Pedro Teste');
        $this->navegador->clicar('Ver');
        foreach (['Pedro Teste', '(00) 90000-0099', 'pedro@example.com', 'Rua Inventada, 99'] as $dado) {
            self::assertStringContainsString($dado, $this->navegador->texto());
        }
    }

    public function testEditaSemPerderOsOutrosDados(): void
    {
        $this->buscar('Ana Paula');
        $this->navegador->clicar('Editar');
        $this->navegador->enviarFormulario(['telefone' => '(00) 90000-0077']);

        $this->buscar('Ana Paula');
        self::assertCount(1, $this->navegador->linhas());
        $this->navegador->clicar('Ver');
        self::assertStringContainsString('(00) 90000-0077', $this->navegador->texto());
        self::assertStringContainsString('ana@example.com', $this->navegador->texto());
    }

    public function testExigeNome(): void
    {
        $this->navegador->abrir('cliente_form.php');
        $this->navegador->enviarFormulario(['nome' => '', 'telefone' => '(00) 90000-0099']);

        self::assertStringContainsString('Preencha o nome', $this->navegador->texto());
        self::assertSame('(00) 90000-0099', $this->navegador->valorDoCampo('telefone'));
        $this->navegador->abrir('clientes.php');
        self::assertCount(6, $this->navegador->linhas());
    }

    public function testMostraAsOrdensDoCliente(): void
    {
        $this->navegador->abrir('cliente_ver.php?id=1');

        self::assertCount(2, $this->navegador->linhas());
        self::assertStringContainsString('Notebook 15 polegadas', $this->navegador->texto());
    }

    public function testAbreClienteSemOrdens(): void
    {
        $this->navegador->abrir('cliente_ver.php?id=6');

        self::assertStringContainsString('Sônia Regina Alves', $this->navegador->texto());
        self::assertCount(0, $this->navegador->linhas());
    }

    public function testAvisaQuandoOClienteNaoExiste(): void
    {
        $this->navegador->abrir('cliente_ver.php?id=9999');

        self::assertStringContainsString('Cliente não encontrado', $this->navegador->texto());
    }

    private function buscar(string $texto): void
    {
        $this->navegador->abrir('clientes.php');
        $this->navegador->enviarFormulario(['busca' => $texto]);
    }
}
