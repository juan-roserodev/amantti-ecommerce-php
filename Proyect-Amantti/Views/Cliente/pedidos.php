<?php
require_once '../../Suministros/ayudas.php';
require_once '../../Suministros/conexion.php';
require_once '../../Suministros/catalogo.php';
require_once '../../Suministros/pedidos.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: ' . ruta('Views/login.php') . '?volver=pedidos');
    exit;
}

$titulo = 'Mis pedidos | Amantti';
$catalogo = catalogo($conexion);
$pedidos = pedidos_de($conexion, (int) $_SESSION['id_usuario']);
require 'partes/encabezado.php';
?>

    <main class="hoja pedidos" id="contenido">
        <h1>Mis pedidos</h1>
        <p class="pedidos__cuenta">Estás como <?= e($_SESSION['nombre'] ?? $_SESSION['correo']) ?>. <a href="<?= ruta('Suministros/logout.php') ?>">Cerrar sesión</a></p>
        <?php if (!$pedidos) : ?>
            <p class="bolsa__vacia">Todavía no has hecho ninguno. <a href="<?= ruta('Views/Cliente/index.php') ?>">Ir a la tienda</a></p>
        <?php endif; ?>
        <div class="pedidos__lista">
            <?php foreach ($pedidos as $pedido) : ?>
                <article>
                    <div class="pedidos__cabeza">
                        <h2>Pedido <?= (int) $pedido['id'] ?></h2>
                        <p><?= fecha_larga($pedido['fecha']) ?>, <?= e(mb_strtolower($pedido['metodo_pago']) === 'pse' ? 'PSE' : mb_strtolower($pedido['metodo_pago'])) ?></p>
                    </div>
                    <table>
                        <?php foreach ($pedido['productos'] as $producto) : ?>
                            <tr>
                                <td><?= (int) $producto['cantidad'] ?> × <?= e($producto['nombre']) ?></td>
                                <td><?= precio($producto['cantidad'] * $producto['precio']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td><strong>Total</strong></td>
                            <td><strong><?= precio($pedido['total']) ?></strong></td>
                        </tr>
                    </table>
                </article>
            <?php endforeach; ?>
        </div>
    </main>

<?php require 'partes/pie.php'; ?>
