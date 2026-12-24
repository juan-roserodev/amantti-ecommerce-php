<?php
require_once '../Suministros/verificar_admin.php';
require '../Suministros/conexion.php';

$titulo = 'Editar usuario';
$seccion = 'usuarios';
require '../Views/Administrador/partes/encabezado.php';
?>

    <main class="pagina formulario container">
        <div class="titulo">
            <h1>Editar usuario</h1>
        </div>

        <div class="marco">
            <form action="../CRUD/editar_usuarios.php" method="POST">
                <?= campo_token() ?>
                <?php
                // Consulta preparada: el id se recibe como entero y nunca se concatena en el SQL
                $id = (int) ($_REQUEST['id'] ?? 0);
                $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $row = $resultado->fetch_assoc();
                ?>
                <input type="Hidden" class="form-control" name="id" value="<?= e($row['id']) ?>">
                <div class="row">
                    <!-- Columna izquierda -->
                    <div class="col-12 col-md-6">
                        <div class="mb-4 col-12">
                            <label for="Nombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" name="nombres" id="Nombres" placeholder="Nombres" required value="<?= e($row['nombres']) ?>">
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" name="apellidos" id="Apellidos" placeholder="Apellidos" required value="<?= e($row['apellidos']) ?>">
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Correo" class="form-label">Correo</label>
                            <input type="email" class="form-control" name="correo" id="Correo" placeholder="Correo" required value="<?= e($row['correo']) ?>">
                        </div>
                    </div>
                    <!-- Columna derecha -->
                    <div class="col-12 col-md-6">
                        <div class="mb-4 col-12">
                            <label for="Rol" class="form-label">Rol</label>
                            <select id="Rol" class="form-select" name="rol" required>
                                <?php
                                $sql_roles = $conexion->query("SELECT id, rol FROM roles WHERE id IN (1, 2)");
                                while ($resultado_roles = $sql_roles->fetch_assoc()) {
                                    $selected = ($resultado_roles['id'] == $row['rol_id']) ? "selected" : "";
                                    echo "<option $selected value='" . (int) $resultado_roles['id'] . "'>" . e($resultado_roles['rol']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Estado" class="form-label">Estado</label>
                            <select id="Estado" class="form-select" name="estado" required>
                                <?php
                                $sql1 = $conexion->query("SELECT * FROM parametros WHERE id IN (1, 2)");
                                while ($resultado1 = $sql1->fetch_assoc()) {
                                    $disabled = ($row['estado'] == 1 && $resultado1['id'] == 2) ? "disabled" : "";
                                    $selected = ($resultado1['id'] == $row['estado']) ? "selected" : "";
                                    echo "<option $selected $disabled value='" . (int) $resultado1['id'] . "'>" . e($resultado1['valor']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <button type="submit" class="boton">Guardar</button>
                        <a class="boton claro" href="../Views/Administrador/crud_usuarios.php">Cancelar</a>
                        </div>
                    </div>
            </form>
        </div>
    </main>

<?php require '../Views/Administrador/partes/pie.php'; ?>
