<?php
require_once '../../Suministros/verificar_admin.php';
require '../../Suministros/conexion.php';
require '../../Suministros/desactivar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    desactivar($conexion, 'proveedores');
}

$titulo = 'Proveedores';
$seccion = 'proveedores';
require 'partes/encabezado.php';
?>

    <main class="pagina container-xxl">
        <div class="titulo">
            <h1>Proveedores</h1>
            <a class="boton" href="../../Formularios/create_proveedores.php">Nuevo proveedor</a>
        </div>

        <div class="marco">
            <table id="table_responsive" class="table display" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th scope="col">N.º</th>
                                            <th scope="col">Nombre</th>
                                            <th scope="col">Dirección</th>
                                            <th scope="col">Teléfono</th>
                                            <th scope="col">Producto</th>
                                            <th scope="col">Estado</th>
                                            <th scope="col">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // PHP: Consulta y procesamiento de datos
                                        $sql = $conexion->query(
                                            "SELECT proveedores.id, proveedores.nombre, proveedores.direccion, proveedores.telefono, 
            proveedores.producto ,parametros.valor AS estado
            FROM proveedores
            INNER JOIN parametros ON proveedores.estado = parametros.id"
                                        );
                                        while ($resultado = $sql->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td class="numero"><?= e($resultado['id']) ?></td>
                                                <td><?= e($resultado['nombre']) ?></td>
                                                <td><?= e($resultado['direccion']) ?></td>
                                                <td><?= e($resultado['telefono']) ?></td>
                                                <td><?= e($resultado['producto']) ?></td>
                                                <td><span class="estado <?= e($resultado['estado']) ?>"><?= e($resultado['estado']) ?></span></td>
                                                <td>
                                <div class="acciones">
                                                        <a class="accion" href="../../Formularios/update_proveedores.php?id=<?= (int) $resultado['id'] ?>" aria-label="Editar <?= e($resultado['nombre']) ?>"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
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
