<?php
require_once '../Suministros/ayudas.php';
require_once '../Suministros/conexion.php';
require_once '../Suministros/catalogo.php';

$errores = [
    'existente' => 'Ese correo ya tiene una cuenta. Entra con él o usa otro.',
    'contraseña_invalida' => 'La contraseña no cumple. Necesita 8 caracteres o más, con mayúscula, minúscula y número.',
];
$error = $errores[$_GET['error'] ?? ''] ?? null;

$titulo = 'Crear cuenta | Amantti';
$catalogo = catalogo($conexion);
require 'Cliente/partes/encabezado.php';
?>

    <main class="acceso hoja" id="contenido">
        <?php require 'Cliente/partes/paleta.php'; ?>
        <div class="acceso__formulario">
            <h1>Crea tu cuenta</h1>
            <?php if ($error) : ?>
                <p class="error" role="alert"><?= e($error) ?></p>
            <?php endif; ?>
            <form action="../Suministros/registro_usuarios.php" method="POST">
                <div class="campo">
                    <label for="nombres">Nombres</label>
                    <input type="text" name="nombres" id="nombres" autocomplete="given-name" value="<?= e($_GET['nombres'] ?? '') ?>" required>
                </div>
                <div class="campo">
                    <label for="apellidos">Apellidos</label>
                    <input type="text" name="apellidos" id="apellidos" autocomplete="family-name" value="<?= e($_GET['apellidos'] ?? '') ?>" required>
                </div>
                <div class="campo">
                    <label for="correo">Correo</label>
                    <input type="email" name="correo" id="correo" autocomplete="email" value="<?= e($_GET['correo'] ?? '') ?>" required>
                </div>
                <div class="campo">
                    <label for="clave">Contraseña</label>
                    <div class="campo__clave">
                        <input type="password" name="contraseña" id="clave" autocomplete="new-password" aria-describedby="ayuda-clave" minlength="8" required>
                        <button class="campo__ver" type="button" data-ver="clave" aria-pressed="false">Ver</button>
                    </div>
                    <small id="ayuda-clave">8 caracteres o más, con mayúscula, minúscula y número.</small>
                </div>
                <button class="boton boton--rojo" type="submit">Crear cuenta</button>
            </form>
            <p>¿Ya tienes una? <a href="login.php">Entra aquí</a></p>
        </div>
    </main>

<?php $scripts = '<script src="' . ruta('Js/clave.js') . '"></script>'; require 'Cliente/partes/pie.php'; ?>
