<?php

namespace Testes\depois;

use Balcao\Conexao;
use PHPUnit\Framework\Attributes\TestWith;
use Testes\TesteDoSistema;

class CriarFuncionarioTest extends TesteDoSistema
{
    #[TestWith(['Rui Teste', 'rui', 'curta', null, 'pelo menos 8 caracteres'])]
    #[TestWith(['Rui Teste', 'rui', 'senha-comprida', 'outra-senha', 'As senhas não são iguais'])]
    #[TestWith(['Outra Marina', 'marina', 'senha-comprida', null, 'Já existe um funcionário'])]
    #[TestWith(['', 'rui', 'senha-comprida', null, 'Preencha o nome'])]
    public function testRecusaDadosInvalidos(string $nome, string $usuario, string $senha, ?string $repetida, string $mensagem): void
    {
        [$codigo, $saida] = $this->criarFuncionario($nome, $usuario, $senha, $repetida);

        self::assertSame(1, $codigo);
        self::assertStringContainsString($mensagem, $saida);
        self::assertSame(1, (int) Conexao::abrir()->query('SELECT COUNT(*) FROM funcionarios')->fetchColumn());
    }
}
