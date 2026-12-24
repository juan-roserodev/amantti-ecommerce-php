<?php
require_once '../Suministros/verificar_admin.php';
require '../Suministros/conexion.php';

$titulo = 'Nuevo proveedor';
$seccion = 'proveedores';
require '../Views/Administrador/partes/encabezado.php';
?>

    <main class="pagina formulario container">
        <div class="titulo">
            <h1>Nuevo proveedor</h1>
        </div>

        <div class="marco">
            <form action="../CRUD/insertar_proveedores.php" method="POST">
                <?= campo_token() ?>
                <div class="row">
                    <!-- Columna izquierda -->
                    <div class="col-12 col-md-6">
                        <div class="mb-4 col-12">
                            <label for="Nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" id="Nombre" placeholder="Nombre" required>
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" name="direccion" id="Direccion" placeholder="Dirección" required>
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" name="telefono" id="Telefono" placeholder="Teléfono" required>
                        </div>
                    </div>
                    <!-- Columna derecha -->
                    <div class="col-12 col-md-6">
                        <div class="mb-4 col-12">
                            <label for="Producto" class="form-label">Producto</label>
                            <input type="text" class="form-control" name="producto" id="Producto" placeholder="Producto" required>
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Estado" class="form-label">Estado</label>
                            <select id="Estado" class="form-select" name="estado" required>
                                <option selected disabled>Seleccionar Estado</option>
                                <?php
                                $sql = $conexion->query("SELECT * FROM parametros WHERE id IN (1)");
                                while ($resultado = $sql->fetch_assoc()) {
                                    echo "<option value='" . (int) $resultado['id'] . "'>" . e($resultado['valor']) . "</option>";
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
