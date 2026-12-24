<?php
// Lo que la tienda necesita leer de los productos.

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

/** Los mismos productos como los usa la bolsa en el navegador: id => datos. */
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
                'color' => color_valido($categoria['color']) ? $categoria['color'] : '#7c4df0',
            ];
        }
    }

    return $productos;
}
