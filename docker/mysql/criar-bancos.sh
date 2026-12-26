#!/bin/bash
# O MySQL executa este arquivo só na primeira vez, quando ainda não há dados.
# Cada versão tem o próprio usuário, que não enxerga o banco da outra.

MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot <<SQL
CREATE DATABASE balcao_antes CHARACTER SET utf8mb4;
CREATE USER 'antes'@'%' IDENTIFIED BY '$SENHA_BANCO_ANTES';
GRANT ALL PRIVILEGES ON balcao_antes.* TO 'antes'@'%';

CREATE DATABASE balcao_depois CHARACTER SET utf8mb4;
CREATE USER 'depois'@'%' IDENTIFIED BY '$SENHA_BANCO_DEPOIS';
GRANT ALL PRIVILEGES ON balcao_depois.* TO 'depois'@'%';
SQL
