<?php
require_once '../Suministros/verificar_admin.php';
require '../Suministros/conexion.php';

$titulo = 'Nueva categoría';
$seccion = 'categorias';
require '../Views/Administrador/partes/encabezado.php';
?>

    <main class="pagina formulario">
        <div class="titulo">
            <h1>Nueva categoría</h1>
        </div>

        <div class="marco">
            <form action="../CRUD/insertar_categorias.php" method="POST">
                <?= campo_token() ?>
                <div class="mb-4 col-12">
                    <label for="Nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" id="Nombre" placeholder="Nombre" required>
                </div>
                <div class="mb-4 col-12">
                    <label for="Color" class="form-label">Tono en la tienda</label>
                    <input type="color" class="form-control form-control-color" name="color" id="Color" value="#7c4df0" required>
                    <div class="form-text">Con este color se pintan su casilla en la paleta y su franja del catálogo.</div>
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
                <div class="mt-4">
                    <button type="submit" class="boton">Guardar</button>
                        <a class="boton claro" href="../Views/Administrador/crud_categorias.php">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

<?php require '../Views/Administrador/partes/pie.php'; ?>
