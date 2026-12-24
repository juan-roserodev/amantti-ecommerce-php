<?php
require_once '../Suministros/verificar_admin.php';
require '../Suministros/conexion.php';

$titulo = 'Editar proveedor';
$seccion = 'proveedores';
require '../Views/Administrador/partes/encabezado.php';
?>

    <main class="pagina formulario container">
        <div class="titulo">
            <h1>Editar proveedor</h1>
        </div>

        <div class="marco">
            <form action="../CRUD/editar_proveedores.php" method="POST">
                <?= campo_token() ?>
                <?php
                // Consulta preparada: el id se recibe como entero y nunca se concatena en el SQL
                $id = (int) ($_REQUEST['id'] ?? 0);
                $stmt = $conexion->prepare("SELECT * FROM proveedores WHERE id = ?");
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
                            <label for="Nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" id="Nombre" placeholder="Nombre" required value="<?= e($row['nombre']) ?>">
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" name="direccion" id="Direccion" placeholder="Dirección" required value="<?= e($row['direccion']) ?>">
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" name="telefono" id="Telefono" placeholder="Teléfono" required value="<?= e($row['telefono']) ?>">
                        </div>
                    </div>
                    <!-- Columna derecha -->
                    <div class="col-12 col-md-6">
                        <div class="mb-4 col-12">
                            <label for="Producto" class="form-label">Producto</label>
                            <input type="text" class="form-control" name="producto" id="Producto" placeholder="Producto" required value="<?= e($row['producto']) ?>">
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
                        <a class="boton claro" href="../Views/Administrador/crud_proveedores.php">Cancelar</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

<?php require '../Views/Administrador/partes/pie.php'; ?>
