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

/** Lo que hace el botón «Agregar al carrito»: sin sesión, lleva a iniciarla. */
function accion_agregar(array $producto): string
{
    if (!isset($_SESSION['id_usuario'])) {
        return "window.location.href='" . ruta('Views/login.php') . "'";
    }

    // json_encode arma cada dato como un valor de JavaScript válido, aunque traiga comillas.
    $datos = [$producto['nombre'], (int) $producto['precio'], $producto['imagen'], $producto['descripcion'], (int) $producto['cantidad']];

    return 'agregarAlCarrito(' . implode(', ', array_map(fn ($dato) => json_encode($dato, JSON_UNESCAPED_UNICODE), $datos)) . ')';
}
