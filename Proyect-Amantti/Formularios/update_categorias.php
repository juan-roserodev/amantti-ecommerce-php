<?php
require_once '../Suministros/verificar_admin.php';
require '../Suministros/conexion.php';

$titulo = 'Editar categoría';
$seccion = 'categorias';
require '../Views/Administrador/partes/encabezado.php';
?>

    <main class="pagina formulario">
        <div class="titulo">
            <h1>Editar categoría</h1>
        </div>

        <div class="marco">
            <form action="../CRUD/editar_categorias.php" method="POST">
                <?= campo_token() ?>
                <?php
                // Consulta preparada: el id se recibe como entero y nunca se concatena en el SQL
                $id = (int) ($_REQUEST['id'] ?? 0);
                $stmt = $conexion->prepare("SELECT * FROM categorias WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $row = $resultado->fetch_assoc();
                ?>
                <input type="Hidden" class="form-control" name="id" value="<?= e($row['id']) ?>">
                <div class="mb-4 col-12">
                    <label for="Nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" id="Nombre" placeholder="Nombre" required value="<?= e($row['nombre']) ?>">
                </div>
                <div class="mb-4 col-12">
                    <label for="Color" class="form-label">Tono en la tienda</label>
                    <input type="color" class="form-control form-control-color" name="color" id="Color" value="<?= e(color_valido($row['color']) ? $row['color'] : '#7c4df0') ?>" required>
                    <div class="form-text">Con este color se pintan su casilla en la paleta y su franja del catálogo.</div>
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
                <div class="mt-4">
                    <button type="submit" class="boton">Guardar</button>
                        <a class="boton claro" href="../Views/Administrador/crud_categorias.php">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

<?php require '../Views/Administrador/partes/pie.php'; ?>
