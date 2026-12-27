<?php

namespace Testes;

use Dom\Element;
use Dom\HTMLDocument;
use PHPUnit\Framework\Assert;

/**
 * Usa o sistema como uma pessoa: abre páginas, clica em links e preenche formulários.
 * Os testes não conhecem o código por trás, e por isso servem para as duas versões.
 */
class Navegador
{
    private array $cookies = [];
    private string $ultimoCookieRecebido = '';
    private string $endereco = '';
    private HTMLDocument $pagina;

    public function __construct(private string $sistema)
    {
    }

    public function abrir(string $endereco): void
    {
        $this->requisitar($endereco);
    }

    public function clicar(string $texto): void
    {
        foreach ($this->pagina->querySelectorAll('a') as $link) {
            if (trim($link->textContent) === $texto) {
                $this->requisitar($link->getAttribute('href'));
                return;
            }
        }
        foreach ($this->pagina->querySelectorAll('form button') as $botao) {
            if (trim($botao->textContent) === $texto) {
                $this->enviar($botao->closest('form'), []);
                return;
            }
        }
        Assert::fail("Não há um link ou botão \"$texto\" em {$this->endereco}");
    }

    /**
     * Parte dos valores que já estão no formulário, como o navegador faz.
     * Assim, campos ocultos e dados que o teste não mudou também são enviados.
     */
    public function enviarFormulario(array $campos): void
    {
        $this->enviar($this->formularioCom(array_keys($campos)), $campos);
    }

    /** Envia dados sem passar pelo formulário, como outro site faria. */
    public function enviarDireto(string $endereco, array $dados): void
    {
        $this->requisitar($endereco, $dados);
    }

    public function cookie(string $nome): ?string
    {
        return $this->cookies[$nome] ?? null;
    }

    /** Texto completo do último cookie recebido, com as proteções dele. */
    public function ultimoCookieRecebido(): string
    {
        return $this->ultimoCookieRecebido;
    }

    private function enviar(Element $formulario, array $campos): void
    {
        $dados = [];

        foreach ($formulario->querySelectorAll('input[name], select[name], textarea[name]') as $campo) {
            $nome = $campo->getAttribute('name');
            if (isset($campos[$nome]) && $campo->localName === 'select') {
                Assert::assertContains($campos[$nome], $this->opcoes($campo), "O campo $nome não oferece essa opção");
            }
            $dados[$nome] = $campos[$nome] ?? $this->valorAtual($campo);
        }

        $destino = $formulario->getAttribute('action') ?: $this->endereco;
        if (strtolower($formulario->getAttribute('method') ?? 'get') === 'post') {
            $this->requisitar($destino, $dados);
        } else {
            $this->requisitar(strtok($destino, '?') . '?' . http_build_query($dados));
        }
    }

    public function endereco(): string
    {
        return $this->endereco;
    }

    public function texto(): string
    {
        return $this->limpar($this->pagina->body->textContent);
    }

    /** Linhas de dados das tabelas, sem o cabeçalho. */
    public function linhas(): array
    {
        $linhas = [];
        foreach ($this->pagina->querySelectorAll('tr') as $linha) {
            $celulas = [];
            foreach ($linha->querySelectorAll('td') as $celula) {
                $celulas[] = $this->limpar($celula->textContent);
            }
            if ($celulas) {
                $linhas[] = $celulas;
            }
        }
        return $linhas;
    }

    /** Valor que aparece ao lado de um título, como "Status". */
    public function valorDe(string $titulo): ?string
    {
        foreach ($this->pagina->querySelectorAll('tr') as $linha) {
            $th = $linha->querySelector('th');
            $td = $linha->querySelector('td');
            if ($th && $td && $this->limpar($th->textContent) === $titulo) {
                return $this->limpar($td->textContent);
            }
        }
        return null;
    }

    public function valorDoCampo(string $nome): string
    {
        return $this->valorAtual($this->formularioCom([$nome])->querySelector("[name=\"$nome\"]"));
    }

    public function contar(string $seletor): int
    {
        return $this->pagina->querySelectorAll($seletor)->length;
    }

    private function requisitar(string $endereco, ?array $dados = null): void
    {
        for ($redirecionamentos = 0; $redirecionamentos < 5; $redirecionamentos++) {
            $curl = curl_init($this->sistema . '/' . ltrim($endereco, '/'));
            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_COOKIE => http_build_query($this->cookies, '', '; '),
                CURLOPT_HEADERFUNCTION => $this->guardarCookies(...),
            ]);
            if ($dados !== null) {
                curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($dados));
            }

            $corpo = curl_exec($curl);
            Assert::assertIsString($corpo, "O sistema não respondeu em $endereco: " . curl_error($curl));

            $destino = curl_getinfo($curl, CURLINFO_REDIRECT_URL);
            if (!$destino) {
                $this->endereco = ltrim($endereco, '/');
                $this->conferirPaginaCompleta($corpo);
                $this->pagina = HTMLDocument::createFromString($corpo, LIBXML_NOERROR);
                return;
            }
            $endereco = substr($destino, strlen($this->sistema));
            $dados = null;
        }
        Assert::fail("Redirecionamentos demais a partir de $endereco");
    }

    private function guardarCookies(\CurlHandle $curl, string $cabecalho): int
    {
        if (preg_match('/^Set-Cookie:\s*([^=]+)=([^;\r\n]*)/i', $cabecalho, $cookie)) {
            $this->cookies[$cookie[1]] = urldecode($cookie[2]);
            $this->ultimoCookieRecebido = trim($cabecalho);
        }
        return strlen($cabecalho);
    }

    /** Quando o PHP para no meio, a página chega cortada, mesmo com o código 200. */
    private function conferirPaginaCompleta(string $corpo): void
    {
        if (!str_ends_with(rtrim($corpo), '</html>')) {
            preg_match('/Fatal error:.*/', strip_tags($corpo), $erro);
            Assert::fail("A página {$this->endereco} parou antes do fim. " . ($erro[0] ?? ''));
        }
    }

    private function formularioCom(array $campos): Element
    {
        foreach ($this->pagina->querySelectorAll('form') as $formulario) {
            $encontrados = array_filter($campos, fn ($nome) => $formulario->querySelector("[name=\"$nome\"]"));
            if (count($encontrados) === count($campos)) {
                return $formulario;
            }
        }
        Assert::fail("Não há um formulário com os campos " . implode(', ', $campos) . " em {$this->endereco}");
    }

    private function valorAtual(Element $campo): string
    {
        if ($campo->localName === 'textarea') {
            return $campo->textContent;
        }
        if ($campo->localName === 'select') {
            $opcao = $campo->querySelector('option[selected]') ?? $campo->querySelector('option');
            return $opcao ? $this->valorDaOpcao($opcao) : '';
        }
        return $campo->getAttribute('value') ?? '';
    }

    private function opcoes(Element $select): array
    {
        return array_map($this->valorDaOpcao(...), iterator_to_array($select->querySelectorAll('option')));
    }

    private function valorDaOpcao(Element $opcao): string
    {
        return $opcao->getAttribute('value') ?? trim($opcao->textContent);
    }

    private function limpar(string $texto): string
    {
        return trim(preg_replace('/\s+/u', ' ', $texto));
    }
}
