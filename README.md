# resgate-php-legado

Uma assistência técnica usa um sistema de ordens de serviço em PHP 7.4, versão que não recebe mais correções de segurança. Só trocar para o PHP 8.4 deixaria a lista de ordens vazia, sem mostrar erro, e pararia o cadastro de clientes.

Neste projeto, faço essa atualização por etapas: diagnóstico, testes, correções e migração dos dados.

![A lista de ordens no sistema antigo e no atualizado](docs/imagens/antes-depois.png)

É um projeto de demonstração. A loja, chamada Balcão do Conserto, é fictícia, os dados são inventados e o sistema antigo foi criado para este estudo. Uso IA como apoio e reviso e testo o resultado.

> [!CAUTION]
> **A pasta `antes/` é insegura de propósito.** Ela contém falhas reais, como SQL injection e XSS, para fins de estudo. Nunca publique essa versão na internet nem use dados reais nela.

## O que mudou

| Assunto | `antes/` | `depois/` |
| --- | --- | --- |
| Versão | PHP 7.4 | PHP 8.4 |
| Login | Dá para entrar sem a senha, por SQL injection | Consultas preparadas em todo o sistema |
| Senhas | MD5 | `password_hash`, e cada funcionário cria a sua |
| Textos digitados | Podem virar código na página (XSS) | São tratados antes de aparecer |
| Formulários | Outro site pode enviá-los (CSRF) | Levam um código secreto, que é conferido |
| Nomes como D'Ávila | Não são salvos, e ninguém é avisado | São salvos e encontrados |
| Status da ordem | Pode pular etapas, sem registro | Segue uma regra e guarda quem mudou e quando |
| Telas | Só para computador | Computador e celular |

O [diagnóstico](docs/DIAGNOSTICO.md) explica os 11 problemas, com a prova, o risco e a pull request que corrigiu cada um.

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

As páginas só abrem no próprio computador, e o MySQL não fica acessível fora do Docker.

Para ver no terminal o que quebra e o que é inseguro no `antes/`:

```powershell
docker compose run --rm relatorio
```

Para desligar tudo, sem apagar os dados:

```powershell
docker compose --profile relatorio down
```

O [guia de uso](docs/USO.md) explica a migração, o backup, a restauração e como abrir no celular.

## Como testar

Os testes usam o sistema como uma pessoa: entram, cadastram, buscam e mudam o status. Eles têm um banco próprio e não mexem nos seus dados.

```powershell
docker compose -f compose.testes.yaml run --rm testes-antes
docker compose -f compose.testes.yaml run --rm testes-depois
docker compose -f compose.testes.yaml run --rm testes-backup
docker compose -f compose.testes.yaml run --rm analise
```

- **`testes-antes`:** 32 testes do que a loja usa, no `antes/`.
- **`testes-depois`:** os mesmos 32 no `depois/` e mais 98, de segurança, validação, status, migração e telas.
- **`testes-backup`:** faz um backup, restaura em um banco vazio e compara o conteúdo.
- **`analise`:** o PHPStan lê o código do `depois/` e aponta erros sem executá-lo.

O GitHub roda tudo isso a cada pull request. Para ver o que a troca de versão quebraria, rode os testes comuns com o `antes/` no PHP 8.4. Nesse caso, 8 **devem falhar**:

```powershell
docker compose -f compose.testes.yaml run --rm -e SISTEMA=http://antes-php84 testes-antes
```

Para desligar o ambiente de testes:

```powershell
docker compose -f compose.testes.yaml down
```

## Decisões

- **Testes antes das correções.** Eles foram feitos com o sistema antigo funcionando. Como as duas versões têm os mesmos endereços e campos, os mesmos testes servem para as duas.
- **O `depois/` começou como cópia do `antes/`.** Assim, o histórico mostra o que mudou em cada tela, em vez de um sistema novo que apareceu pronto.
- **Sem framework.** O sistema é pequeno, e assim fica visível como funcionam as sessões, a proteção dos formulários e as consultas.
- **As senhas antigas não foram migradas.** O MD5 é fácil de quebrar. Cada funcionário recebe um código, que vale 24 horas e uma vez só, e cria uma senha nova.
- **O status não pula etapas, mas pode voltar uma.** Cliques errados acontecem no balcão, e o histórico mostra a correção.
- **A migração copia tudo ou nada.** Ela só lê o banco antigo e compara as quantidades no final.

O [estudo de referências](docs/estudo-de-referencias.md) resume o que cinco sistemas de ordem de serviço de código aberto ensinaram antes do início.

## Limitações

- Não há limite de tentativas de login.
- O projeto não configura HTTPS, que é indispensável para usar o sistema fora do próprio computador.
- Trocar a senha não encerra as sessões já abertas em outros aparelhos.
- Todos os funcionários podem fazer tudo. Não há níveis de acesso.
- As ordens migradas começam sem histórico, porque o sistema antigo não o guardava.
- O backup é manual e fica no mesmo computador, até alguém copiá-lo para outro lugar.
- As telas foram conferidas no Chrome, em larguras de celular e de computador, mas ainda não em um celular de verdade.
- Não testei dois funcionários mudando a mesma ordem ao mesmo tempo.
- O sistema não passou por uma revisão de segurança independente nem foi usado por uma loja real.

## O que aprendi

Terminei o técnico em Informática para Internet no IFRS, e este é o primeiro projeto do meu portfólio. Ainda não tenho experiência profissional, então quis praticar uma situação comum no trabalho: atualizar um sistema antigo sem estragar o que as pessoas usam.

- **O pior erro pode ser o que não aparece.** O formulário quebrado mostra uma mensagem. A lista vazia parece normal, e alguém pode achar que o aparelho nunca deu entrada.
- **Teste também precisa ser testado.** Retirar uma proteção de propósito mostra se algum teste percebe a falta dela.
- **Backup só vale depois de restaurado.** Por isso, o projeto restaura o arquivo e compara os dados.
- **Atualizar é mais do que trocar a versão.** As falhas de segurança já existiam no PHP 7.4 e continuariam no 8.4.
