<?php

namespace Testes\comuns;

use PHPUnit\Framework\Attributes\TestWith;
use Testes\TesteDoSistema;

class LoginTest extends TesteDoSistema
{
    public function testEntraComASenhaCerta(): void
    {
        $this->entrar();

        self::assertStringContainsString('Marina Lopes', $this->navegador->texto());
    }

    public function testRecusaSenhaErrada(): void
    {
        $this->navegador->abrir('login.php');
        $this->navegador->enviarFormulario(['usuario' => 'marina', 'senha' => 'errada']);

        self::assertStringContainsString('Usuário ou senha inválidos', $this->navegador->texto());
        $this->navegador->abrir('index.php');
        self::assertSame('login.php', $this->navegador->endereco());
    }

    #[TestWith(['index.php'])]
    #[TestWith(['clientes.php'])]
    #[TestWith(['cliente_form.php'])]
    #[TestWith(['cliente_ver.php?id=1'])]
    #[TestWith(['ordens.php'])]
    #[TestWith(['ordem_form.php'])]
    #[TestWith(['ordem_ver.php?id=1'])]
    public function testExigeLoginParaAbrir(string $pagina): void
    {
        $this->navegador->abrir($pagina);

        self::assertSame('login.php', $this->navegador->endereco());
    }

    public function testSairEncerraASessao(): void
    {
        $this->entrar();
        $this->navegador->clicar('Sair');
        $this->navegador->abrir('index.php');

        self::assertSame('login.php', $this->navegador->endereco());
    }
}
