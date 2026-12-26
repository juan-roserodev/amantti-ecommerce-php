<?php
/*
 * Saca una copia de la tienda que funciona sin PHP ni base de datos, para poder verla en GitHub Pages.
 * Con el proyecto corriendo y los datos de amantti.sql recién cargados:
 *
 *     php demo/exportar.php http://localhost/amantti-ecommerce-php carpeta-de-salida
 */
[, $sitio, $salida] = $argv + [1 => 'http://localhost/amantti-ecommerce-php', 2 => 'copia'];
$sitio = rtrim($sitio, '/');
$raiz = parse_url($sitio, PHP_URL_PATH) . '/Proyect-Amantti/';
$proyecto = dirname(__DIR__) . '/Proyect-Amantti/';

// Lo que muestran WhatsApp y LinkedIn cuando alguien comparte el enlace. La imagen debe ir con la dirección completa.
$compartir = <<<HTML
<meta property="og:type" content="website">
    <meta property="og:title" content="Amantti, tienda de maquillaje en PHP y MySQL">
    <meta property="og:description" content="Demostración: di con cuánto cuentas, arma tu cosmetiquera y haz un pedido de prueba.">
    <meta property="og:url" content="https://juan-roserodev.github.io/amantti/">
    <meta property="og:image" content="https://juan-roserodev.github.io/amantti/compartir.png">
    <meta name="twitter:card" content="summary_large_image">
HTML;

/** Cambia un texto y se queja si no estaba: así un cambio en la tienda no deja la copia mal hecha en silencio. */
function cambiar(string $pagina, string $buscar, string $poner): string
{
    if (!str_contains($pagina, $buscar)) {
        fwrite(STDERR, "No encontré en la página: $buscar" . PHP_EOL);
        exit(1);
    }

    return str_replace($buscar, $poner, $pagina);
}

function sacar(string $pagina): string
{
    global $sitio, $raiz, $compartir;
    $html = file_get_contents("$sitio/Proyect-Amantti/$pagina");

    // Las direcciones absolutas pasan a relativas, también las del JSON de los productos (con \/).
    $html = str_replace(
        ["{$raiz}Views/Cliente/index.php", "{$raiz}Views/Cliente/catalogo.php", "{$raiz}Views/Cliente/carrito.php"],
        ['./', 'catalogo.html', 'pedido.html'],
        $html,
    );
    $html = str_replace([$raiz, str_replace('/', '\/', $raiz)], '', $html);

    $html = cambiar($html, '<a href="Views/login.php">Entrar</a>', '');
    $html = cambiar($html, '<meta name="theme-color"', '<meta name="robots" content="noindex">' . "\n    $compartir\n    " . '<meta name="theme-color"');
    $html = cambiar($html, '<header class="barra">', '<aside class="demostracion" aria-label="Aviso">Es una demostración: nada se cobra ni se envía. <a href="/">Volver al portafolio</a></aside>' . PHP_EOL . '    <header class="barra">');
    $html = cambiar($html, 'los pedidos se guardan, pero no se cobran ni se envían', 'nada se cobra ni se envía');

    return cambiar($html, '</body>', '    <script src="Js/demo.js"></script>' . PHP_EOL . '</body>');
}

function copiar(string $desde, string $hasta): void
{
    @mkdir($hasta, 0777, true);
    foreach (array_diff(scandir($desde), ['.', '..']) as $archivo) {
        copy("$desde/$archivo", "$hasta/$archivo");
    }
}

foreach (['Css', 'Fuentes', 'Img'] as $carpeta) {
    copiar($proyecto . $carpeta, "$salida/$carpeta");
}
unlink("$salida/Css/panel.css");
@mkdir("$salida/Js");
foreach (['bolsa.js', 'cosmetiquera.js', 'catalogo.js', 'pedido.js'] as $archivo) {
    copy($proyecto . "Js/$archivo", "$salida/Js/$archivo");
}
copy(__DIR__ . '/demo.js', "$salida/Js/demo.js");
copy(__DIR__ . '/compartir.png', "$salida/compartir.png");

file_put_contents("$salida/index.html", sacar('Views/Cliente/index.php'));
file_put_contents("$salida/catalogo.html", sacar('Views/Cliente/catalogo.php'));

$pedido = sacar('Views/Cliente/carrito.php');
$pedido = preg_replace('/<a class="boton" data-confirmar.*?<\/p>/s', '<button class="boton" type="submit" data-confirmar>Confirmar el pedido</button>', $pedido, -1, $botones);
$pedido = preg_replace('/<p>Quedó guardado con tu cuenta.*?<\/p>/s', '<p>Con el servidor, aquí queda guardado, se descuenta del inventario y lo ve quien administra la tienda.</p>', $pedido, -1, $textos);
$pedido = preg_replace('/\s*<a class="boton boton--linea" href="Views\/Cliente\/pedidos.php">.*?<\/a>/s', '', $pedido, -1, $enlaces);
$pedido = preg_replace('/name="token" value="[0-9a-f]+"/', 'name="token" value=""', $pedido);
if ([$botones, $textos, $enlaces] !== [1, 1, 1]) {
    fwrite(STDERR, 'La página del pedido cambió: revisa este archivo.' . PHP_EOL);
    exit(1);
}
file_put_contents("$salida/pedido.html", $pedido);

echo "Copia lista en $salida", PHP_EOL;
