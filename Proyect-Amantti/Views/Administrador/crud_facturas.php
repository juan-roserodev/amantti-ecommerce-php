<?php
require_once '../../Suministros/verificar_admin.php';
require '../../Suministros/conexion.php';
require '../../Suministros/pedidos.php';

$titulo = 'Facturas';
$seccion = 'facturas';
require 'partes/encabezado.php';
?>

    <main class="pagina">
        <div class="titulo">
            <h1>Facturas</h1>
        </div>

        <div class="marco">
            <table id="table_responsive" data-orden="0,desc" class="table display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Cliente</th>
                        <th scope="col">Productos</th>
                        <th scope="col">Forma de pago</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = $conexion->query(
                        "SELECT f.id, f.fecha, f.total, f.metodo_pago, CONCAT(u.nombres, ' ', u.apellidos) AS cliente, e.valor AS estado,
                        GROUP_CONCAT(CONCAT(d.cantidad, ' × ', p.nombre) ORDER BY d.id SEPARATOR ', ') AS productos
                        FROM factura f
                        INNER JOIN usuarios u ON u.id = f.usuario_id
                        INNER JOIN parametros e ON e.id = f.estado
                        INNER JOIN detalle_facturas d ON d.factura_id = f.id
                        INNER JOIN productos p ON p.id = d.producto_id
                        GROUP BY f.id, f.fecha, f.total, f.metodo_pago, cliente, e.valor
                        ORDER BY f.fecha DESC, f.id DESC"
                    );

                    while ($resultado = $sql->fetch_assoc()) {
                    ?>
                        <tr>
                            <td class="numero"><?= (int) $resultado['id'] ?></td>
                            <td data-order="<?= e($resultado['fecha']) ?>"><?= fecha_larga($resultado['fecha']) ?></td>
                            <td><?= e($resultado['cliente']) ?></td>
                            <td><?= e($resultado['productos']) ?></td>
                            <td><?= e($resultado['metodo_pago']) ?></td>
                            <td><span class="estado activo"><?= e($resultado['estado']) ?></span></td>
                            <td class="numero" data-order="<?= (int) $resultado['total'] ?>"><?= precio($resultado['total']) ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

<?php require 'partes/pie.php'; ?>
