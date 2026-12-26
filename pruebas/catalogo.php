<?php
/*
 * Revisa que lo que la tienda recomienda sea cierto: las cuentas de los looks y los más pedidos.
 * Necesita la base de datos con los datos de amantti.sql, recién cargados:
 *
 *     php pruebas/catalogo.php http://localhost/amantti-ecommerce-php
 */
require __DIR__ . '/sitio.php';
$_SERVER['SCRIPT_NAME'] = '/Proyect-Amantti/pruebas.php'; // para que ruta() funcione sin servidor
require __DIR__ . '/../Proyect-Amantti/Suministros/ayudas.php';
require __DIR__ . '/../Proyect-Amantti/Suministros/conexion.php';
require __DIR__ . '/../Proyect-Amantti/Suministros/catalogo.php';

/** Los looks que saldrían ahora mismo, por nombre. */
function looks_de_hoy(): array
{
    global $conexion;

    return array_column(looks(productos_para_bolsa(catalogo($conexion))), null, 'nombre');
}

/** Lo que dice la base de datos, preguntado de otra manera. */
function suma(array $ids): int
{
    global $conexion;

    return (int) $conexion->query('SELECT SUM(precio) FROM productos WHERE id IN (' . implode(',', $ids) . ')')->fetch_row()[0];
}

$looks = looks_de_hoy();
revisar('salen todos los looks', count($looks) === count(LOOKS));
revisar('el total de cada look es la suma de sus productos', array_filter($looks, fn ($look) => $look['total'] !== suma($look['productos'])) === []);

// Todo se prueba dentro de una transacción que se deshace: la base de datos queda como estaba.
$conexion->begin_transaction();
$conexion->query('UPDATE productos SET cantidad = 0 WHERE id = 15');
revisar('si un producto se agota, sus looks no salen', array_diff(array_keys($looks), array_keys(looks_de_hoy())) === [1 => 'Para salir de noche', 4 => 'Sombras y rubor']);
$conexion->query('UPDATE categorias SET estado = 2 WHERE id = 3');
revisar('y si se desactiva una categoría, los de ella tampoco', !isset(looks_de_hoy()['Lo básico'], looks_de_hoy()['Solo ojos']));
$conexion->rollback();

$conexion->begin_transaction();
$conexion->query('INSERT INTO detalle_facturas (factura_id, producto_id, cantidad, precio) VALUES (1, 13, 99, 30000)');
revisar('el más pedido sale de las facturas', (int) mas_pedidos($conexion, 1)[0] === 13);
$conexion->query('UPDATE productos SET estado = 2 WHERE id = 13');
revisar('pero no si ya no se vende', !in_array(13, mas_pedidos($conexion, 4), false));
$conexion->rollback();

revisar('un delineador se pinta más alto que una caja de polvos', alto_de_foto('delineador-samy.webp') > alto_de_foto('polvos-trendy.webp'));

foreach (['index', 'catalogo', 'carrito'] as $pagina) {
    revisar("la página $pagina abre", pedir("Views/Cliente/$pagina.php")[0] === 200);
}
revisar('el enlace viejo del catálogo lleva al nuevo', pedir('Views/Cliente/categorias.php')[0] === 301);

terminar();
