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

## Falhas propositais nas telas de ordens

- **Status sem regra:** é possível pular etapas ou voltar, e nada fica registrado.
- **Busca que depende do PHP antigo:** a comparação `$busca == 0` funciona no PHP 7.4. No PHP 8.4, a lista de ordens aparece vazia, sem mostrar erro.
- **Busca confusa:** um texto que começa com número, como "15 polegadas", é tratado como número da ordem.
- **SQL injection, XSS e falta de proteção CSRF**, como nas telas de clientes.
- **Função com parâmetros fora de ordem:** no PHP 8.4, `funcoes.php` mostra um aviso, mas a página continua funcionando.
