# Versão atualizada

> [!WARNING]
> **Ainda não é segura.** O login e as telas de clientes já foram refeitos, mas as telas de ordens continuam com as falhas do legado. Não publique esta versão.

Começou como uma cópia do `antes/`, para o histórico mostrar cada correção. Roda em PHP 8.4, em `http://localhost:8084`.

## Pastas

- `public/`: as páginas. É a única pasta aberta pelo navegador.
- `src/`: as classes e o que toda página usa.
- `telas/`: o HTML.
- `comandos/`: o que se roda pelo terminal, como criar um funcionário.

## Diferenças intencionais em relação ao antes/

- **Busca de ordens:** um texto que começa com número, como "15 polegadas", agora é procurado como texto. No legado, ele era tratado como número da ordem.
- **Senhas:** não há senha pronta. Um comando cria o funcionário e pede uma senha de pelo menos 8 caracteres.
- **Clientes:** nomes com apóstrofo, como D'Ávila, agora são salvos e encontrados. O sistema confere o e-mail e o tamanho dos campos e explica o que corrigir.
- **Sair:** virou um botão com proteção CSRF, para outro site não encerrar a sessão.
- **Erros:** o detalhe técnico vai para o registro do servidor e não aparece mais na tela.
