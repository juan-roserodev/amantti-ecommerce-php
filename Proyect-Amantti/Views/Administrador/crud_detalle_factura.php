<?php
require_once '../../Suministros/verificar_admin.php';
require '../../Suministros/conexion.php';

$titulo = 'Detalle de facturas';
$seccion = 'detalle_factura';
require 'partes/encabezado.php';
?>

    <main class="pagina container-xxl">
        <div class="titulo">
            <h1>Detalle de facturas</h1>
        </div>

        <div class="marco">
            <table id="table_responsive" class="table display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Factura</th>
                        <th scope="col">Producto</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Precio</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </main>

<?php require 'partes/pie.php'; ?>
