#!/bin/bash
# Salva o banco do depois/ em um arquivo da pasta backups/.
set -euo pipefail
source /scripts/banco.sh

arquivo="depois-$(date +%F-%H%M%S).sql"
# Um backup interrompido não pode ficar com cara de pronto.
trap 'rm -f "/backups/$arquivo.parcial"' EXIT

antes=$(contar)
{
    echo "-- quantidades: $antes"
    mysqldump "${conexao[@]}" --single-transaction --no-tablespaces "$BANCO_NOME"
} > "/backups/$arquivo.parcial"

if [ "$(contar)" != "$antes" ]; then
    echo "O sistema foi usado durante o backup. Rode de novo." >&2
    exit 1
fi

mv "/backups/$arquivo.parcial" "/backups/$arquivo"
echo "Backup salvo em backups/$arquivo"
echo "Quantidades: $antes"
