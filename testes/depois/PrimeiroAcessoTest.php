<?php

namespace Testes\depois;

use Balcao\Conexao;
use PHPUnit\Framework\Attributes\TestWith;
use Testes\TesteDoSistema;

class PrimeiroAcessoTest extends TesteDoSistema
{
    private const NOVA_SENHA = 'senha-nova-da-marina';

    public function testCodigoCriaASenhaEEntra(): void
    {
        $this->criarSenha($this->gerarCodigo());
        self::assertSame('index.php', $this->navegador->endereco());
        self::assertStringContainsString('Funcionário: Marina Lopes', $this->navegador->texto());

        $this->navegador->clicar('Sair');
        $this->senha = self::NOVA_SENHA;
        $this->entrar();
    }

    public function testAceitaCodigoDigitadoSemTracosEEmMinusculas(): void
    {
        $this->criarSenha(strtolower(str_replace('-', ' ', $this->gerarCodigo())));

        self::assertSame('index.php', $this->navegador->endereco());
    }

    public function testCodigoSoServeUmaVez(): void
    {
        $codigo = $this->gerarCodigo();
        $this->criarSenha($codigo);
        $this->navegador->clicar('Sair');

        $this->criarSenha($codigo, 'outra-senha-qualquer');
        $this->conferirRecusa('código inválido');
        self::assertTrue(password_verify(self::NOVA_SENHA, $this->ler('senha')));
    }

    public function testCodigoValePor24Horas(): void
    {
        $codigo = $this->gerarCodigo();
        self::assertSame(24, (int) Conexao::abrir()
            ->query("SELECT ROUND(TIMESTAMPDIFF(SECOND, NOW(), codigo_vence_em) / 3600) FROM funcionarios WHERE usuario = 'marina'")
            ->fetchColumn());

        Conexao::abrir()->exec('UPDATE funcionarios SET codigo_vence_em = NOW() - INTERVAL 1 SECOND');
        $this->criarSenha($codigo);
        $this->conferirRecusa('código vencido');
    }

    public function testCodigoNovoAnulaOAnterior(): void
    {
        $antigo = $this->gerarCodigo();
        $this->gerarCodigo();

        $this->criarSenha($antigo);
        $this->conferirRecusa('código inválido');
    }

    public function testCodigoDeUmFuncionarioNaoServeParaOutro(): void
    {
        $this->criarFuncionario('Rui Teste', 'rui', 'senha-do-rui');

        $this->criarSenha($this->gerarCodigo(), usuario: 'rui');
        $this->conferirRecusa('código inválido');
    }

    #[TestWith(['', self::NOVA_SENHA, self::NOVA_SENHA, 'código inválido'])]
    #[TestWith(['0000-0000-0000-0000', self::NOVA_SENHA, self::NOVA_SENHA, 'código inválido'])]
    #[TestWith([null, 'curta', 'curta', 'pelo menos 8 caracteres'])]
    #[TestWith([null, self::NOVA_SENHA, 'diferente', 'As senhas não são iguais'])]
    public function testRecusaDadosInvalidos(?string $codigo, string $senha, string $repetida, string $mensagem): void
    {
        $verdadeiro = $this->gerarCodigo();
        $this->criarSenha($codigo ?? $verdadeiro, $senha, $repetida);

        $this->conferirRecusa($mensagem);
        self::assertTrue(password_verify($this->senha, $this->ler('senha')), 'A senha não podia mudar');
    }

    public function testSemCodigoGeradoNinguemCriaSenha(): void
    {
        $this->criarSenha('');

        $this->conferirRecusa('código inválido');
    }

    public function testRecusaEnvioDeOutroSite(): void
    {
        $codigo = $this->gerarCodigo();
        $this->navegador->enviarDireto('primeiro_acesso.php', [
            'usuario' => 'marina', 'codigo' => $codigo, 'senha' => self::NOVA_SENHA, 'repetida' => self::NOVA_SENHA,
        ]);

        $this->conferirRecusa('Este formulário expirou');
    }

    public function testBancoNaoGuardaOCodigoLegivel(): void
    {
        $codigo = $this->gerarCodigo();

        self::assertSame(hash('sha256', str_replace('-', '', $codigo)), $this->ler('codigo_acesso'));
    }

    public function testComandoRecusaUsuarioQueNaoExiste(): void
    {
        [$codigo, $saida] = $this->executar('/projeto/depois/comandos/gerar-codigo.php ninguem');

        self::assertSame(1, $codigo);
        self::assertStringContainsString('Não existe um funcionário', $saida);
    }

    #[TestWith(['gerar-codigo.php marina'])]
    #[TestWith(['criar-funcionario.php'])]
    public function testComandoAvisaQueFaltaAMigracao(string $comando): void
    {
        Conexao::abrir()->exec('SET FOREIGN_KEY_CHECKS = 0; DROP TABLE funcionarios');

        [$codigo, $saida] = $this->executar("/projeto/depois/comandos/$comando", "Rui Teste\nrui\nsenha-do-rui\nsenha-do-rui\n");

        self::assertSame(1, $codigo);
        self::assertStringContainsString('Rode antes: docker compose run --rm migracao', $saida);
        self::assertStringNotContainsString('PDOException', $saida);
    }

    private function gerarCodigo(): string
    {
        [$codigo, $saida] = $this->executar('/projeto/depois/comandos/gerar-codigo.php marina');
        self::assertSame(0, $codigo, $saida);
        self::assertSame(1, preg_match('/: ([0-9A-F]{4}(-[0-9A-F]{4}){3})$/m', $saida, $partes), $saida);

        return $partes[1];
    }

    private function criarSenha(string $codigo, string $senha = self::NOVA_SENHA, ?string $repetida = null, string $usuario = 'marina'): void
    {
        $this->navegador->abrir('login.php');
        $this->navegador->clicar('Tenho um código para criar minha senha');
        $this->navegador->enviarFormulario([
            'usuario' => $usuario, 'codigo' => $codigo, 'senha' => $senha, 'repetida' => $repetida ?? $senha,
        ]);
    }

    private function conferirRecusa(string $mensagem): void
    {
        self::assertStringContainsString($mensagem, $this->navegador->texto());
        $this->navegador->abrir('index.php');
        self::assertSame('login.php', $this->navegador->endereco());
    }

    private function ler(string $coluna): ?string
    {
        return Conexao::abrir()->query("SELECT $coluna FROM funcionarios WHERE usuario = 'marina'")->fetchColumn();
    }
}
