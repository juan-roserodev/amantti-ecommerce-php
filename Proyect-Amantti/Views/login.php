<?php
require '../Suministros/proceso_login.php';
require_once '../Suministros/catalogo.php';

$titulo = 'Entrar | Amantti';
$catalogo = catalogo($conexion);
$volver = in_array($_GET['volver'] ?? '', ['carrito', 'pedidos'], true) ? '?volver=' . $_GET['volver'] : '';
require 'Cliente/partes/encabezado.php';
?>

    <main class="acceso hoja" id="contenido">
        <?php require 'Cliente/partes/paleta.php'; ?>
        <div class="acceso__formulario">
            <h1>Entrar</h1>
            <?php if ($login_error) : ?>
                <p class="error" role="alert"><?= e($login_error) ?></p>
            <?php elseif (($_GET['added'] ?? '') === 'true') : ?>
                <p class="bien" role="status">Tu cuenta quedó lista. Entra con el correo y la contraseña que escogiste.</p>
            <?php endif; ?>
            <form action="<?= e($volver) ?>" method="POST">
                <div class="campo">
                    <label for="correo">Correo</label>
                    <input type="email" name="correo" id="correo" autocomplete="email" value="<?= e($_POST['correo'] ?? '') ?>" required>
                </div>
                <div class="campo">
                    <label for="clave">Contraseña</label>
                    <div class="campo__clave">
                        <input type="password" name="contraseña" id="clave" autocomplete="current-password" required>
                        <button class="campo__ver" type="button" data-ver="clave" aria-pressed="false">Ver</button>
                    </div>
                </div>
                <button class="boton boton--rojo" type="submit" name="logueo">Entrar</button>
            </form>
            <p>¿Primera vez? <a href="register.php">Crea tu cuenta</a></p>
        </div>
    </main>

<?php $scripts = '<script src="' . ruta('Js/clave.js') . '"></script>'; require 'Cliente/partes/pie.php'; ?>
