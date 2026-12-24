<?php
require_once '../../Suministros/verificar_admin.php';
require '../../Suministros/conexion.php';
require '../../Suministros/desactivar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    desactivar($conexion, 'categorias');
}

$titulo = 'Categorías';
$seccion = 'categorias';
require 'partes/encabezado.php';
?>

    <main class="pagina">
        <div class="titulo">
            <h1>Categorías</h1>
            <a class="boton" href="../../Formularios/create_categorias.php">Nueva categoría</a>
        </div>

        <div class="marco">
            <table id="table_responsive" class="table display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Tono en la tienda</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = $conexion->query(
                        "SELECT categorias.id, categorias.nombre, categorias.color, parametros.valor AS estado
                        FROM categorias
                        INNER JOIN parametros ON categorias.estado = parametros.id"
                    );
                    while ($resultado = $sql->fetch_assoc()) {
                    ?>
                        <tr>
                            <td class="numero"><?= e($resultado['id']) ?></td>
                            <td><?= e($resultado['nombre']) ?></td>
                            <td><span class="muestra" style="<?= tono($resultado['color']) ?>"></span><?= e($resultado['color']) ?></td>
                            <td><span class="estado <?= e($resultado['estado']) ?>"><?= e($resultado['estado']) ?></span></td>
                            <td>
                                <div class="acciones">
                                    <a class="accion" href="../../Formularios/update_categorias.php?id=<?= (int) $resultado['id'] ?>" aria-label="Editar <?= e($resultado['nombre']) ?>">Editar</a>
                                    <button type="button" class="accion desactivar <?= $resultado['estado'] === 'inactivo' ? 'inactivo' : '' ?>" data-id="<?= (int) $resultado['id'] ?>" data-nombre="<?= e($resultado['nombre']) ?>" aria-label="Desactivar <?= e($resultado['nombre']) ?>">Desactivar</button>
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
