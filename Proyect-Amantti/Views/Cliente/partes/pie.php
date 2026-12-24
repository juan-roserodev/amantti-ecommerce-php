    <footer class="pie">
        <p class="pie__marca">Amantti</p>
        <p>Es una tienda de práctica: los pedidos se guardan, pero no se cobran ni se envían. Las fotos de los productos son de sus marcas.</p>
        <p>Hecha por <a href="https://juan-roserodev.github.io/">Juan David Rosero</a>. <a href="https://github.com/juan-roserodev/amantti-ecommerce-php">Ver el código</a></p>
    </footer>

    <!-- La bolsa: un cajón que se abre desde cualquier página de la tienda -->
    <dialog class="bolsa" id="bolsa" aria-labelledby="titulo-bolsa">
        <div class="bolsa__cabeza">
            <h2 id="titulo-bolsa">Tu bolsa</h2>
            <button type="button" class="bolsa__cerrar" data-cerrar-bolsa>Cerrar</button>
        </div>
        <ul class="bolsa__lista" data-lista-bolsa></ul>
        <div class="bolsa__pie">
            <p class="bolsa__total"><span>Total</span> <strong data-total>$0</strong></p>
            <a class="boton boton--rojo" href="<?= ruta('Views/Cliente/carrito.php') ?>" data-ir-a-pagar>Hacer el pedido</a>
        </div>
    </dialog>

    <p class="oculto" role="status" data-aviso></p>
    <script type="application/json" id="productos"><?= json_encode(productos_para_bolsa($catalogo), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR) ?></script>
    <script src="<?= ruta('Js/bolsa.js') ?>"></script>
    <?= $scripts ?? '' ?>
</body>

</html>
