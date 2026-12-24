<?php
require_once '../../Suministros/verificar_admin.php';
require '../../Suministros/conexion.php';
require '../../Suministros/pedidos.php';

const POCAS_UNIDADES = 10;

// Lo que quien administra necesita ver al entrar: cuánto se vendió, qué se acaba y qué se pide más.
$ventas = $conexion->query('SELECT COUNT(*) AS pedidos, COALESCE(SUM(total), 0) AS total FROM factura')->fetch_assoc();

$ultimas = $conexion->query(
    "SELECT f.id, f.fecha, f.total, CONCAT(u.nombres, ' ', u.apellidos) AS cliente
     FROM factura f
     INNER JOIN usuarios u ON u.id = f.usuario_id
     ORDER BY f.fecha DESC, f.id DESC
     LIMIT 5"
)->fetch_all(MYSQLI_ASSOC);

$por_reponer = $conexion->query(
    'SELECT p.id, p.nombre, p.imagen, p.cantidad, c.color
     FROM productos p
     INNER JOIN categorias c ON c.id = p.categoria
     WHERE p.estado = 1 AND p.cantidad <= ' . POCAS_UNIDADES . '
     ORDER BY p.cantidad, p.nombre
     LIMIT 6'
)->fetch_all(MYSQLI_ASSOC);

$mas_pedidos = $conexion->query(
    'SELECT p.nombre, c.color, SUM(d.cantidad) AS unidades
     FROM detalle_facturas d
     INNER JOIN productos p ON p.id = d.producto_id
     INNER JOIN categorias c ON c.id = p.categoria
     GROUP BY p.id, p.nombre, c.color
     ORDER BY unidades DESC, p.nombre
     LIMIT 5'
)->fetch_all(MYSQLI_ASSOC);
$tope = max(1, (int) ($mas_pedidos[0]['unidades'] ?? 1));

$titulo = 'Inicio';
require 'partes/encabezado.php';
?>

    <main class="pagina">
        <div class="titulo">
            <h1>Hola, <?= e($_SESSION['nombre']) ?></h1>
            <p><?= (int) $ventas['pedidos'] ?> pedidos por <?= precio($ventas['total']) ?></p>
        </div>

        <div class="inicio">
            <section class="marco" aria-labelledby="reponer">
                <h2 id="reponer">Por reponer</h2>
                <p>Quedan <?= POCAS_UNIDADES ?> unidades o menos.</p>
                <ul class="reponer">
                    <?php foreach ($por_reponer as $producto) : ?>
                        <li>
                            <a href="../../Formularios/update_productos.php?id=<?= (int) $producto['id'] ?>">
                                <span class="foto" style="<?= tono($producto['color']) ?>"><img src="<?= ruta('Img/' . e($producto['imagen'])) ?>" alt=""></span>
                                <span><?= e($producto['nombre']) ?></span>
                                <strong><?= (int) $producto['cantidad'] ?></strong>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="marco" aria-labelledby="ultimas">
                <h2 id="ultimas">Últimos pedidos</h2>
                <table class="lista">
                    <?php foreach ($ultimas as $factura) : ?>
                        <tr>
                            <th scope="row"><?= e($factura['cliente']) ?><small><?= fecha_larga($factura['fecha']) ?></small></th>
                            <td><?= precio($factura['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <a href="crud_facturas.php">Ver todas las facturas</a>
            </section>

            <section class="marco" aria-labelledby="pedidos">
                <h2 id="pedidos">Lo que más se pide</h2>
                <ul class="barras">
                    <?php foreach ($mas_pedidos as $producto) : ?>
                        <li style="<?= tono($producto['color']) ?>">
                            <span><?= e($producto['nombre']) ?></span>
                            <span class="barras__barra" style="width: <?= round(100 * $producto['unidades'] / $tope) ?>%"><?= (int) $producto['unidades'] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p>Unidades vendidas de cada producto.</p>
            </section>
        </div>
    </main>

<?php require 'partes/pie.php'; ?>
