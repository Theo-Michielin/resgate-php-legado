<?php

namespace Balcao;

use InvalidArgumentException;
use PDO;

class Funcionarios
{
    private const TAMANHO_MINIMO_DA_SENHA = 8;

    // Hash de uma senha descartada, usado quando o usuário não existe.
    private const HASH_SEM_DONO = '$2y$12$2xq3kAh2vX/R0jKNRBp9CeJvtpmdwvyEKmgc7cCDupqUg/o1FO9mW';

    public function __construct(private PDO $banco)
    {
    }

    /** Devolve o funcionário se a senha estiver certa. */
    public function autenticar(string $usuario, string $senha): ?array
    {
        $funcionario = $this->buscar($usuario);

        // Confere uma senha mesmo sem funcionário: se a resposta fosse mais rápida,
        // daria para descobrir quais usuários existem.
        $senhaCerta = password_verify($senha, $funcionario['senha'] ?? self::HASH_SEM_DONO);

        return $funcionario && $senhaCerta ? $funcionario : null;
    }

    public function criar(string $nome, string $usuario, string $senha): void
    {
        if ($nome === '' || $usuario === '') {
            throw new InvalidArgumentException('Preencha o nome e o usuário.');
        }
        if (mb_strlen($senha) < self::TAMANHO_MINIMO_DA_SENHA) {
            throw new InvalidArgumentException('A senha precisa ter pelo menos ' . self::TAMANHO_MINIMO_DA_SENHA . ' caracteres.');
        }
        if ($this->buscar($usuario)) {
            throw new InvalidArgumentException("Já existe um funcionário com o usuário \"$usuario\".");
        }

        $this->banco
            ->prepare('INSERT INTO funcionarios (nome, usuario, senha) VALUES (?, ?, ?)')
            ->execute([$nome, $usuario, password_hash($senha, PASSWORD_DEFAULT)]);
    }

    private function buscar(string $usuario): ?array
    {
        $consulta = $this->banco->prepare('SELECT id, nome, senha FROM funcionarios WHERE usuario = ?');
        $consulta->execute([$usuario]);

        return $consulta->fetch() ?: null;
    }
}
