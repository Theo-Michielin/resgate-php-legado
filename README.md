# resgate-php-legado

Um sistema de ordens de serviço feito em PHP 7.4, com problemas comuns em sistemas antigos, e a sua atualização para PHP 8.4, com segurança e testes.

> [!CAUTION]
> **A pasta `antes/` será insegura de propósito.** Ela vai conter falhas reais, como SQL injection e XSS, para fins de estudo. Nunca publique essa versão na internet nem use dados reais nela.

## Sobre o projeto

Este é um projeto de demonstração. A assistência técnica, chamada Balcão do Conserto, é fictícia, os dados são inventados e o sistema legado foi criado para este estudo.

O repositório terá duas versões do mesmo sistema:

- `antes/`: o sistema legado, em PHP 7.4 e MySQL.
- `depois/`: o mesmo sistema atualizado para PHP 8.4.

Uso IA como apoio e reviso e testo o resultado.

## Por que fiz este projeto

Terminei o técnico em Informática para Internet no IFRS e este é o primeiro projeto do meu portfólio. Ainda não tenho experiência profissional, então quis praticar uma situação comum no trabalho: pegar um sistema PHP antigo e atualizá-lo com segurança. Em vez de só mostrar o resultado final, quis deixar registrado cada problema, o risco e como foi corrigido.

## Situação atual

O `antes/` está completo: login, clientes, ordens de serviço e busca, funcionando no PHP 7.4. O [diagnóstico](docs/DIAGNOSTICO.md) mostra o que quebra no PHP 8.4 e quais falhas já existem hoje. O `depois/` já faz o mesmo no PHP 8.4, com todas as telas refeitas e os 11 problemas do diagnóstico corrigidos. Também impede pular etapas de uma ordem e guarda o histórico de status. O próximo passo é levar os dados do sistema antigo para o novo.

## Como rodar

É preciso ter o [Docker Desktop](https://www.docker.com/products/docker-desktop/) aberto. No PowerShell, dentro da pasta do projeto:

1. Crie o arquivo de configuração e preencha as três senhas, usando só letras e números:

   ```powershell
   Copy-Item .env.example .env
   notepad .env
   ```

2. Ligue os contêineres. A primeira vez demora mais, porque baixa as imagens:

   ```powershell
   docker compose up -d --build
   ```

3. Crie os dados inventados do `antes/`. O comando sorteia a senha da funcionária `marina` e a mostra no terminal:

   ```powershell
   docker compose exec antes php /banco/criar-dados.php
   ```

   Se perder a senha, rode o mesmo comando com `--recriar` no final. Ele apaga tudo e cria os dados de novo.

   No `depois/`, crie os dados e o seu próprio funcionário. O segundo comando pede o nome, o usuário e a senha:

   ```powershell
   docker compose exec depois php /banco/criar-dados.php
   docker compose exec depois php comandos/criar-funcionario.php
   ```

4. Abra no navegador:

   - `http://localhost:8074`: `antes/` no PHP 7.4
   - `http://localhost:8084`: `depois/` no PHP 8.4

Para abrir também o `antes/` no PHP 8.4, em `http://localhost:8085`:

```powershell
docker compose --profile diagnostico up -d
```

Para comparar as duas versões e ver os erros reais no terminal:

```powershell
docker compose run --rm relatorio
```

Para desligar tudo, sem apagar os dados:

```powershell
docker compose --profile relatorio down
```

As páginas só abrem no próprio computador, e o MySQL não fica acessível fora do Docker.

## Como testar

Os testes usam o sistema como uma pessoa: entram, cadastram, buscam e mudam o status. Eles têm um banco próprio e não mexem nos seus dados.

```powershell
docker compose -f compose.testes.yaml run --rm testes-antes
docker compose -f compose.testes.yaml run --rm testes-depois
```

Os 32 testes comuns devem passar no `antes/`, com PHP 7.4, e no `depois/`, com PHP 8.4. O `depois/` tem mais 55, que verificam a segurança, a validação e a regra de status. Para ver o que acontece com o `antes/` no PHP 8.4:

```powershell
docker compose -f compose.testes.yaml run --rm -e SISTEMA=http://antes-php84 testes-antes
```

Nesse caso, 8 testes **devem falhar**. Eles mostram o que a troca de versão quebraria, como explica o [diagnóstico](docs/DIAGNOSTICO.md).

O PHPStan lê o código do `depois/` e aponta erros sem executá-lo:

```powershell
docker compose -f compose.testes.yaml run --rm analise
```

Para desligar o ambiente de testes:

```powershell
docker compose -f compose.testes.yaml down
```

O GitHub também roda os testes e a análise a cada pull request.
