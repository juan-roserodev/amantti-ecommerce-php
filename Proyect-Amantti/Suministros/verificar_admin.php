<?php
// Control de acceso del panel. Se incluye al comienzo de cada página, formulario y operación
// del administrador, así que el permiso siempre se revisa en el servidor.
require_once __DIR__ . '/ayudas.php';

const ROL_ADMINISTRADOR = 1;

if (!isset($_SESSION['id_usuario'])) {
    header('Location: ' . ruta('Views/login.php'));
    exit;
}

if ((int) ($_SESSION['rol_id'] ?? 0) !== ROL_ADMINISTRADOR) {
    negar_acceso('Tu cuenta no tiene permiso para abrir el panel.');
}

// Todo lo que cambia datos llega por POST y debe traer el token de la sesión.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !token_valido()) {
    negar_acceso('El formulario venció. Vuelve a abrirlo e inténtalo de nuevo.');
}

/** Responde 403 con una explicación y detiene la página. */
function negar_acceso(string $motivo): never
{
    http_response_code(403);
    require __DIR__ . '/../Views/sin_permiso.php';
    exit;
}
