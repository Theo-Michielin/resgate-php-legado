<?php
date_default_timezone_set('America/Sao_Paulo');
$conexao = mysqli_connect(getenv('BANCO_SERVIDOR'), getenv('BANCO_USUARIO'), getenv('BANCO_SENHA'), getenv('BANCO_NOME'));
mysqli_set_charset($conexao, 'utf8mb4');
