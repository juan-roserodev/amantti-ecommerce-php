<?php
require_once '../../Suministros/verificar_admin.php';
require '../../Suministros/conexion.php';
require '../../Suministros/desactivar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    desactivar($conexion, 'productos');
}

$titulo = 'Productos';
$seccion = 'productos';
require 'partes/encabezado.php';
?>

    <main class="pagina container-xxl">
        <div class="titulo">
            <h1>Productos</h1>
            <a class="boton" href="../../Formularios/create_productos.php">Nuevo producto</a>
        </div>

        <div class="marco">
            <table id="table_responsive" class="table display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Descripción</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Imagen</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Categoría</th>
                        <th scope="col">Proveedor</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = $conexion->query(
                        "SELECT productos.id, productos.nombre, productos.precio, productos.cantidad, productos.imagen, 
                        categorias.nombre AS categoria, proveedores.nombre AS proveedor, parametros.valor AS estado, productos.descripcion
                        FROM productos
                        INNER JOIN categorias ON productos.categoria = categorias.id
                        INNER JOIN proveedores ON productos.proveedor = proveedores.id
                        INNER JOIN parametros ON productos.estado = parametros.id"
                    );

                    while ($resultado = $sql->fetch_assoc()) {
                    ?>
                        <tr>
                            <td class="numero"><?= e($resultado['id']) ?></td>
                            <td><?= e($resultado['nombre']) ?></td>
                            <td class="detalle"><?= e($resultado['descripcion']) ?></td>
                            <td class="numero"><?= "$" . number_format($resultado['precio'], 0, ',', '.') ?></td>
                            <td><img class="miniatura" src="../../Img/<?= e($resultado['imagen']) ?>" alt=""></td>
                            <td><?= e($resultado['cantidad']) ?></td>
                            <td><?= e($resultado['categoria']) ?></td>
                            <td><?= e($resultado['proveedor']) ?></td>
                            <td><span class="estado <?= e($resultado['estado']) ?>"><?= e($resultado['estado']) ?></span></td>
                            <td>
                                <div class="acciones">
                                    <a class="accion" href="../../Formularios/update_productos.php?id=<?= (int) $resultado['id'] ?>" aria-label="Editar <?= e($resultado['nombre']) ?>"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                                    <button type="button" class="accion desactivar <?= $resultado['estado'] === 'inactivo' ? 'inactivo' : '' ?>" data-id="<?= (int) $resultado['id'] ?>" data-nombre="<?= e($resultado['nombre']) ?>" aria-label="Desactivar <?= e($resultado['nombre']) ?>"><i class="fa-solid fa-ban" aria-hidden="true"></i></button>
                                </div>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

<?php require 'partes/pie.php'; ?>
