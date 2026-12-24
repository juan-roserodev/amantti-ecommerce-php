<?php
// Ayudas que comparten todas las páginas del proyecto.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Escapa un dato antes de imprimirlo, para que nadie pueda meter etiquetas o scripts en la página (XSS). */
function e(mixed $dato): string
{
    return htmlspecialchars((string) $dato, ENT_QUOTES, 'UTF-8');
}

/** Dirección de una página del proyecto, sin importar desde qué carpeta se pida. */
function ruta(string $pagina): string
{
    $carpeta = '/Proyect-Amantti/';

    return strstr($_SERVER['SCRIPT_NAME'], $carpeta, true) . $carpeta . $pagina;
}

/** Token secreto de la sesión: demuestra que el formulario salió de esta página y no de otra (CSRF). */
function token(): string
{
    $_SESSION['token'] ??= bin2hex(random_bytes(32));

    return $_SESSION['token'];
}

/** El campo oculto que lleva el token en cada formulario. */
function campo_token(): string
{
    return '<input type="hidden" name="token" value="' . token() . '">';
}

/** ¿El token que llegó es el de esta sesión? */
function token_valido(): bool
{
    return is_string($_POST['token'] ?? null) && hash_equals(token(), $_POST['token']);
}

/** 50000 -> "$50.000", como se escriben los precios en Colombia. */
function precio(int|float|string $valor): string
{
    return '$' . number_format((float) $valor, 0, ',', '.');
}

/** ¿Es un color escrito como #rrggbb? Se revisa antes de ponerlo en un atributo style. */
function color_valido(mixed $color): bool
{
    return is_string($color) && preg_match('/^#[0-9a-f]{6}$/i', $color) === 1;
}

/** Negro o blanco, el que mejor se lea encima de ese color (fórmula de contraste de WCAG). */
function texto_sobre(string $color): string
{
    $luz = 0;
    foreach ([[1, 0.2126], [3, 0.7152], [5, 0.0722]] as [$desde, $peso]) {
        $canal = hexdec(substr($color, $desde, 2)) / 255;
        $luz += $peso * ($canal <= 0.04045 ? $canal / 12.92 : (($canal + 0.055) / 1.055) ** 2.4);
    }

    return ($luz + 0.05) / 0.05 > 1.05 / ($luz + 0.05) ? '#131016' : '#ffffff';
}

/** El atributo style de una categoría: su tono y el color del texto que va encima. */
function tono(mixed $color): string
{
    $color = color_valido($color) ? $color : '#7c4df0';

    return "--tono: $color; --sobre: " . texto_sobre($color);
}
