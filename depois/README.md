# Versão atualizada

> [!WARNING]
> **Ainda não é segura.** O sistema já funciona no PHP 8.4, mas as falhas de segurança do legado continuam aqui até serem corrigidas. Não publique esta versão.

Começou como uma cópia do `antes/`, para o histórico mostrar cada correção. Roda em PHP 8.4, em `http://localhost:8084`.

Só a pasta `public/` pode ser aberta pelo navegador.

## Diferenças intencionais em relação ao antes/

- **Busca de ordens:** um texto que começa com número, como "15 polegadas", agora é procurado como texto. No legado, ele era tratado como número da ordem.
