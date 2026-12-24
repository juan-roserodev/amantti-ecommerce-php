<?php
require_once '../Suministros/verificar_admin.php';
require '../Suministros/conexion.php';

$titulo = 'Nuevo usuario';
$seccion = 'usuarios';
require '../Views/Administrador/partes/encabezado.php';
?>

    <main class="pagina formulario container">
        <div class="titulo">
            <h1>Nuevo usuario</h1>
        </div>

        <div class="marco">
            <form action="../CRUD/insertar_usuarios.php" method="POST">
                <?= campo_token() ?>
                <div class="row">
                    <!-- Columna izquierda -->
                    <div class="col-12 col-md-6">
                        <div class="mb-4 col-12">
                            <label for="Nombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" name="nombres" id="Nombres" placeholder="Nombres" value="<?= e($_GET['nombres'] ?? '') ?>" required>
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" name="apellidos" id="Apellidos" placeholder="Apellidos" value="<?= e($_GET['apellidos'] ?? '') ?>" required>
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Correo" class="form-label">Correo</label>
                            <input type="email" class="form-control" name="correo" id="Correo" placeholder="Correo" value="<?= e($_GET['correo'] ?? '') ?>" required>
                        </div>
                    </div>
                    <!-- Columna derecha -->
                    <div class="col-12 col-md-6">
                        <div class="mb-4 col-12 position-relative">
                            <label for="Contraseña" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" name="contraseña" id="Contraseña" placeholder="Contraseña" required>
                            <i class="fa fa-eye-slash password-toggle" id="togglePassword"></i>
                        </div>
                        <div class="mb-4 col-12">
                            <label for="Rol" class="form-label">Rol</label>
                            <select id="Rol" class="form-select" name="rol" required>
                                <option selected disabled>Seleccionar Rol</option>
                                <?php
                                $sql = $conexion->query("SELECT * FROM roles WHERE id IN (1,2)");
                                while ($resultado = $sql->fetch_assoc()) {
                                    $selected = (isset($_GET['rol']) && $_GET['rol'] == $resultado['id']) ? 'selected' : '';
                                    echo "<option value='" . (int) $resultado['id'] . "' $selected>" . e($resultado['rol']) . "</option>";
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
                                    $selected = (isset($_GET['estado']) && $_GET['estado'] == $resultado['id']) ? 'selected' : '';
                                    echo "<option value='" . (int) $resultado['id'] . "' $selected>" . e($resultado['valor']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="boton">Guardar</button>
                        <a class="boton claro" href="../Views/Administrador/crud_usuarios.php">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </main>

<?php ob_start(); ?>
    <script src="../Js/eye.js"></script>
    <script>
        <?php
        if (isset($_GET['error']) && $_GET['error'] === "existente") {
        ?>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Este correo ya pertenece a una cuenta.',
            });
        <?php
        }
        ?>
    </script>
    <script>
        <?php if (isset($_GET['error']) && $_GET['error'] === "contraseña_invalida") { ?>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'La contraseña debe tener al menos 8 caracteres y contener al menos una letra mayúscula, una letra minúscula y un número.',
            });
        <?php } ?>
    </script>
<?php $scripts = ob_get_clean(); require '../Views/Administrador/partes/pie.php'; ?>
