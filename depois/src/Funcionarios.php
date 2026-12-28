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

        return $senhaCerta && isset($funcionario['senha']) ? $funcionario : null;
    }

    public function criar(string $nome, string $usuario, string $senha): void
    {
        if ($nome === '' || $usuario === '') {
            throw new InvalidArgumentException('Preencha o nome e o usuário.');
        }
        $this->conferirTamanho($senha);
        if ($this->buscar($usuario)) {
            throw new InvalidArgumentException("Já existe um funcionário com o usuário \"$usuario\".");
        }

        $this->banco
            ->prepare('INSERT INTO funcionarios (nome, usuario, senha) VALUES (?, ?, ?)')
            ->execute([$nome, $usuario, password_hash($senha, PASSWORD_DEFAULT)]);
    }

    /** Gera um código que serve uma vez, por 24 horas, para o funcionário criar a própria senha. */
    public function gerarCodigo(string $usuario): string
    {
        if (!$this->buscar($usuario)) {
            throw new InvalidArgumentException("Não existe um funcionário com o usuário \"$usuario\".");
        }

        $codigo = strtoupper(bin2hex(random_bytes(8)));
        // O banco guarda só o hash: quem ler a tabela não consegue usar o código.
        $this->banco
            ->prepare('UPDATE funcionarios SET codigo_acesso = ?, codigo_vence_em = NOW() + INTERVAL 24 HOUR WHERE usuario = ?')
            ->execute([hash('sha256', $codigo), $usuario]);

        return implode('-', str_split($codigo, 4));
    }

    /** Troca o código por uma senha e devolve o funcionário. */
    public function criarSenha(string $usuario, string $codigo, string $senha): array
    {
        $this->conferirTamanho($senha);
        $codigo = strtoupper(str_replace(['-', ' '], '', $codigo));

        // Conferir e apagar o código no mesmo comando impede que ele seja usado duas vezes.
        $mudanca = $this->banco->prepare(
            'UPDATE funcionarios SET senha = ?, codigo_acesso = NULL, codigo_vence_em = NULL
             WHERE usuario = ? AND codigo_acesso = ? AND codigo_vence_em > NOW()'
        );
        $mudanca->execute([password_hash($senha, PASSWORD_DEFAULT), $usuario, hash('sha256', $codigo)]);

        if ($mudanca->rowCount() !== 1) {
            throw new InvalidArgumentException('Usuário ou código inválido, ou código vencido. Confira ou peça um código novo.');
        }

        return $this->buscar($usuario);
    }

    private function conferirTamanho(string $senha): void
    {
        if (mb_strlen($senha) < self::TAMANHO_MINIMO_DA_SENHA) {
            throw new InvalidArgumentException('A senha precisa ter pelo menos ' . self::TAMANHO_MINIMO_DA_SENHA . ' caracteres.');
        }
    }

    private function buscar(string $usuario): ?array
    {
        $consulta = $this->banco->prepare('SELECT id, nome, senha FROM funcionarios WHERE usuario = ?');
        $consulta->execute([$usuario]);

        return $consulta->fetch() ?: null;
    }
}
