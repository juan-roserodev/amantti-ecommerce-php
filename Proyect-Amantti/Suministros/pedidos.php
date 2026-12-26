<?php
// Guardar y leer pedidos. Un pedido es una fila en factura y una en detalle_facturas por producto.

const METODOS_DE_PAGO = ['Pago contra entrega', 'PSE'];
const ESTADO_COMPRADO = 4;

/** Un problema que se le puede contar al cliente tal cual ("ya no queda"), no una falla del sistema. */
class PedidoRechazado extends RuntimeException
{
}

/**
 * Guarda el pedido y descuenta las existencias. Devuelve el número del pedido.
 *
 * Del navegador solo se acepta qué productos y cuántos ({id: cantidad}); el precio se lee de la base de datos.
 * Todo va en una transacción: si un producto ya no alcanza, no queda guardado nada a medias.
 */
function crear_pedido(mysqli $conexion, int $usuario, array $cantidades, string $metodo): int
{
    if (!in_array($metodo, METODOS_DE_PAGO, true)) {
        throw new PedidoRechazado('Escoge una forma de pago.');
    }
    if ($cantidades === [] || count($cantidades) > 50) {
        throw new PedidoRechazado('Tu cosmetiquera está vacía.');
    }
    ksort($cantidades); // siempre en el mismo orden, para que dos pedidos a la vez no se bloqueen entre sí

    $conexion->begin_transaction();
    try {
        // FOR UPDATE aparta la fila: nadie más puede vender esas unidades mientras se guarda este pedido.
        $leer = $conexion->prepare('SELECT nombre, precio, cantidad, estado FROM productos WHERE id = ? FOR UPDATE');
        $renglones = [];
        $total = 0;

        foreach ($cantidades as $id => $cuantos) {
            $id = (int) $id;
            $cuantos = (int) $cuantos;
            $leer->bind_param('i', $id);
            $leer->execute();
            $producto = $leer->get_result()->fetch_assoc();

            if (!$producto || (int) $producto['estado'] !== 1 || $cuantos < 1) {
                throw new PedidoRechazado('Uno de los productos ya no está disponible. Recarga la página para ver tu cosmetiquera al día.');
            }
            if ($cuantos > (int) $producto['cantidad']) {
                throw new PedidoRechazado("De {$producto['nombre']} quedan {$producto['cantidad']}. Ajusta la cantidad e inténtalo otra vez.");
            }

            $renglones[] = [$id, $cuantos, (int) $producto['precio']];
            $total += $cuantos * (int) $producto['precio'];
        }

        $estado = ESTADO_COMPRADO;
        $factura = $conexion->prepare('INSERT INTO factura (fecha, usuario_id, total, estado, metodo_pago) VALUES (NOW(), ?, ?, ?, ?)');
        $factura->bind_param('iiis', $usuario, $total, $estado, $metodo);
        $factura->execute();
        $numero = $conexion->insert_id;

        $detalle = $conexion->prepare('INSERT INTO detalle_facturas (factura_id, producto_id, cantidad, precio) VALUES (?, ?, ?, ?)');
        $descontar = $conexion->prepare('UPDATE productos SET cantidad = cantidad - ? WHERE id = ?');
        foreach ($renglones as [$id, $cuantos, $precio]) {
            $detalle->bind_param('iiii', $numero, $id, $cuantos, $precio);
            $detalle->execute();
            $descontar->bind_param('ii', $cuantos, $id);
            $descontar->execute();
        }

        $conexion->commit();

        return $numero;
    } catch (Throwable $error) {
        $conexion->rollback();
        throw $error;
    }
}

/** Los pedidos de un cliente, del más nuevo al más viejo, con sus productos. */
function pedidos_de(mysqli $conexion, int $usuario): array
{
    $consulta = $conexion->prepare(
        'SELECT f.id, f.fecha, f.total, f.metodo_pago, p.nombre, d.cantidad, d.precio
         FROM factura f
         INNER JOIN detalle_facturas d ON d.factura_id = f.id
         INNER JOIN productos p ON p.id = d.producto_id
         WHERE f.usuario_id = ?
         ORDER BY f.fecha DESC, f.id DESC, d.id'
    );
    $consulta->bind_param('i', $usuario);
    $consulta->execute();

    $pedidos = [];
    foreach ($consulta->get_result() as $fila) {
        $pedidos[$fila['id']] ??= [...array_intersect_key($fila, array_flip(['id', 'fecha', 'total', 'metodo_pago'])), 'productos' => []];
        $pedidos[$fila['id']]['productos'][] = ['nombre' => $fila['nombre'], 'cantidad' => (int) $fila['cantidad'], 'precio' => (int) $fila['precio']];
    }

    return array_values($pedidos);
}

/** "2026-12-23 12:10:00" -> "23 de diciembre de 2026". */
function fecha_larga(string $fecha): string
{
    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $dia = new DateTimeImmutable($fecha);

    return $dia->format('j') . ' de ' . $meses[(int) $dia->format('n') - 1] . ' de ' . $dia->format('Y');
}
