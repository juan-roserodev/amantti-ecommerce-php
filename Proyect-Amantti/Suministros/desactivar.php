<?php
/**
 * Pasa un registro de activo a inactivo y responde en JSON.
 * No se borra nada: las facturas que lo usan siguen teniendo de dónde leer.
 */
function desactivar(mysqli $conexion, string $tabla): never
{
    // El nombre de una tabla no puede ir como parámetro de la consulta: solo se aceptan estas.
    if (!in_array($tabla, ['productos', 'categorias', 'proveedores', 'usuarios'], true)) {
        throw new InvalidArgumentException("Tabla no permitida: $tabla");
    }

    $id = (int) ($_POST['id'] ?? 0);
    $consulta = $conexion->prepare("UPDATE $tabla SET estado = 2 WHERE id = ? AND estado = 1");
    $consulta->bind_param('i', $id);
    $consulta->execute();
    $cambio = $consulta->affected_rows === 1;

    http_response_code($cambio ? 200 : 409);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $cambio,
        'message' => $cambio ? 'Registro desactivado' : 'Ese registro ya estaba inactivo',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
