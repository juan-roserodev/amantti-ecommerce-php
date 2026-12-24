<?php
require_once '../Suministros/verificar_admin.php';
require '../Suministros/conexion.php';

$titulo = 'Nuevo producto';
$seccion = 'productos';
require '../Views/Administrador/partes/encabezado.php';
?>

    <main class="pagina formulario">
        <div class="titulo">
            <h1>Nuevo producto</h1>
        </div>

        <div class="marco">
            <form action="../CRUD/insertar_productos.php" method="POST" enctype="multipart/form-data">
                <?= campo_token() ?>
                <div class="row">
                    <!-- Columna izquierda -->
                    <div class="col-12 col-md-6">
                        <div class="mb-4 col-12">
                            <label for="Nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" id="Nombre" placeholder="Nombre" required>
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Precio" class="form-label">Precio</label>
                            <input type="number" min=1 class="form-control" name="precio" id="Precio" placeholder="Precio" required>
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Cantidad" class="form-label">Cantidad</label>
                            <input type="number" min=1 class="form-control" name="cantidad" id="Cantidad" placeholder="Cantidad" required>
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Imagen" class="form-label">Imagen</label>
                            <input type="file" class="form-control" name="imagen" id="Imagen" accept="image/*" required>
                        </div>
                    </div>
                    <!-- Columna derecha -->
                    <div class="col-12 col-md-6">
                        <div class="mb-4 col-12">
                            <label for="categoria" class="form-label">Categoría</label>
                            <select id="categoria" class="form-select" name="categoria" required>
                                <option selected disabled>Seleccionar Categoría</option>
                                <?php
                                $sql = $conexion->query("SELECT * FROM categorias");
                                while ($resultado = $sql->fetch_assoc()) {
                                    echo "<option value='" . (int) $resultado['id'] . "'>" . e($resultado['nombre']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-4 col-12">
                            <label for="proveedor" class="form-label">Proveedor</label>
                            <select id="proveedor" class="form-select" name="proveedor" required>
                                <option selected disabled>Seleccionar Proveedor</option>
                                <?php
                                $sql = $conexion->query("SELECT * FROM proveedores");
                                while ($resultado = $sql->fetch_assoc()) {
                                    echo "<option value='" . (int) $resultado['id'] . "'>" . e($resultado['nombre']) . ' (' . e($resultado['producto']) . ")</option>";
                                }
                                ?>
                            </select>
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
                        <div class="mb-4 col-12">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Descripción" required></textarea>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="boton">Guardar</button>
                        <a class="boton claro" href="../Views/Administrador/crud_productos.php">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </main>

<?php require '../Views/Administrador/partes/pie.php'; ?>
