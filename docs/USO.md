# Guia de uso

Tarefas do dia a dia no `depois/`. Antes, siga o "Como rodar" do [README](../README.md). Todos os comandos são rodados no PowerShell, na pasta do projeto.

## Funcionários

Para criar outro funcionário:

```powershell
docker compose exec depois php comandos/criar-funcionario.php
```

Para quem esqueceu a senha, gere um código. Ele vale 24 horas e uma vez só. Troque `marina` pelo usuário da pessoa:

```powershell
docker compose exec depois php comandos/gerar-codigo.php marina
```

## Migração

A migração copia funcionários, clientes e ordens do `antes/`, com os mesmos números, e compara as quantidades no final. O sistema antigo só é lido:

```powershell
docker compose run --rm migracao
```

Se houver algo que o novo não aceita, como uma ordem de um cliente que não existe, ela lista os problemas e não copia nada. As senhas antigas não são copiadas, então cada funcionário precisa de um código.

Para **apagar o que há no `depois/`** e migrar de novo:

```powershell
docker compose run --rm migracao --recriar
```

## Backup

Salva o banco do `depois/` em um arquivo da pasta `backups/`:

```powershell
docker compose run --rm backup
```

Os backups têm dados dos clientes. Eles não vão para o Git e devem ser guardados também fora deste computador.

## Restauração

Troca o que está no banco pelo que está no arquivo e confere as quantidades. Use o nome que o backup mostrou:

```powershell
docker compose run --rm restaurar depois-2026-12-28-180000.sql --substituir
```

Sem `--substituir`, ela só aceita um banco vazio.

## Abrir no celular

Com o computador e o celular no mesmo Wi-Fi, este comando abre só o `depois/` na rede, na porta 8090:

```powershell
docker compose run --rm -p 8090:80 depois
```

No celular, abra `http://` seguido do endereço IPv4 do computador, que aparece no comando `ipconfig`, e de `:8090`. Exemplo: `http://192.168.0.10:8090`. Para fechar, aperte **Ctrl+C** no terminal.

> [!WARNING]
> Faça isso só no Wi-Fi de casa e com uma senha de teste. O endereço não usa HTTPS, então a senha passa pela rede sem proteção. O `antes/` nunca deve ser aberto na rede.

## Abrir o sistema antigo no PHP 8.4

Para ver os erros da troca de versão em `http://localhost:8085`:

```powershell
docker compose --profile diagnostico up -d
```
