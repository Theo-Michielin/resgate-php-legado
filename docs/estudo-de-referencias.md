# Estudo de referências

Antes de programar, olhei cinco sistemas de ordem de serviço de código aberto. O objetivo foi entender o fluxo de uma assistência e quais problemas aparecem na prática. Nenhum código, texto ou visual foi copiado, e nenhum desses sistemas foi executado.

Consulta feita em 25/12/2026, lendo README, estrutura de pastas, issues e alguns arquivos de cada projeto. Eles podem ter mudado depois.

## O que vi

### [MapOS](https://github.com/RamonSilva20/mapos)

- Sistema brasileiro e o mais usado da lista, com cerca de 1.100 estrelas. Tem testes, PHPStan e changelog.
- O [Docker](https://github.com/RamonSilva20/mapos/blob/master/docker/docker-compose.yml) prende todas as portas em `127.0.0.1`, inclusive a do MySQL.
- O [changelog](https://github.com/RamonSilva20/mapos/blob/master/CHANGELOG.md) registra correções de SQL injection, XSS e CSRF em várias versões. Também conta que o backup tentava gravar o arquivo em uma URL, "o que falhava sempre".
- Há pessoas perguntando como restaurar um backup nas issues [#1256](https://github.com/RamonSilva20/mapos/issues/1256) e [#1415](https://github.com/RamonSilva20/mapos/issues/1415).
- Na issue [#875](https://github.com/RamonSilva20/mapos/issues/875), alguém que diz trabalhar há 20 anos com eletrônica pede mais atenção à abertura da ordem, com marca, modelo e número de série.
- O histórico guarda o status anterior, o novo, quem mudou e quando.

### [LivreOS](https://github.com/viniciusvams/LivreOS)

- O módulo de ordens é bem documentado e tem muitas funções: a tela de criação tem sete abas.
- O README publica um login padrão de administrador.
- Na issue [#8](https://github.com/viniciusvams/LivreOS/issues/8), uma pessoa relata que um cliente conseguia criar e gerenciar atendimentos pela área do cliente. Estava aberta no dia da consulta.

### [SATRepairCRM](https://github.com/cecicifu/SATRepairCRM)

- Um comando cria os dados de demonstração, o que facilita testar.
- O usuário e a senha da demonstração estão no README. Sem esses dados, é preciso criar o usuário direto no banco.
- O arquivo `.env` está no Git. Isso é uma convenção do Symfony para valores de exemplo, e o próprio arquivo avisa para não colocar segredos nele.

### [LibreWO](https://github.com/michaelstaake/LibreWO)

- Feito em PHP e MySQL para assistências de informática. O README avisa que o projeto foi descontinuado e indica um substituto.
- O fluxo é curto: aberta, em andamento, aguardando peças, fechada e retirada.
- O instalador pede que a pessoa crie o próprio administrador, sem senha padrão.
- No [código que atualiza a ordem](https://github.com/michaelstaake/LibreWO/blob/main/controllers/WorkOrderController.php), o status vem direto do formulário. Não vi ali uma regra que impeça pular etapas.
- A [tabela de ordens](https://github.com/michaelstaake/LibreWO/blob/main/database/schema.sql) tem campos para usuário e senha do computador do cliente.

### [OSLab](https://github.com/bulfaitelo/OSLab)

- Sistema brasileiro em Laravel. Grava o histórico automaticamente sempre que o status da ordem muda.
- A única issue que encontrei, a [#3](https://github.com/bulfaitelo/OSLab/issues/3), pergunta qual é a senha do administrador. A resposta foi publicar a senha padrão no README.

## O que concluí

| Observação | Decisão neste projeto |
| --- | --- |
| Três dos cinco publicam uma senha no README | Um comando cria o primeiro funcionário, sem senha padrão |
| Backup que falhava e dúvidas sobre restauração | A restauração será testada, comparando a quantidade de registros |
| O status pode ser um campo comum do formulário | A regra fica em um só lugar e impede pular etapas |
| Os históricos guardam quem mudou e quando | O histórico terá status anterior, novo, funcionário e data |
| Sistemas grandes acumulam funções e telas | O escopo fica em clientes, ordens, busca e status |
| Um sistema guarda a senha do aparelho do cliente | Não haverá campo para isso, e a tela não deve incentivar anotá-la |
| Falhas de segurança corrigidas ao longo de várias versões | Consultas preparadas, escape e CSRF entram desde o início do `depois/` |

A abertura da ordem terá um único campo para o aparelho, para manter o sistema pequeno. A issue #875 mostra que uma assistência real talvez precise separar marca, modelo e número de série. Fica anotado como ideia futura.
