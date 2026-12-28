# Conexão e contagem usadas pelo backup e pela restauração.

# Por esta variável, a senha não aparece na lista de programas em execução.
export MYSQL_PWD="$BANCO_SENHA"
conexao=(--host="$BANCO_SERVIDOR" --user="$BANCO_USUARIO")

# Uma consulta só: se faltar uma tabela, o comando inteiro falha.
contar() {
    mysql "${conexao[@]}" -N "$BANCO_NOME" <<'SQL'
SELECT CONCAT(
    'funcionarios=', (SELECT COUNT(*) FROM funcionarios),
    ' clientes=', (SELECT COUNT(*) FROM clientes),
    ' ordens=', (SELECT COUNT(*) FROM ordens),
    ' historico_status=', (SELECT COUNT(*) FROM historico_status)
);
SQL
}
