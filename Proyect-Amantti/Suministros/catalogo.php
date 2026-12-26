<?php
// Lo que la tienda necesita leer de los productos.

/** Combinaciones que van bien juntas: el nombre y los productos (por su id). */
const LOOKS = [
    'Para todos los días' => [10, 2, 11],
    'Para salir de noche' => [15, 5, 1],
    'Piel pareja' => [4, 7, 9],
    'Cara completa' => [7, 10, 14, 2],
    'Sombras y rubor' => [15, 14],
    'Solo ojos' => [11, 5],
    'Lo básico' => [2, 6],
];

/** Categorías activas con sus productos activos, listas para pintar. */
function catalogo(mysqli $conexion): array
{
    $filas = $conexion->query(
        'SELECT c.id AS categoria_id, c.nombre AS categoria, c.color,
                p.id, p.nombre, p.descripcion, p.precio, p.imagen, p.cantidad
         FROM categorias c
         INNER JOIN productos p ON p.categoria = c.id
         WHERE c.estado = 1 AND p.estado = 1
         ORDER BY c.id, p.id'
    )->fetch_all(MYSQLI_ASSOC);

    $categorias = [];
    foreach ($filas as $fila) {
        $categorias[$fila['categoria_id']] ??= [
            'id' => (int) $fila['categoria_id'],
            'nombre' => $fila['categoria'],
            'color' => $fila['color'],
            'productos' => [],
        ];
        $categorias[$fila['categoria_id']]['productos'][] = $fila;
    }

    return $categorias;
}

/** Los mismos productos como los usa el navegador: id => datos. */
function productos_para_bolsa(array $categorias): array
{
    $productos = [];
    foreach ($categorias as $categoria) {
        foreach ($categoria['productos'] as $producto) {
            $productos[$producto['id']] = [
                'nombre' => $producto['nombre'],
                'precio' => (int) $producto['precio'],
                'imagen' => ruta('Img/' . $producto['imagen']),
                'cantidad' => (int) $producto['cantidad'],
                'alto' => alto_de_foto($producto['imagen']),
            ];
        }
    }

    return $productos;
}

/**
 * Qué tan alta se pinta una foto, de 0 a 100, para que todas se vean de un tamaño parecido:
 * un delineador es angosto y alto; una caja de polvos, ancha y bajita.
 */
function alto_de_foto(string $imagen): int
{
    $tamano = @getimagesize(__DIR__ . '/../Img/' . basename($imagen));
    $proporcion = $tamano ? $tamano[0] / $tamano[1] : 1;

    return (int) round(max(50, min(100, 84 / sqrt($proporcion))));
}

/** Los productos que más se han pedido, contados en las facturas. */
function mas_pedidos(mysqli $conexion, int $cuantos): array
{
    $consulta = $conexion->prepare(
        'SELECT p.id
         FROM detalle_facturas d
         INNER JOIN productos p ON p.id = d.producto_id
         INNER JOIN categorias c ON c.id = p.categoria
         WHERE p.estado = 1 AND c.estado = 1 AND p.cantidad > 0
         GROUP BY p.id
         ORDER BY SUM(d.cantidad) DESC, p.id DESC
         LIMIT ?'
    );
    $consulta->bind_param('i', $cuantos);
    $consulta->execute();

    return array_column($consulta->get_result()->fetch_all(MYSQLI_ASSOC), 'id');
}

/** Los looks que se pueden armar hoy, con la cuenta hecha: si un producto se agota, su look no sale. */
function looks(array $productos): array
{
    $looks = [];
    foreach (LOOKS as $nombre => $ids) {
        $suyos = array_filter(array_intersect_key($productos, array_flip($ids)), fn ($producto) => $producto['cantidad'] > 0);
        if (count($suyos) === count($ids)) {
            $looks[] = ['nombre' => $nombre, 'productos' => $ids, 'total' => array_sum(array_column($suyos, 'precio'))];
        }
    }

    return $looks;
}
