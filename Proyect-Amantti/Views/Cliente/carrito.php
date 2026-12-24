<?php
require_once '../../Suministros/ayudas.php';
require_once '../../Suministros/conexion.php';
require_once '../../Suministros/catalogo.php';
require_once '../../Suministros/pedidos.php';

$titulo = 'Tu pedido | Amantti';
$catalogo = catalogo($conexion);
require 'partes/encabezado.php';
?>

    <main class="hoja" id="contenido">
        <form class="pedido" id="pedido" data-envio="<?= ruta('Suministros/crear_pedido.php') ?>">
            <?= campo_token() ?>
            <div>
                <h1 tabindex="-1">Tu pedido</h1>
                <ul class="pedido__lista" data-lista-bolsa></ul>
            </div>

            <div class="pedido__resumen">
                <fieldset class="pagos">
                    <legend>¿Cómo quieres pagar?</legend>
                    <?php foreach (METODOS_DE_PAGO as $i => $metodo) : ?>
                        <label><input type="radio" name="metodo" value="<?= e($metodo) ?>" <?= $i === 0 ? 'checked' : '' ?>> <?= e($metodo) ?></label>
                    <?php endforeach; ?>
                </fieldset>
                <p class="bolsa__total"><span>Total</span> <strong data-total>$0</strong></p>
                <p class="error" data-error role="alert" hidden></p>
                <?php if ($sesion) : ?>
                    <button class="boton boton--rojo" type="submit" data-confirmar>Confirmar el pedido</button>
                <?php else : ?>
                    <a class="boton boton--rojo" data-confirmar href="<?= ruta('Views/login.php') ?>?volver=carrito">Entrar para confirmar</a>
                    <p>Tu bolsa te espera: al entrar vuelves a esta página.</p>
                <?php endif; ?>
            </div>
        </form>

        <section class="recibo" id="recibo" hidden>
            <h1 tabindex="-1">Pedido <span data-numero></span> recibido</h1>
            <p>Quedó guardado con tu cuenta y ya lo ve quien administra la tienda. Como es una tienda de práctica, no se cobra ni se envía.</p>
            <a class="boton" href="<?= ruta('Views/Cliente/pedidos.php') ?>">Ver mis pedidos</a>
            <a class="boton boton--rojo" href="<?= ruta('Views/Cliente/index.php') ?>">Volver a la tienda</a>
        </section>
    </main>

<?php $scripts = '<script src="' . ruta('Js/pedido.js') . '"></script>'; require 'partes/pie.php'; ?>
