<?php
// Lo que comparten las pruebas: abrir páginas del sitio como lo haría un navegador.
$sitio = rtrim($argv[1] ?? 'http://localhost/amantti-ecommerce-php', '/') . '/Proyect-Amantti/';

/** Pide una página y devuelve [código, contenido, galleta de sesión]. */
function pedir(string $pagina, string $galleta = '', ?array $datos = null): array
{
    global $sitio;
    $opciones = ['ignore_errors' => true, 'follow_location' => 0, 'header' => "Cookie: $galleta\r\n"];
    if ($datos !== null) {
        $opciones['method'] = 'POST';
        $opciones['header'] .= "Content-Type: application/x-www-form-urlencoded\r\n";
        $opciones['content'] = http_build_query($datos);
    }
    $contenido = file_get_contents($sitio . $pagina, false, stream_context_create(['http' => $opciones]));
    $cabeceras = implode("\n", $http_response_header);
    preg_match('/^HTTP\S* (\d+)/', $cabeceras, $codigo);
    preg_match_all('/Set-Cookie: (PHPSESSID=[^;]+)/i', $cabeceras, $galletas);

    return [(int) $codigo[1], $contenido, end($galletas[1]) ?: $galleta];
}

function entrar(string $correo, string $clave): string
{
    [, , $galleta] = pedir('Views/login.php');

    return pedir('Views/login.php', $galleta, ['correo' => $correo, 'contraseña' => $clave, 'logueo' => ''])[2];
}

$fallas = 0;
function revisar(string $que, bool $bien): void
{
    global $fallas;
    $fallas += $bien ? 0 : 1;
    echo $bien ? '  bien   ' : '  FALLA  ', $que, PHP_EOL;
}

/** Dice cómo terminó todo; con fallas devuelve 1 para que GitHub Actions marque el cambio en rojo. */
function terminar(): never
{
    global $fallas;
    echo PHP_EOL, $fallas ? "$fallas fallas" : 'Todo bien', PHP_EOL;
    exit($fallas ? 1 : 0);
}
