<?php
require_once '../../Suministros/verificar_admin.php';
require '../../Suministros/conexion.php';

$titulo = 'Roles';
$seccion = 'roles';
require 'partes/encabezado.php';
?>

    <main class="pagina container-xxl">
        <div class="titulo">
            <h1>Roles</h1>
        </div>

        <div class="marco">
            <table id="table_responsive" class="table display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Rol</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = $conexion->query(
                        "SELECT id, rol FROM roles"
                    );
                    while ($resultado = $sql->fetch_assoc()) {
                    ?>
                        <tr>
                            <td class="numero"><?= e($resultado['id']) ?></td>
                            <td><?= e($resultado['rol']) ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

<?php require 'partes/pie.php'; ?>
