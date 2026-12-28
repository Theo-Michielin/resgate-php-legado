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

O `antes/` está completo: login, clientes, ordens de serviço e busca, funcionando no PHP 7.4. O [diagnóstico](docs/DIAGNOSTICO.md) mostra o que quebra no PHP 8.4 e quais falhas já existem hoje. O `depois/` já faz o mesmo no PHP 8.4, com todas as telas refeitas e os 11 problemas do diagnóstico corrigidos. Também impede pular etapas de uma ordem e guarda o histórico de status. Um comando leva os dados do sistema antigo para o novo, e outros dois fazem o backup e a restauração. As telas funcionam no computador e no celular.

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

4. Leve os dados para o `depois/` e gere um código para a Marina criar uma senha nova:

   ```powershell
   docker compose run --rm migracao
   docker compose exec depois php comandos/gerar-codigo.php marina
   ```

5. Abra no navegador:

   - `http://localhost:8074`: `antes/` no PHP 7.4, com a senha do passo 3
   - `http://localhost:8084`: `depois/` no PHP 8.4. Na primeira vez, clique em **Tenho um código para criar minha senha**

Para criar outro funcionário no `depois/`, use `docker compose exec depois php comandos/criar-funcionario.php`.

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

## Abrir no celular

Com o computador e o celular no mesmo Wi-Fi, este comando abre só o `depois/` na rede, na porta 8090:

```powershell
docker compose run --rm -p 8090:80 depois
```

No celular, abra `http://` seguido do endereço IPv4 do computador, que aparece no comando `ipconfig`, e de `:8090`. Exemplo: `http://192.168.0.10:8090`. Para fechar, aperte **Ctrl+C** no terminal.

> [!WARNING]
> Faça isso só no Wi-Fi de casa e com uma senha de teste. O endereço não usa HTTPS, então a senha passa pela rede sem proteção. O `antes/` nunca deve ser aberto na rede.

## Migração, backup e restauração

**A migração** copia funcionários, clientes e ordens, com os mesmos números, e compara as quantidades no final. O sistema antigo só é lido. Se houver algo que o novo não aceita, como uma ordem de um cliente que não existe, ela lista os problemas e não copia nada. Para apagar o que há no `depois/` e migrar de novo:

```powershell
docker compose run --rm migracao --recriar
```

As senhas antigas não são copiadas, porque o MD5 é fácil de quebrar. Cada funcionário recebe um código, que vale 24 horas e uma vez só, e cria a própria senha. O mesmo comando, `gerar-codigo.php`, serve para quem esqueceu a senha.

**O backup** salva o banco do `depois/` em um arquivo da pasta `backups/`:

```powershell
docker compose run --rm backup
```

**A restauração** troca o que está no banco pelo que está no arquivo e confere as quantidades. Use o nome que o backup mostrou:

```powershell
docker compose run --rm restaurar depois-2026-12-28-180000.sql --substituir
```

Sem `--substituir`, ela só aceita um banco vazio. Os backups têm dados dos clientes: não vão para o Git e devem ser guardados também fora deste computador.

## Como testar

Os testes usam o sistema como uma pessoa: entram, cadastram, buscam e mudam o status. Eles têm um banco próprio e não mexem nos seus dados.

```powershell
docker compose -f compose.testes.yaml run --rm testes-antes
docker compose -f compose.testes.yaml run --rm testes-depois
docker compose -f compose.testes.yaml run --rm testes-backup
```

Os 32 testes comuns devem passar no `antes/`, com PHP 7.4, e no `depois/`, com PHP 8.4. O `depois/` tem mais 96, que verificam a segurança, a validação, a regra de status, a migração e as telas. O terceiro comando faz um backup, restaura em um banco vazio e compara o conteúdo. Para ver o que acontece com o `antes/` no PHP 8.4:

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
