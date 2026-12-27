# Versão legada

> [!CAUTION]
> **Esta pasta é insegura de propósito.** O código vai conter falhas reais para fins de estudo. Nunca publique na internet nem use dados reais.

O sistema roda em PHP 7.4, só no próprio computador, em `http://localhost:8074`.

## Falhas propositais no login

- **SQL injection:** o usuário digitado entra direto na consulta.
- **Senhas em MD5:** fáceis de descobrir se o banco vazar.
- **Sem proteção CSRF** no formulário.
- **Sessão reaproveitada:** o ID da sessão não muda depois do login.

## Falhas propositais nas telas de clientes

- **SQL injection** na busca e no formulário. Um efeito visível: nomes com apóstrofo, como D'Ávila, não são encontrados nem salvos, e o sistema não avisa que falhou ao salvar.
- **XSS:** o que for digitado no cadastro aparece na página sem tratamento.
- **Sem proteção CSRF** no formulário.
- **Aviso na tela:** abrir um cliente sem ordens mostra um aviso do PHP 7.4. No PHP 8.4, a página para com erro.
- **Função removida:** o formulário usa `each()`, que não existe mais no PHP 8.
