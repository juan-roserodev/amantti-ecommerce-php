<?php
/*
 * Hace pedidos de verdad y revisa lo que queda en la base de datos.
 * Necesita el proyecto corriendo con los datos de amantti.sql, recién cargados:
 *
 *     php pruebas/pedidos.php http://localhost/amantti-ecommerce-php
 */
require __DIR__ . '/sitio.php';
require __DIR__ . '/../Proyect-Amantti/Suministros/conexion.php';

function existencias(int $id): int
{
    global $conexion;

    return (int) $conexion->query("SELECT cantidad FROM productos WHERE id = $id")->fetch_row()[0];
}

function facturas(): int
{
    global $conexion;

    return (int) $conexion->query('SELECT COUNT(*) FROM factura')->fetch_row()[0];
}

/** El token viaja en un campo oculto de la página del pedido. */
function token_de(string $galleta): string
{
    preg_match('/name="token" value="([0-9a-f]+)"/', pedir('Views/Cliente/carrito.php', $galleta)[1], $hallado);

    return $hallado[1] ?? '';
}

function hacer_pedido(string $galleta, array $productos, string $metodo = 'PSE', ?string $token = null): array
{
    [$codigo, $contenido] = pedir('Suministros/crear_pedido.php', $galleta, [
        'token' => $token ?? token_de($galleta),
        'metodo' => $metodo,
        'productos' => json_encode($productos),
    ]);

    return [$codigo, json_decode($contenido, true)];
}

$cliente = entrar('cliente@amantti.com', 'Cliente12345');
$antes = facturas();

revisar('sin entrar no se puede pedir', hacer_pedido('', [1 => 1])[0] === 401);
revisar('sin el token de la sesión tampoco', hacer_pedido($cliente, [1 => 1], token: 'inventado')[0] === 403);
revisar('una bolsa vacía no crea factura', hacer_pedido($cliente, [])[0] === 409);
revisar('un producto que no existe no crea factura', hacer_pedido($cliente, [999 => 1])[0] === 409);
revisar('una cantidad negativa no crea factura', hacer_pedido($cliente, [1 => -3])[0] === 409);
revisar('una forma de pago inventada no crea factura', hacer_pedido($cliente, [1 => 1], 'Trueque')[0] === 409);

// La base Chanel (3) tiene 5 unidades. El labial (1) sí alcanza, pero el pedido va completo o no va.
$labiales = existencias(1);
[$codigo, $respuesta] = hacer_pedido($cliente, [1 => 1, 3 => 6]);
revisar('si un producto no alcanza, responde 409 y dice cuál', $codigo === 409 && str_contains($respuesta['mensaje'], 'Base Chanel'));
revisar('y no se descuenta nada de los demás', existencias(1) === $labiales && existencias(3) === 5);
revisar('hasta aquí no se guardó ninguna factura', facturas() === $antes);

[$codigo, $respuesta] = hacer_pedido($cliente, [1 => 2, 6 => 3]);
$numero = (int) ($respuesta['numero'] ?? 0);
$factura = $conexion->query("SELECT * FROM factura WHERE id = $numero")->fetch_assoc();
$detalle = $conexion->query("SELECT SUM(cantidad * precio) FROM detalle_facturas WHERE factura_id = $numero")->fetch_row()[0];
revisar('un pedido bueno responde 201 con su número', $codigo === 201 && $numero > 0);
revisar('el total sale de los precios de la base de datos', (float) $factura['total'] === 130000.0 && (float) $detalle === 130000.0);
revisar('se descuentan las unidades vendidas', existencias(1) === $labiales - 2);
revisar('el cliente lo ve en sus pedidos', str_contains(pedir('Views/Cliente/pedidos.php', $cliente)[1], "Pedido $numero"));

$admin = entrar('admin@amantti.com', 'Admin12345');
revisar('y el administrador lo ve en las facturas', str_contains(pedir('Views/Administrador/crud_facturas.php', $admin)[1], '2 × Labial Maybelline, 3 × Delineador Samy'));
revisar('sin entrar, «mis pedidos» lleva a iniciar sesión', pedir('Views/Cliente/pedidos.php')[0] === 302);

terminar();
