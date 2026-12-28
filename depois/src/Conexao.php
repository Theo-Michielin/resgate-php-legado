<?php

namespace Balcao;

use PDO;

class Conexao
{
    /** $banco é o começo do nome das variáveis de ambiente: BANCO ou, só na migração, ANTIGO. */
    public static function abrir(string $banco = 'BANCO'): PDO
    {
        $endereco = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            getenv("{$banco}_SERVIDOR"),
            getenv("{$banco}_NOME")
        );

        return new PDO($endereco, getenv("{$banco}_USUARIO"), getenv("{$banco}_SENHA"), [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Envia o comando e os dados separados até o MySQL.
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
