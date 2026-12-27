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

O ambiente está pronto, com uma página de teste em cada versão. O sistema ainda não foi construído.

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

3. Abra no navegador:

   - `http://localhost:8074`: `antes/` no PHP 7.4
   - `http://localhost:8084`: `depois/` no PHP 8.4

Para abrir também o `antes/` no PHP 8.4, em `http://localhost:8085`:

```powershell
docker compose --profile diagnostico up -d
```

Para desligar tudo, sem apagar os dados:

```powershell
docker compose --profile diagnostico down
```

As páginas só abrem no próprio computador, e o MySQL não fica acessível fora do Docker.
