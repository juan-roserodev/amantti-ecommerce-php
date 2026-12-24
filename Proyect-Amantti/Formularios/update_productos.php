<?php
require_once '../Suministros/verificar_admin.php';
require '../Suministros/conexion.php';

$titulo = 'Editar producto';
$seccion = 'productos';
require '../Views/Administrador/partes/encabezado.php';
?>

    <main class="pagina formulario container">
        <div class="titulo">
            <h1>Editar producto</h1>
        </div>

        <div class="marco">
            <form action="../CRUD/editar_productos.php" method="POST" enctype="multipart/form-data">
                <?= campo_token() ?>
                <?php
                // Consulta preparada: el id se recibe como entero y nunca se concatena en el SQL
                $id = (int) ($_REQUEST['id'] ?? 0);
                $stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $row = $resultado->fetch_assoc();
                ?>
                <input type="hidden" class="form-control" name="id" value="<?= e($row['id']) ?>">
                <div class="row">
                    <!-- Columna izquierda -->
                    <div class="col-12 col-md-6">
                        <div class="mb-4">
                            <label for="Nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" id="Nombre" placeholder="Nombre" required value="<?= e($row['nombre']) ?>">
                        </div>
                        <div class="mb-4">
                            <label for="Descripcion" class="form-label">Descripción</label>
                            <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="descripcion" required value="<?= e($row['descripcion']) ?>">
                        </div>
                        <div class="mb-4">
                            <label for="Precio" class="form-label">Precio</label>
                            <input type="number" class="form-control" name="precio" id="precio" placeholder="precio" required value="<?= e($row['precio']) ?>">
                        </div>
                        <div class="mb-4">
                            <label for="Cantidad" class="form-label">Cantidad</label>
                            <input type="number" class="form-control" name="cantidad" id="cantidad" placeholder="cantidad" required value="<?= e($row['cantidad']) ?>">
                        </div>
                    </div>
                    <!-- Columna derecha -->
                    <div class="col-12 col-md-6">
                        <div class="mb-4">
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
                            <label for="Categoria" class="form-label">Categoría</label>
                            <select id="Categoria" class="form-select" name="categoria" required>
                                <?php
                                // Asumiendo que las categorías están en una tabla llamada 'categorias'
                                $sqlCategorias = $conexion->query("SELECT * FROM categorias");
                                while ($resultadoCategoria = $sqlCategorias->fetch_assoc()) {
                                    $selected = ($resultadoCategoria['id'] == $row['categoria']) ? "selected" : "";
                                    echo "<option $selected value='" . (int) $resultadoCategoria['id'] . "'>" . e($resultadoCategoria['nombre']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="Proveedor" class="form-label">Proveedor</label>
                            <select id="Proveedor" class="form-select" name="proveedor" required>
                                <?php
                                // Asumiendo que los proveedores están en una tabla llamada 'proveedores'
                                $sqlProveedores = $conexion->query("SELECT * FROM proveedores");
                                while ($resultadoProveedor = $sqlProveedores->fetch_assoc()) {
                                    $selected = ($resultadoProveedor['id'] == $row['proveedor']) ? "selected" : "";
                                    echo "<option $selected value='" . (int) $resultadoProveedor['id'] . "'>" . e($resultadoProveedor['nombre']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mb-4">
                        <label for="Imagen" class="form-label">Imagen</label>
                        <!-- Input para cargar una nueva imagen -->
                        <input type="file" class="form-control mb-3 mx-auto" name="imagen" id="Imagen" accept="image/*" onchange="previewImage(event)">
                        <small class="form-text text-muted">Si deseas cambiar la imagen, selecciona un nuevo archivo.</small>
                        <!-- Mostrar la imagen actual si existe -->
                        <div class="mt-3">
                            <?php if (!empty($row['imagen'])): ?>
                                <img id="image-display" src="../Img/<?= e($row['imagen']) ?>" alt="Imagen actual" class="img-thumbnail" width="150" height="150">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <button type="submit" class="boton">Guardar</button>
                    <a class="boton claro" href="../Views/Administrador/crud_productos.php">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

<?php ob_start(); ?>
    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const imageDisplay = document.getElementById('image-display');
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Reemplazar la fuente de la imagen actual con la nueva imagen
                    imageDisplay.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
<?php $scripts = ob_get_clean(); require '../Views/Administrador/partes/pie.php'; ?>
