# Versão atualizada

> [!NOTE]
> É um projeto de estudo. As falhas do diagnóstico foram corrigidas, mas o sistema não limita as tentativas de login e não passou por uma revisão de segurança independente.

Começou como uma cópia do `antes/`, para o histórico mostrar cada correção. Roda em PHP 8.4, em `http://localhost:8084`.

## Pastas

- `public/`: as páginas. É a única pasta aberta pelo navegador.
- `src/`: as classes e o que toda página usa.
- `telas/`: o HTML.
- `comandos/`: o que se roda pelo terminal, como criar um funcionário ou migrar os dados.

## Telas

![Lista de ordens em aberto e página de uma ordem, no computador](../docs/imagens/depois-computador.png)

![Entrada, criação de senha, lista de ordens e página de uma ordem, em 360 pixels de largura](../docs/imagens/depois-celular.png)

## Diferenças intencionais em relação ao antes/

- **Busca de ordens:** um texto que começa com número, como "15 polegadas", agora é procurado como texto. No legado, ele era tratado como número da ordem.
- **Senhas:** não há senha pronta. Um comando cria o funcionário e pede uma senha de pelo menos 8 caracteres. As senhas do legado não valem: quem veio de lá recebe um código e cria a própria senha.
- **Clientes:** nomes com apóstrofo, como D'Ávila, agora são salvos e encontrados. O sistema confere o e-mail e o tamanho dos campos e explica o que corrigir.
- **Status:** não é possível pular etapas. Dá para voltar uma, porque erros de clique acontecem no balcão, e tudo fica no histórico com data e funcionário.
- **Depois de salvar:** o sistema abre o cliente ou a ordem, em vez da lista, e avisa o que foi feito.
- **Ordens:** a data de entrada não pode ser no futuro.
- **Visual:** as telas foram refeitas para funcionar também no celular e pelo teclado. O `antes/` ficou como estava, para comparação.
- **Sair:** virou um botão com proteção CSRF, para outro site não encerrar a sessão.
- **Erros:** o detalhe técnico vai para o registro do servidor e não aparece mais na tela.
