#!/bin/bash
# Faz um backup, restaura em um banco vazio e compara o conteúdo das tabelas.
set -euo pipefail
source /scripts/banco.sh

falhar() {
    echo "FALHOU: $1" >&2
    exit 1
}

# Os comandos do projeto usam o usuário comum, o mesmo do sistema.
restaurar() {
    BANCO_NOME="$1" bash /scripts/restaurar.sh "${@:2}"
}

conteudo() {
    mysqldump "${conexao[@]}" --no-tablespaces --skip-comments --order-by-primary "$1"
}

raiz() {
    MYSQL_PWD="$SENHA_ROOT" mysql --host="$BANCO_SERVIDOR" --user=root "$@"
}

raiz -e "DROP DATABASE IF EXISTS balcao_vazio; CREATE DATABASE balcao_vazio CHARACTER SET utf8mb4;
         GRANT ALL PRIVILEGES ON balcao_vazio.* TO 'depois'@'%';"
rm -f /backups/*

echo "1. Não cria backup de um banco sem as tabelas"
BANCO_NOME=balcao_vazio bash /scripts/backup.sh >/dev/null 2>&1 && falhar "aceitou um banco sem tabelas"
[ -z "$(ls -A /backups)" ] || falhar "deixou um arquivo em backups/"

mysql "${conexao[@]}" "$BANCO_NOME" < /banco/estrutura.sql
mysql "${conexao[@]}" --default-character-set=utf8mb4 "$BANCO_NOME" <<'SQL'
INSERT INTO funcionarios (nome, usuario, senha) VALUES ('Sônia Teste', 'sonia', 'hash'), ('Rui Teste', 'rui', NULL);
INSERT INTO clientes (nome, telefone, endereco) VALUES ('Helena D''Ávila; "aspas" \\ 日本 😀', '(00) 90000-0001', NULL), ('João', '', '');
INSERT INTO ordens (cliente_id, aparelho, defeito, status, data_entrada) VALUES
    (1, 'Celular', 'Duas\nlinhas', 'em conserto', '2026-12-01'), (2, 'Tablet', 'Não liga', 'recebido', '2026-12-02'), (2, 'Monitor', 'Pisca', 'recebido', '2026-12-03');
INSERT INTO historico_status (ordem_id, funcionario_id, status_anterior, status_novo, mudou_em) VALUES
    (1, 1, 'recebido', 'em conserto', '2026-12-01 10:00:00');
SQL
original=$(conteudo "$BANCO_NOME")

bash /scripts/backup.sh
backup=$(basename /backups/depois-*.sql)

echo "2. Restaura em um banco vazio, com o mesmo conteúdo"
restaurar balcao_vazio "$backup" || falhar "a restauração não terminou"
[ "$(conteudo balcao_vazio)" = "$original" ] || falhar "o conteúdo restaurado é diferente"

echo "3. Não substitui dados sem autorização"
mysql "${conexao[@]}" -e "DELETE FROM historico_status; UPDATE clientes SET nome = 'Mudou'" "$BANCO_NOME"
mudado=$(conteudo "$BANCO_NOME")
restaurar "$BANCO_NOME" "$backup" 2>/dev/null && falhar "substituiu sem autorização"
[ "$(conteudo "$BANCO_NOME")" = "$mudado" ] || falhar "alterou o banco"

echo "4. Recusa um arquivo incompleto"
head -n -5 "/backups/$backup" > /backups/cortado.sql
restaurar "$BANCO_NOME" cortado.sql --substituir 2>/dev/null && falhar "aceitou um arquivo incompleto"
[ "$(conteudo "$BANCO_NOME")" = "$mudado" ] || falhar "alterou o banco"

echo "5. Avisa quando as quantidades não conferem"
sed '1s/clientes=2/clientes=3/' "/backups/$backup" > /backups/diferente.sql
restaurar balcao_vazio diferente.sql --substituir >/dev/null 2>&1 && falhar "não percebeu a diferença"

echo "6. Volta ao estado do backup quando autorizado"
restaurar "$BANCO_NOME" "$backup" --substituir || falhar "a restauração não terminou"
[ "$(conteudo "$BANCO_NOME")" = "$original" ] || falhar "o conteúdo restaurado é diferente"

echo "Backup e restauração: tudo certo."
