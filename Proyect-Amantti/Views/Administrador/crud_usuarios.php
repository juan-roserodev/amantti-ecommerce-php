<?php
require_once '../../Suministros/verificar_admin.php';
require '../../Suministros/conexion.php';
require '../../Suministros/desactivar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    desactivar($conexion, 'usuarios');
}

$titulo = 'Usuarios';
$seccion = 'usuarios';
require 'partes/encabezado.php';
?>

    <main class="pagina container-xxl">
        <div class="titulo">
            <h1>Usuarios</h1>
            <a class="boton" href="../../Formularios/create_usuarios.php">Nuevo usuario</a>
        </div>

        <div class="marco">
            <table id="table_responsive" class="table display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Nombres</th>
                        <th scope="col">Apellidos</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Rol</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = $conexion->query(
                        "SELECT usuarios.id, usuarios.nombres, usuarios.apellidos, usuarios.correo, roles.rol AS rol, parametros.valor AS estado
                        FROM usuarios
                        INNER JOIN roles ON usuarios.rol_id = roles.id
                        INNER JOIN parametros ON usuarios.estado = parametros.id"
                    );
                    while ($resultado = $sql->fetch_assoc()) {
                    ?>
                        <tr>
                            <td class="numero"><?= e($resultado['id']) ?></td>
                            <td><?= e($resultado['nombres']) ?></td>
                            <td><?= e($resultado['apellidos']) ?></td>
                            <td><?= e($resultado['correo']) ?></td>
                            <td><?= e($resultado['rol']) ?></td>
                            <td><span class="estado <?= e($resultado['estado']) ?>"><?= e($resultado['estado']) ?></span></td>
                            <td>
                                <div class="acciones">
                                    <a class="accion" href="../../Formularios/update_usuarios.php?id=<?= (int) $resultado['id'] ?>" aria-label="Editar <?= e($resultado['nombres']) ?>"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                                    <button type="button" class="accion desactivar <?= $resultado['estado'] === 'inactivo' ? 'inactivo' : '' ?>" data-id="<?= (int) $resultado['id'] ?>" data-nombre="<?= e($resultado['nombres']) ?>" aria-label="Desactivar <?= e($resultado['nombres']) ?>"><i class="fa-solid fa-ban" aria-hidden="true"></i></button>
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
