<?php
require_once '../../Suministros/ayudas.php';
require_once '../../Suministros/conexion.php';
require_once '../../Suministros/catalogo.php';

$titulo = 'Catálogo | Amantti';
$catalogo = catalogo($conexion);
$productos = productos_para_bolsa($catalogo);

// Los montos para escoger: tres billetes comunes y todo el catálogo (0 es sin tope).
$topes = [20000 => '20 mil', 50000 => '50 mil', 100000 => '100 mil', 0 => 'Sin tope'];

// Del más barato al más caro: así lo que cabe en el presupuesto queda de primero.
$lista = [];
foreach ($catalogo as $categoria) {
    foreach ($categoria['productos'] as $producto) {
        $lista[] = $producto;
    }
}
usort($lista, fn ($a, $b) => [$a['precio'], $a['id']] <=> [$b['precio'], $b['id']]);

require 'partes/encabezado.php';
?>

    <main id="contenido">
        <!-- Los filtros los maneja Js/catalogo.js; sin JavaScript se ve el catálogo completo -->
        <section class="presupuesto" aria-labelledby="titulo">
            <div>
                <h1 id="titulo">¿Con cuánto cuentas hoy?</h1>
                <fieldset class="montos">
                    <legend class="oculto">Escoge con cuánto cuentas</legend>
                    <?php foreach ($topes as $valor => $nombre) : ?>
                        <label><input type="radio" name="tope" value="<?= $valor ?>" <?= $valor === 0 ? 'checked' : '' ?>><span><?= $nombre ?></span></label>
                    <?php endforeach; ?>
                </fieldset>
            </div>
            <p class="presupuesto__cifra">
                <strong aria-hidden="true"><span data-cifra>Todo</span><small data-mil hidden>mil</small></strong>
                <span data-alcanza role="status">Aquí están los <?= count($lista) ?> productos</span>
            </p>
        </section>

        <div class="catalogo">
            <section class="catalogo__lista" aria-label="Productos">
                <fieldset class="chips">
                    <legend class="oculto">Categoría</legend>
                    <label><input type="radio" name="categoria" value="" checked><span>Todo</span></label>
                    <?php foreach ($catalogo as $categoria) : ?>
                        <label><input type="radio" name="categoria" value="<?= $categoria['id'] ?>"><span><?= e($categoria['nombre']) ?></span></label>
                    <?php endforeach; ?>
                </fieldset>
                <p class="busqueda" data-busqueda hidden>Resultados de «<strong data-buscado></strong>». <button type="button" class="enlace" data-quitar-busqueda>Ver todo</button></p>

                <ul class="productos" data-productos>
                    <?php foreach ($lista as $producto) : ?>
                        <li class="tarjeta" data-id="<?= (int) $producto['id'] ?>" data-precio="<?= (int) $producto['precio'] ?>" data-categoria="<?= (int) $producto['categoria_id'] ?>" data-texto="<?= e(mb_strtolower("{$producto['nombre']} {$producto['categoria']} {$producto['descripcion']}")) ?>">
                            <span class="tarjeta__foto"><img src="<?= $productos[$producto['id']]['imagen'] ?>" alt="" loading="lazy" style="--alto: <?= $productos[$producto['id']]['alto'] ?>"></span>
                            <h2><?= e($producto['nombre']) ?></h2>
                            <p><?= e($producto['descripcion']) ?></p>
                            <div class="tarjeta__pie">
                                <strong class="precio"><?= precio($producto['precio']) ?></strong>
                                <?php if ($producto['cantidad'] > 0 && $producto['cantidad'] <= 5) : ?>
                                    <small>Quedan <?= (int) $producto['cantidad'] ?></small>
                                <?php endif; ?>
                                <?php if ($producto['cantidad'] > 0) : ?>
                                    <button class="boton boton--linea" type="button" data-agregar="<?= (int) $producto['id'] ?>">Agregar</button>
                                <?php else : ?>
                                    <button class="boton boton--linea" type="button" disabled>Agotado</button>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="resto" data-resto hidden>
                    <p><strong data-resto-titulo></strong> <span data-resto-cuales></span></p>
                    <button class="boton boton--linea" type="button" data-sin-tope>Verlos también</button>
                </div>
                <p class="vacio" data-vacio hidden>No hay nada así en la tienda. Prueba con otra palabra o con otra categoría.</p>
            </section>

            <aside class="catalogo__lado" aria-labelledby="titulo-cuenta">
                <div class="recibo-caja">
                    <h2 id="titulo-cuenta">Tu cuenta</h2>
                    <ul class="recibo-caja__lista" data-recibo></ul>
                    <p class="total"><span>Total</span> <strong data-total>$0</strong></p>
                    <p class="semaforo" data-semaforo role="status"><span class="semaforo__luces" aria-hidden="true"><i></i><i></i><i></i></span><span data-semaforo-texto></span></p>
                    <a class="boton" href="<?= ruta('Views/Cliente/carrito.php') ?>" data-ir-a-pagar>Hacer el pedido</a>
                </div>
                <div class="cabe" data-cabe hidden>
                    <h2>Con lo que queda, también cabe</h2>
                    <ul data-cabe-lista></ul>
                </div>
            </aside>
        </div>

        <section class="seccion seccion--noche" aria-labelledby="titulo-combos">
            <h2 id="titulo-combos" data-titulo-combos>Looks con la cuenta hecha</h2>
            <ul class="looks" data-combos>
                <?php foreach (looks($productos) as $look) : ?>
                    <?php require 'partes/look.php'; ?>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>

<?php $scripts = '<script src="' . ruta('Js/catalogo.js') . '"></script>'; require 'partes/pie.php'; ?>
