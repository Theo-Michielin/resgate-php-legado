<?php

namespace Balcao;

use PDO;

class Conexao
{
    public static function abrir(): PDO
    {
        $endereco = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            getenv('BANCO_SERVIDOR'),
            getenv('BANCO_NOME')
        );

        return new PDO($endereco, getenv('BANCO_USUARIO'), getenv('BANCO_SENHA'), [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Envia o comando e os dados separados até o MySQL.
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
