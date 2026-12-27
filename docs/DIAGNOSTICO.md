# Diagnóstico do sistema Balcão do Conserto

O sistema funciona no PHP 7.4, que não recebe mais correções de segurança. Verifiquei o que acontece ao abri-lo no PHP 8.4 e quais falhas já existem hoje.

**Resumo:** não recomendo só trocar a versão do PHP. A lista de ordens apareceria vazia, e o cadastro de clientes pararia de funcionar. Além disso, hoje é possível entrar no sistema sem saber a senha.

> Este é um projeto de demonstração. A loja é fictícia, e o sistema antigo foi criado com estes problemas para o estudo.

## Visão geral

| # | Problema | Quando acontece | Gravidade | Correção |
| --- | --- | --- | --- | --- |
| 1 | [É possível entrar sem a senha](#1-é-possível-entrar-sem-a-senha) | Hoje | Crítica | Corrigido: [nº 9](https://github.com/Theo-Michielin/resgate-php-legado/pull/9), [nº 10](https://github.com/Theo-Michielin/resgate-php-legado/pull/10), [nº 11](https://github.com/Theo-Michielin/resgate-php-legado/pull/11) |
| 2 | [A lista de ordens aparece vazia](#2-a-lista-de-ordens-aparece-vazia) | No PHP 8.4 | Crítica | Corrigido: [nº 8](https://github.com/Theo-Michielin/resgate-php-legado/pull/8) |
| 3 | [O formulário de cliente não abre](#3-o-formulário-de-cliente-não-abre) | No PHP 8.4 | Alta | Corrigido: [nº 8](https://github.com/Theo-Michielin/resgate-php-legado/pull/8) |
| 4 | [A página de cliente sem ordens para](#4-a-página-de-cliente-sem-ordens-para) | No PHP 8.4 | Alta | Corrigido: [nº 8](https://github.com/Theo-Michielin/resgate-php-legado/pull/8) |
| 5 | [Nomes com apóstrofo não são salvos](#5-nomes-com-apóstrofo-não-são-salvos) | Hoje e no PHP 8.4 | Alta | Corrigido: [nº 9](https://github.com/Theo-Michielin/resgate-php-legado/pull/9), [nº 10](https://github.com/Theo-Michielin/resgate-php-legado/pull/10), [nº 11](https://github.com/Theo-Michielin/resgate-php-legado/pull/11) |
| 6 | [Textos digitados podem virar código](#6-textos-digitados-podem-virar-código) | Hoje | Alta | Corrigido: [nº 9](https://github.com/Theo-Michielin/resgate-php-legado/pull/9), [nº 10](https://github.com/Theo-Michielin/resgate-php-legado/pull/10), [nº 11](https://github.com/Theo-Michielin/resgate-php-legado/pull/11) |
| 7 | [Senhas guardadas de forma fraca](#7-senhas-guardadas-de-forma-fraca) | Hoje | Alta | Corrigido: [nº 9](https://github.com/Theo-Michielin/resgate-php-legado/pull/9) |
| 8 | [Outro site pode enviar formulários](#8-outro-site-pode-enviar-formulários) | Hoje | Média | Corrigido: [nº 9](https://github.com/Theo-Michielin/resgate-php-legado/pull/9), [nº 10](https://github.com/Theo-Michielin/resgate-php-legado/pull/10), [nº 11](https://github.com/Theo-Michielin/resgate-php-legado/pull/11) |
| 9 | [A sessão não é renovada no login](#9-a-sessão-não-é-renovada-no-login) | Hoje | Média | Corrigido: [nº 9](https://github.com/Theo-Michielin/resgate-php-legado/pull/9) |
| 10 | [O status pode pular etapas](#10-o-status-pode-pular-etapas) | Hoje | Média | Corrigido: [nº 11](https://github.com/Theo-Michielin/resgate-php-legado/pull/11) |
| 11 | [Aviso na página da ordem](#11-aviso-na-página-da-ordem) | No PHP 8.4 | Baixa | Corrigido: [nº 8](https://github.com/Theo-Michielin/resgate-php-legado/pull/8) |

As correções ficam no `depois/`; o `antes/` continua com os problemas, para comparação. Os números são das pull requests que fizeram cada correção.

## Como reproduzir

Com o ambiente ligado e os dados criados, como explica o [README](../README.md), rode:

```powershell
docker compose run --rm relatorio
```

O comando abre as mesmas telas no PHP 7.4 e no 8.4 e mostra a resposta de cada um. As mensagens abaixo saíram dele, com o PHP 7.4.33 e o 8.4.29. Os itens 7 e 10 foram verificados de outra forma, explicada em cada um.

## Problemas

### 1. É possível entrar sem a senha

- **Onde:** [`antes/login.php`, linha 11](../antes/login.php#L11). O mesmo erro aparece em todas as telas que consultam o banco.
- **O que acontece:** o texto digitado entra direto na consulta ao banco. Um texto preparado muda a consulta e desliga a conferência da senha. É a falha chamada SQL injection.
- **Prova:** o comando entrou sem usar a senha, nas duas versões.
- **Risco:** qualquer pessoa com acesso à tela de login pode ver e alterar clientes e ordens.
- **Correção prevista:** usar consultas preparadas, que separam o comando dos dados.

### 2. A lista de ordens aparece vazia

- **Onde:** [`antes/ordens.php`, linha 18](../antes/ordens.php#L18).
- **O que acontece:** a tela compara a busca com zero para saber se é texto ou número. O PHP 8 mudou essa comparação, e o sistema passou a procurar uma ordem com o número "celular", por exemplo.
- **Prova:**

  | | PHP 7.4 | PHP 8.4 |
  | --- | --- | --- |
  | Lista sem busca | 8 ordens | 0 ordens, sem erro |
  | Busca por "celular" | 2 ordens | 0 ordens, sem erro |

- **Risco:** as ordens não são apagadas, mas ninguém consegue vê-las nessa tela. Como não aparece erro, alguém pode concluir que o aparelho do cliente nunca deu entrada.
- **Correção prevista:** verificar se a busca tem só números, em vez de comparar com zero.

| PHP 7.4 | PHP 8.4 |
| --- | --- |
| ![Lista com oito ordens](imagens/ordens-php74.png) | ![A mesma lista, vazia](imagens/ordens-php84.png) |

### 3. O formulário de cliente não abre

- **Onde:** [`antes/cliente_form.php`, linha 66](../antes/cliente_form.php#L66).
- **O que acontece:** os campos são montados com `each()`, uma função que foi removida do PHP 8.
- **Prova no PHP 8.4:** `Fatal error: Uncaught Error: Call to undefined function each()`
- **Risco:** a loja não consegue cadastrar nem editar clientes.
- **Correção prevista:** trocar por `foreach`.

| PHP 7.4 | PHP 8.4 |
| --- | --- |
| ![Formulário com quatro campos](imagens/cliente-form-php74.png) | ![Erro no lugar dos campos](imagens/cliente-form-php84.png) |

### 4. A página de cliente sem ordens para

- **Onde:** [`antes/cliente_ver.php`, linha 47](../antes/cliente_ver.php#L47).
- **O que acontece:** o sistema conta as ordens do cliente, mas a lista nem chega a existir quando não há nenhuma. O PHP 7.4 mostra um aviso e continua; o 8.4 para.
- **Prova no PHP 8.4:** `Fatal error: Uncaught TypeError: count(): Argument #1 ($value) must be of type Countable|array, null given`
- **Risco:** a página quebra justamente para clientes novos, que ainda não têm ordens.
- **Correção prevista:** começar com uma lista vazia.

| PHP 7.4 | PHP 8.4 |
| --- | --- |
| ![Aviso no meio da página](imagens/cliente-ver-php74.png) | ![Erro que interrompe a página](imagens/cliente-ver-php84.png) |

### 5. Nomes com apóstrofo não são salvos

- **Onde:** [`antes/cliente_form.php`, linha 29](../antes/cliente_form.php#L29). As buscas e o login também falham com apóstrofo.
- **O que acontece:** em um nome como D'Ávila, o apóstrofo quebra a consulta. O PHP 7.4 devolve uma falha que o sistema não verifica. O 8.4 interrompe a página.
- **Prova:**
  - PHP 7.4: não salvou, mas voltou para a lista como se tivesse dado certo.
  - PHP 8.4: `Fatal error: Uncaught mysqli_sql_exception: You have an error in your SQL syntax`
- **Risco:** hoje, o funcionário acredita que cadastrou o cliente e perde os dados sem perceber.
- **Correção prevista:** consultas preparadas e uma mensagem clara quando algo não for salvo.

### 6. Textos digitados podem virar código

- **Onde:** [`antes/clientes.php`, linha 37](../antes/clientes.php#L37), e em todas as telas que mostram dados.
- **O que acontece:** o sistema mostra o texto digitado sem nenhum tratamento. Se for código, o navegador pode executá-lo. É a falha chamada XSS.
- **Prova:** um `<script>` enviado na busca foi para a página sem alteração, nas duas versões.
- **Risco:** alguém pode cadastrar um texto que, ao ser aberto por um funcionário, age no sistema em nome dele.
- **Correção prevista:** tratar todo texto antes de mostrar, com `htmlspecialchars`.

### 7. Senhas guardadas de forma fraca

- **Onde:** [`antes/login.php`, linha 9](../antes/login.php#L9).
- **O que acontece:** as senhas são guardadas com MD5, um cálculo muito rápido e sem proteção extra. Senhas iguais geram sempre o mesmo resultado.
- **Como verifiquei:** lendo o código. O comando de diagnóstico não testa este item.
- **Risco:** se o banco vazar, senhas comuns podem ser descobertas rapidamente. Quem repete a senha em outros sites também fica exposto.
- **Correção prevista:** `password_hash` e `password_verify`. As senhas antigas deixarão de valer, e cada funcionário definirá uma nova.

### 8. Outro site pode enviar formulários

- **Onde:** [`antes/ordem_ver.php`, linha 66](../antes/ordem_ver.php#L66), e nos demais formulários.
- **O que acontece:** o sistema não confere se o formulário saiu de uma de suas próprias telas. É a falha chamada CSRF.
- **Prova:** o formulário de status não tem nenhum código de proteção.
- **Risco:** uma página maliciosa, aberta por um funcionário conectado, poderia tentar alterar dados em nome dele. Alguns navegadores atuais bloqueiam parte desses envios, mas o sistema não deve depender disso.
- **Correção prevista:** um código secreto por sessão em cada formulário que altera dados.

### 9. A sessão não é renovada no login

- **Onde:** [`antes/login.php`, linha 2](../antes/login.php#L2).
- **O que acontece:** o código que identifica o visitante continua o mesmo depois que ele entra.
- **Prova:** o ID da sessão era igual antes e depois do login, nas duas versões.
- **Risco:** se alguém conseguir definir esse código no navegador do funcionário antes do login, poderá usar o sistema como ele.
- **Correção prevista:** trocar o ID da sessão no momento do login.

### 10. O status pode pular etapas

- **Onde:** [`antes/ordem_ver.php`, linhas 12 a 22](../antes/ordem_ver.php#L12-L22).
- **O que acontece:** o sistema aceita qualquer mudança, inclusive de "recebido" direto para "entregue", e não registra quem mudou.
- **Como verifiquei:** mudei uma ordem de teste de "recebido" para "entregue", e o sistema aceitou. O comando de diagnóstico não faz isso, para não alterar dados.
- **Risco:** um clique errado marca como entregue um aparelho que ainda está na loja, sem deixar histórico.
- **Correção prevista:** uma regra única para a ordem das etapas e um histórico com data e funcionário.

### 11. Aviso na página da ordem

- **Onde:** [`antes/funcoes.php`, linha 2](../antes/funcoes.php#L2).
- **O que acontece:** uma função tem um parâmetro opcional antes dos obrigatórios. O PHP 8.4 mostra um aviso.
- **Prova no PHP 8.4:** a página abre completa, com a mensagem `Deprecated: linha(): Optional parameter $classe declared before required parameter $valor`.
- **Risco:** baixo. **Não quebra o sistema**, mas o aviso aparece para o funcionário.
- **Correção prevista:** colocar o parâmetro opcional no final.

## Por onde começar

1. **Fazer o sistema abrir no PHP 8.4**, sem mudar o que ele faz: itens 2, 3, 4 e 11.
2. **Proteger o acesso:** itens 1, 7, 8 e 9, começando pelo login.
3. **Corrigir cada tela**, primeiro clientes e depois ordens: itens 1, 5, 6, 8 e 10.

Antes de mexer no código, vou criar testes que descrevem o que funciona hoje. Eles vão mostrar se alguma correção estragou algo que a loja usa.
