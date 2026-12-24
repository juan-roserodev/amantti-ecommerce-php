<?php
require_once '../Suministros/verificar_admin.php';
require '../Suministros/conexion.php';

$titulo = 'Editar estado';
$seccion = 'estados';
require '../Views/Administrador/partes/encabezado.php';
?>

    <main class="pagina formulario container">
        <div class="titulo">
            <h1>Editar estado</h1>
        </div>

        <div class="marco">
            <form action="../CRUD/editar_parametros.php" method="POST">
                <?= campo_token() ?>
                <?php
                // Consulta preparada: el id se recibe como entero y nunca se concatena en el SQL
                $id = (int) ($_REQUEST['id'] ?? 0);
                $stmt = $conexion->prepare("SELECT * FROM parametros WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $row = $resultado->fetch_assoc();
                ?>
                <input type="Hidden" class="form-control" name="id" value="<?= e($row['id']) ?>">
                <div class="mb-4 col-12">
                    <label for="Valor" class="form-label">Valor</label>
                    <input type="text" class="form-control" name="valor" id="Valor" placeholder="Valor" required value="<?= e($row['valor']) ?>">
                </div>
                <div class="mt-4">
                    <button type="submit" class="boton">Guardar</button>
                        <a class="boton claro" href="../Views/Administrador/crud_estados.php">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

<?php require '../Views/Administrador/partes/pie.php'; ?>
