<?php
// Usado só pelas telas que ainda não passaram para o PDO.
$conexao = mysqli_connect(getenv('BANCO_SERVIDOR'), getenv('BANCO_USUARIO'), getenv('BANCO_SENHA'), getenv('BANCO_NOME'));
mysqli_set_charset($conexao, 'utf8mb4');
