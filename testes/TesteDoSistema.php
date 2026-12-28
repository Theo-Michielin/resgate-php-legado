<?php

namespace Testes;

use Balcao\Conexao;
use PHPUnit\Framework\TestCase;

abstract class TesteDoSistema extends TestCase
{
    protected Navegador $navegador;
    protected string $senha;

    private static ?array $marina = null;

    /** Cada teste começa com os mesmos dados, para um não depender do outro. */
    protected function setUp(): void
    {
        [$codigo, $saida] = $this->executar('/banco/criar-dados.php --recriar');
        self::assertSame(0, $codigo, "Não consegui recriar os dados: $saida");

        // O antes/ sorteia a senha junto com os dados; o depois/ tem um comando próprio.
        if (preg_match('/^Senha:\s*(\S+)$/m', $saida, $senha)) {
            $this->senha = $senha[1];
        } else {
            $this->prepararMarina();
        }

        $this->navegador = new Navegador(getenv('SISTEMA'));
    }

    /** O cálculo da senha é lento de propósito. Feito uma vez, serve para todos os testes. */
    private function prepararMarina(): void
    {
        $banco = Conexao::abrir();

        if (self::$marina === null) {
            $senha = bin2hex(random_bytes(8));
            [$codigo, $saida] = $this->criarFuncionario('Marina Lopes', 'marina', $senha);
            self::assertSame(0, $codigo, "Não consegui criar a funcionária: $saida");
            $hash = $banco->query("SELECT senha FROM funcionarios WHERE usuario = 'marina'")->fetchColumn();
            self::$marina = ['senha' => $senha, 'hash' => $hash];
        } else {
            $banco->prepare("INSERT INTO funcionarios (nome, usuario, senha) VALUES ('Marina Lopes', 'marina', ?)")
                ->execute([self::$marina['hash']]);
        }

        $this->senha = self::$marina['senha'];
    }

    protected function entrar(): void
    {
        $this->navegador->abrir('login.php');
        $this->navegador->enviarFormulario(['usuario' => 'marina', 'senha' => $this->senha]);
        self::assertSame('index.php', $this->navegador->endereco());
    }

    protected function criarFuncionario(string $nome, string $usuario, string $senha, ?string $repetida = null): array
    {
        return $this->executar(
            '/projeto/depois/comandos/criar-funcionario.php',
            implode("\n", [$nome, $usuario, $senha, $repetida ?? $senha]) . "\n"
        );
    }

    /** Devolve o código de saída e tudo o que o comando mostrou. */
    protected function executar(string $comando, string $entrada = '', array $ambiente = []): array
    {
        $processo = proc_open("php $comando 2>&1", [['pipe', 'r'], ['pipe', 'w']], $canais, null, $ambiente + getenv());
        fwrite($canais[0], $entrada);
        fclose($canais[0]);
        $saida = stream_get_contents($canais[1]);

        return [proc_close($processo), $saida];
    }
}
