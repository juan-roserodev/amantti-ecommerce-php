<?php
// Recibe el pedido desde la página de la bolsa y responde en JSON.
require_once 'ayudas.php';
require_once 'conexion.php';
require_once 'pedidos.php';

/** Responde y termina. */
function responder(int $codigo, array $datos): never
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(405, ['mensaje' => 'Esta dirección solo recibe pedidos.']);
}
if (!isset($_SESSION['id_usuario'])) {
    responder(401, ['mensaje' => 'Entra con tu cuenta para hacer el pedido.']);
}
if (!token_valido()) {
    responder(403, ['mensaje' => 'La página venció. Recárgala e inténtalo otra vez.']);
}

$cantidades = json_decode($_POST['productos'] ?? '', true);

try {
    $numero = crear_pedido($conexion, (int) $_SESSION['id_usuario'], is_array($cantidades) ? $cantidades : [], $_POST['metodo'] ?? '');
    responder(201, ['numero' => $numero]);
} catch (PedidoRechazado $motivo) {
    responder(409, ['mensaje' => $motivo->getMessage()]);
}
