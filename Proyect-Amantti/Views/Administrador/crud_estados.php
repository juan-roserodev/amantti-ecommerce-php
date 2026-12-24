<?php
require_once '../../Suministros/verificar_admin.php';
require '../../Suministros/conexion.php';

$titulo = 'Estados';
$seccion = 'estados';
require 'partes/encabezado.php';
?>

    <main class="pagina container-xxl">
        <div class="titulo">
            <h1>Estados</h1>
        </div>

        <div class="marco">
            <table id="table_responsive" class="table display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = $conexion->query("SELECT * FROM parametros");

                    while ($resultado = $sql->fetch_assoc()) {
                    ?>
                        <tr>
                            <td class="numero"><?= e($resultado['id']) ?></td>
                            <td><?= e($resultado['valor']) ?></td>
                            <td>
                                <div class="acciones">
                                    <a class="accion" href="../../Formularios/update_parametros.php?id=<?= (int) $resultado['id'] ?>" aria-label="Editar <?= e($resultado['valor']) ?>"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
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
