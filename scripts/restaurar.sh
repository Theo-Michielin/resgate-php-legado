#!/bin/bash
# Devolve um backup para o banco do depois/ e confere as quantidades.
set -euo pipefail
source /scripts/banco.sh

# Aceita "arquivo.sql" ou "backups/arquivo.sql".
nome=$(basename "${1:-}")
arquivo="/backups/$nome"

if [ -z "$nome" ] || [ ! -f "$arquivo" ]; then
    echo "Informe um arquivo da pasta backups/. Existem estes:" >&2
    ls /backups >&2
    exit 1
fi

# O mysqldump só escreve esta linha quando chega ao fim.
if ! tail -n 1 "$arquivo" | grep -q '^-- Dump completed'; then
    echo "O arquivo está incompleto. Nada foi alterado." >&2
    exit 1
fi

if [ -n "$(mysql "${conexao[@]}" -N -e 'SHOW TABLES' "$BANCO_NOME")" ] && [ "${2:-}" != "--substituir" ]; then
    echo "O banco já tem dados. Para trocar tudo pelo backup, use: $nome --substituir" >&2
    exit 1
fi

mysql "${conexao[@]}" "$BANCO_NOME" < "$arquivo"

esperado=$(sed -n '1s/^-- quantidades: //p' "$arquivo")
restaurado=$(contar)
echo "No backup:   $esperado"
echo "Restaurados: $restaurado"
if [ "$restaurado" != "$esperado" ]; then
    echo "As quantidades não conferem." >&2
    exit 1
fi
echo "Restauração concluída. As quantidades conferem."
