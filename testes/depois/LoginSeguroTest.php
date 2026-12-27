<?php

namespace Testes\depois;

use Balcao\Conexao;
use PHPUnit\Framework\Attributes\TestWith;
use Testes\TesteDoSistema;

class LoginSeguroTest extends TesteDoSistema
{
    #[TestWith(["marina' -- "])]
    #[TestWith(["' OR 1 = 1 -- "])]
    #[TestWith(["d'avila"])]
    public function testTextoDigitadoNaoMudaAConsulta(string $usuario): void
    {
        $this->navegador->abrir('login.php');
        $this->navegador->enviarFormulario(['usuario' => $usuario, 'senha' => 'qualquer']);

        self::assertStringContainsString('Usuário ou senha inválidos', $this->navegador->texto());
        $this->conferirQueNaoEntrou();
    }

    public function testIdDaSessaoMudaAoEntrarEAoSair(): void
    {
        $this->navegador->abrir('login.php');
        $antes = $this->navegador->cookie('balcao');
        $this->navegador->enviarFormulario(['usuario' => 'marina', 'senha' => $this->senha]);
        $dentro = $this->navegador->cookie('balcao');
        $this->navegador->clicar('Sair');

        self::assertNotNull($antes);
        self::assertNotSame($antes, $dentro);
        self::assertNotSame($dentro, $this->navegador->cookie('balcao'));
    }

    public function testCookieDaSessaoEProtegido(): void
    {
        $this->navegador->abrir('login.php');

        self::assertStringContainsString('HttpOnly', $this->navegador->ultimoCookieRecebido());
        self::assertStringContainsString('SameSite=Lax', $this->navegador->ultimoCookieRecebido());
    }

    #[TestWith([[]], 'sem código')]
    #[TestWith([['codigo_csrf' => 'errado']], 'código errado')]
    #[TestWith([['codigo_csrf' => ['lista']]], 'lista no lugar do código')]
    public function testRecusaLoginEnviadoPorOutroSite(array $codigo): void
    {
        $this->navegador->abrir('login.php');
        $this->navegador->enviarDireto('login.php', ['usuario' => 'marina', 'senha' => $this->senha] + $codigo);

        self::assertStringContainsString('Este formulário expirou', $this->navegador->texto());
        $this->conferirQueNaoEntrou();
    }

    public function testOutroSiteNaoEncerraASessao(): void
    {
        $this->entrar();
        $this->navegador->abrir('sair.php');
        $this->navegador->enviarDireto('sair.php', []);
        $this->navegador->abrir('index.php');

        self::assertSame('index.php', $this->navegador->endereco());
    }

    public function testSenhaNaoFicaLegivelNoBanco(): void
    {
        $guardada = Conexao::abrir()->query("SELECT senha FROM funcionarios WHERE usuario = 'marina'")->fetchColumn();

        self::assertNotSame(md5($this->senha), $guardada);
        self::assertSame('bcrypt', password_get_info($guardada)['algoName']);
        self::assertTrue(password_verify($this->senha, $guardada));
    }

    private function conferirQueNaoEntrou(): void
    {
        $this->navegador->abrir('index.php');
        self::assertSame('login.php', $this->navegador->endereco());
    }
}
