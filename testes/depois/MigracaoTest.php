<?php

namespace Testes\depois;

use Balcao\Conexao;
use Balcao\Migracao;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\TestWith;
use Testes\TesteDoSistema;

class MigracaoTest extends TesteDoSistema
{
    private const TABELAS = [
        'funcionarios' => 'id, nome, usuario',
        'clientes' => 'id, nome, telefone, email, endereco',
        'ordens' => 'id, cliente_id, aparelho, defeito, observacoes, status, data_entrada, data_entrega',
    ];

    private PDO $antigo;
    private string $senhaAntiga;

    protected function setUp(): void
    {
        parent::setUp();

        [$codigo, $saida] = $this->executar('/banco-antigo/criar-dados.php --recriar', '', [
            'BANCO_NOME' => getenv('ANTIGO_NOME'),
            'BANCO_USUARIO' => getenv('ANTIGO_USUARIO'),
            'BANCO_SENHA' => getenv('ANTIGO_SENHA'),
        ]);
        self::assertSame(0, $codigo, $saida);
        preg_match('/^Senha:\s*(\S+)$/m', $saida, $senha);
        $this->senhaAntiga = $senha[1];
        $this->antigo = Conexao::abrir('ANTIGO');
    }

    public function testCopiaTudoSemMudarOsDados(): void
    {
        // Um número pulado mostra que as ordens mantêm o número antigo.
        $this->antigo->exec('DELETE FROM ordens WHERE id = 4');
        $this->antigo->exec("INSERT INTO clientes (id, nome) VALUES (50, '<b>Cliente</b> só com nome')");
        $this->antigo->exec("INSERT INTO ordens (id, cliente_id, aparelho, defeito, observacoes, status, data_entrada)
                             VALUES (90, 50, 'Câmera', 'Lente \"presa\"\nDesde ontem', NULL, 'pronto', '2026-12-20')");
        $antes = $this->ler($this->antigo);

        [$codigo, $saida] = $this->migrar('--recriar');

        self::assertSame(0, $codigo, $saida);
        self::assertSame($antes, $this->ler(Conexao::abrir()));
        self::assertSame($antes, $this->ler($this->antigo), 'O sistema antigo não podia mudar');
        self::assertMatchesRegularExpression('/funcionarios +1 +1\n.*clientes +7 +7\n.*ordens +8 +8\n/', $saida);
    }

    public function testSenhaAntigaDeixaDeValer(): void
    {
        $this->migrar('--recriar');
        self::assertNull(Conexao::abrir()->query('SELECT senha FROM funcionarios')->fetchColumn());

        foreach ([$this->senhaAntiga, md5($this->senhaAntiga), ''] as $senha) {
            $this->navegador->abrir('login.php');
            $this->navegador->enviarFormulario(['usuario' => 'marina', 'senha' => $senha]);
            self::assertStringContainsString('Usuário ou senha inválidos', $this->navegador->texto());
        }
    }

    public function testFuncionarioMigradoUsaOCodigoEContinuaOTrabalho(): void
    {
        $this->migrar('--recriar');
        [, $saida] = $this->executar('/projeto/depois/comandos/gerar-codigo.php marina');
        preg_match('/: ([0-9A-F-]{19})$/m', $saida, $codigo);

        $this->navegador->abrir('primeiro_acesso.php');
        $this->navegador->enviarFormulario([
            'usuario' => 'marina', 'codigo' => $codigo[1], 'senha' => 'senha-nova', 'repetida' => 'senha-nova',
        ]);
        $this->navegador->abrir('ordem_ver.php?id=5');
        $this->navegador->clicar('Mudar para "pronto"');

        self::assertSame('pronto', $this->navegador->valorDe('Status'));
    }

    public function testNaoApagaOSistemaNovoSemAutorizacao(): void
    {
        $antes = $this->ler(Conexao::abrir());
        [$codigo, $saida] = $this->migrar();

        self::assertSame(1, $codigo);
        self::assertStringContainsString('já tem dados', $saida);
        self::assertSame($antes, $this->ler(Conexao::abrir()));
    }

    #[TestWith(["INSERT INTO funcionarios (nome, usuario) VALUES ('Outra', 'MARINA')", 'Funcionário 2 tem o mesmo usuário de outro'])]
    #[TestWith(["INSERT INTO funcionarios (nome, usuario) VALUES ('Sem usuário', ' ')", 'Funcionário 2 está sem nome ou usuário'])]
    #[TestWith(['UPDATE clientes SET nome = NULL WHERE id = 3', 'Cliente 3 está sem nome'])]
    #[TestWith(['UPDATE ordens SET cliente_id = 99 WHERE id = 2', 'Ordem 2 é de um cliente que não existe'])]
    #[TestWith(['UPDATE ordens SET cliente_id = NULL WHERE id = 2', 'Ordem 2 é de um cliente que não existe'])]
    #[TestWith(['UPDATE ordens SET data_entrada = NULL WHERE id = 6', 'Ordem 6 está sem aparelho, defeito ou data de entrada'])]
    #[TestWith(["UPDATE ordens SET status = 'Pronto' WHERE id = 7", 'Ordem 7 tem um status desconhecido: "Pronto"'])]
    public function testProblemaNoSistemaAntigoImpedeACopia(string $estrago, string $mensagem): void
    {
        $this->antigo->exec($estrago);
        $antes = $this->ler(Conexao::abrir());

        [$codigo, $saida] = $this->migrar('--recriar');

        self::assertSame(1, $codigo);
        self::assertStringContainsString("- $mensagem", $saida);
        self::assertSame($antes, $this->ler(Conexao::abrir()), 'O sistema novo não podia mudar');
    }

    public function testBancoAntigoSoPodeSerLido(): void
    {
        new Migracao($this->antigo, Conexao::abrir());

        $this->expectException(PDOException::class);
        $this->expectExceptionMessage('READ ONLY');
        $this->antigo->exec('DELETE FROM ordens');
    }

    private function migrar(string $opcao = ''): array
    {
        return $this->executar("/projeto/depois/comandos/migrar.php $opcao");
    }

    private function ler(PDO $banco): array
    {
        $dados = [];
        foreach (self::TABELAS as $tabela => $colunas) {
            $dados[$tabela] = $banco->query("SELECT $colunas FROM $tabela ORDER BY id")->fetchAll();
        }

        return $dados;
    }
}
