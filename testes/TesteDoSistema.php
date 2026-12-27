<?php

namespace Testes;

use PHPUnit\Framework\TestCase;

abstract class TesteDoSistema extends TestCase
{
    protected Navegador $navegador;
    protected string $senha;

    /** Cada teste começa com os mesmos dados, para um não depender do outro. */
    protected function setUp(): void
    {
        exec('php /projeto/banco/antes/criar-dados.php --recriar 2>&1', $saida, $codigo);
        $saida = implode("\n", $saida);
        self::assertSame(0, $codigo, "Não consegui recriar os dados: $saida");
        self::assertSame(1, preg_match('/^Senha:\s*(\S+)$/m', $saida, $senha));

        $this->senha = $senha[1];
        $this->navegador = new Navegador(getenv('SISTEMA'));
    }

    protected function entrar(): void
    {
        $this->navegador->abrir('login.php');
        $this->navegador->enviarFormulario(['usuario' => 'marina', 'senha' => $this->senha]);
        self::assertSame('index.php', $this->navegador->endereco());
    }
}
