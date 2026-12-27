<?php
// Abre as mesmas telas do antes/ no PHP 7.4 e no 8.4 e mostra o que cada um respondeu.
// Não grava nada: o único cadastro enviado é um que o próprio sistema não consegue salvar.

const VERSOES = ['PHP 7.4' => 'http://antes', 'PHP 8.4' => 'http://antes-php84'];

function abrir(string $endereco, string $cookie = '', ?array $formulario = null): array
{
    $curl = curl_init($endereco);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_COOKIE => $cookie,
    ]);
    if ($formulario !== null) {
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($formulario));
    }
    $resposta = curl_exec($curl);
    if ($resposta === false) {
        fwrite(STDERR, "Não consegui abrir $endereco: " . curl_error($curl) . "\n");
        exit(1);
    }
    $inicioDoCorpo = curl_getinfo($curl, CURLINFO_HEADER_SIZE);

    return [
        'cabecalhos' => substr($resposta, 0, $inicioDoCorpo),
        'corpo' => substr($resposta, $inicioDoCorpo),
        'destino' => basename((string) curl_getinfo($curl, CURLINFO_REDIRECT_URL)),
    ];
}

function mensagensDoPhp(string $corpo): string
{
    $texto = html_entity_decode(strip_tags($corpo));
    preg_match_all('/^\s*(?:Warning|Fatal error|Deprecated):.*$/m', $texto, $achadas);

    return implode("\n", array_map(fn ($linha) => preg_replace('/\s+/', ' ', trim($linha)), $achadas[0]));
}

function mostrar(string $titulo, callable $verificar): void
{
    echo "\n$titulo\n" . str_repeat('-', mb_strlen($titulo)) . "\n";
    foreach (VERSOES as $versao => $servidor) {
        echo "$versao: " . str_replace("\n", "\n         ", $verificar($servidor)) . "\n";
    }
}

function lista(string $servidor, string $busca): string
{
    $pagina = abrir("$servidor/ordens.php?busca=" . urlencode($busca), $GLOBALS['cookies'][$servidor]);
    $quantidade = substr_count($pagina['corpo'], 'ordem_ver.php?id=');

    return "$quantidade ordens; " . (mensagensDoPhp($pagina['corpo']) ?: 'nenhum erro na tela');
}

$cookies = [];
$entradas = [];
foreach (VERSOES as $servidor) {
    preg_match('/PHPSESSID=[^;]+/', abrir("$servidor/login.php")['cabecalhos'], $antesDoLogin);
    $cookies[$servidor] = $antesDoLogin[0];
    $entradas[$servidor] = abrir("$servidor/login.php", $cookies[$servidor], ['usuario' => "' OR 1 = 1 -- ", 'senha' => 'qualquer']);
}

echo "O QUE MUDA DO PHP 7.4 PARA O 8.4\n";

mostrar('Lista de ordens, sem busca', fn ($s) => lista($s, ''));
mostrar('Busca de ordens por "celular"', fn ($s) => lista($s, 'celular'));

mostrar('Formulário de novo cliente', function ($s) use ($cookies) {
    $corpo = abrir("$s/cliente_form.php", $cookies[$s])['corpo'];
    return substr_count($corpo, 'type="text"') . ' campos; ' . (mensagensDoPhp($corpo) ?: 'nenhum erro na tela');
});

mostrar('Cliente sem nenhuma ordem', function ($s) use ($cookies) {
    preg_match_all('/cliente_ver\.php\?id=\d+/', abrir("$s/clientes.php", $cookies[$s])['corpo'], $links);
    foreach ($links[0] as $link) {
        $corpo = abrir("$s/$link", $cookies[$s])['corpo'];
        if (!str_contains($corpo, 'ordem_ver.php')) {
            return mensagensDoPhp($corpo) ?: 'nenhum erro na tela';
        }
    }
    return 'todos os clientes têm ordens; não foi possível testar';
});

mostrar("Busca de cliente com apóstrofo (D'Ávila)", function ($s) use ($cookies) {
    return mensagensDoPhp(abrir("$s/clientes.php?busca=" . urlencode("D'Ávila"), $cookies[$s])['corpo']) ?: 'nenhum erro na tela';
});

mostrar('Página de uma ordem', function ($s) use ($cookies) {
    preg_match('/ordem_ver\.php\?id=\d+/', abrir("$s/index.php", $cookies[$s])['corpo'], $link);
    if (!$link) {
        return 'não há ordem em aberto; não foi possível testar';
    }
    $corpo = abrir("$s/$link[0]", $cookies[$s])['corpo'];
    return (str_contains($corpo, 'Mudar status') ? 'página completa; ' : 'página incompleta; ') . (mensagensDoPhp($corpo) ?: 'nenhum erro na tela');
});

echo "\n\nO QUE JÁ É FALHA NAS DUAS VERSÕES\n";

mostrar('Entrar sem saber a senha (SQL injection)', fn ($s) => $entradas[$s]['destino'] === 'index.php' ? 'entrou' : 'não entrou');

mostrar('ID da sessão depois do login', fn ($s) => str_contains($entradas[$s]['cabecalhos'], 'PHPSESSID') ? 'mudou' : 'continua o mesmo');

mostrar('Código digitado na busca de clientes (XSS)', function ($s) use ($cookies) {
    $codigo = '"><script>alert(1)</script>';
    $corpo = abrir("$s/clientes.php?busca=" . urlencode($codigo), $cookies[$s])['corpo'];
    return str_contains($corpo, $codigo) ? 'vai para a página e seria executado' : 'foi neutralizado';
});

mostrar('Proteção CSRF na mudança de status', function ($s) {
    preg_match('/ordem_ver\.php\?id=\d+/', abrir("$s/index.php", $GLOBALS['cookies'][$s])['corpo'], $link);
    if (!$link) {
        return 'não há ordem em aberto; não foi possível testar';
    }
    $corpo = abrir("$s/$link[0]", $GLOBALS['cookies'][$s])['corpo'];
    return str_contains($corpo, 'type="hidden"') ? 'há um campo oculto' : 'o formulário não tem nenhum código de proteção';
});

mostrar("Cadastrar cliente com apóstrofo no nome", function ($s) use ($cookies) {
    $contar = fn () => substr_count(abrir("$s/clientes.php", $cookies[$s])['corpo'], 'cliente_ver.php?id=');
    $antes = $contar();
    $resposta = abrir("$s/cliente_form.php", $cookies[$s], ['nome' => "Teste D'Ávila", 'telefone' => '', 'email' => '', 'endereco' => '']);
    $salvou = $contar() > $antes ? 'salvou' : 'não salvou';
    return $resposta['destino'] === 'clientes.php' ? "$salvou, mas voltou para a lista como se desse certo" : "$salvou; " . mensagensDoPhp($resposta['corpo']);
});
