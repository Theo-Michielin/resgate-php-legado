# Versão legada

> [!CAUTION]
> **Esta pasta é insegura de propósito.** O código vai conter falhas reais para fins de estudo. Nunca publique na internet nem use dados reais.

O sistema roda em PHP 7.4, só no próprio computador, em `http://localhost:8074`.

## Falhas propositais no login

- **SQL injection:** o usuário digitado entra direto na consulta.
- **Senhas em MD5:** fáceis de descobrir se o banco vazar.
- **Sem proteção CSRF** no formulário.
- **Sessão reaproveitada:** o ID da sessão não muda depois do login.
