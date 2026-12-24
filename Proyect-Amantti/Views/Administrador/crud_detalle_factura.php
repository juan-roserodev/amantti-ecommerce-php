<?php
require_once '../../Suministros/verificar_admin.php';
require '../../Suministros/conexion.php';

$titulo = 'Detalle de facturas';
$seccion = 'detalle_factura';
require 'partes/encabezado.php';
?>

    <main class="pagina">
        <div class="titulo">
            <h1>Detalle de facturas</h1>
        </div>

        <div class="marco">
            <table id="table_responsive" data-orden="0,desc" class="table display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">Factura</th>
                        <th scope="col">Producto</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = $conexion->query(
                        "SELECT d.factura_id, d.cantidad, d.precio, p.nombre
                        FROM detalle_facturas d
                        INNER JOIN productos p ON p.id = d.producto_id
                        ORDER BY d.factura_id DESC, d.id"
                    );

                    while ($resultado = $sql->fetch_assoc()) {
                    ?>
                        <tr>
                            <td class="numero"><?= (int) $resultado['factura_id'] ?></td>
                            <td><?= e($resultado['nombre']) ?></td>
                            <td class="numero"><?= (int) $resultado['cantidad'] ?></td>
                            <td class="numero" data-order="<?= (int) $resultado['precio'] ?>"><?= precio($resultado['precio']) ?></td>
                            <td class="numero" data-order="<?= (int) ($resultado['precio'] * $resultado['cantidad']) ?>"><?= precio($resultado['precio'] * $resultado['cantidad']) ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

<?php require 'partes/pie.php'; ?>
