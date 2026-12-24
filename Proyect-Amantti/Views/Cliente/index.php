<?php
require_once '../../Suministros/ayudas.php';
require_once '../../Suministros/conexion.php';
require_once '../../Suministros/catalogo.php';

$titulo = 'Amantti | Maquillaje para todos los tonos';
$catalogo = catalogo($conexion);

// Los videos muestran productos que están en la tienda; si uno se desactiva, su video no sale.
$videos = [
    ['archivo' => 'rubor', 'producto' => 14, 'texto' => 'El rubor, con la yema de los dedos'],
    ['archivo' => 'delineado', 'producto' => 6, 'texto' => 'La cola del delineado, de una'],
    ['archivo' => 'polvos', 'producto' => 9, 'texto' => 'Los polvos, al final y sin arrastrar'],
];
$por_id = productos_para_bolsa($catalogo);

require 'partes/encabezado.php';
?>

    <main id="contenido">
        <!-- La portada es una paleta de sombras abierta: el espejo arriba y un godet por categoría -->
        <section class="estuche" aria-labelledby="titulo">
            <div class="espejo">
                <div class="espejo__texto">
                    <h1 id="titulo">Maquillaje para todos los tonos</h1>
                    <p>Escoge un color de la paleta y te llevo a lo que hay.</p>
                </div>
                <div class="espejo__fotos" aria-hidden="true">
                    <img class="foto-paleta" src="<?= ruta('Img/paleta-huda.webp') ?>" width="427" height="425" alt="">
                    <img class="foto-labial" src="<?= ruta('Img/labial-trendy.webp') ?>" width="188" height="292" alt="">
                    <img class="foto-polvos" src="<?= ruta('Img/polvos-ruby-rose.webp') ?>" width="443" height="231" alt="">
                </div>
            </div>
            <nav aria-label="Categorías">
                <ul class="godets">
                    <?php foreach ($catalogo as $categoria) : ?>
                        <li>
                            <a class="godet" href="#categoria-<?= $categoria['id'] ?>" style="<?= tono($categoria['color']) ?>">
                                <span class="godet__polvo"><span class="godet__sello"></span></span>
                                <?= e($categoria['nombre']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </section>

        <!-- El catálogo: una franja por categoría, del color de su godet -->
        <div id="catalogo">
            <?php foreach ($catalogo as $categoria) : ?>
                <section class="franja" id="categoria-<?= $categoria['id'] ?>" style="<?= tono($categoria['color']) ?>" aria-labelledby="nombre-<?= $categoria['id'] ?>">
                    <h2 class="franja__nombre" id="nombre-<?= $categoria['id'] ?>"><?= e($categoria['nombre']) ?></h2>
                    <ul class="franja__productos">
                        <?php foreach ($categoria['productos'] as $producto) : ?>
                            <li class="producto">
                                <img class="producto__foto" src="<?= ruta('Img/' . e($producto['imagen'])) ?>" alt="" loading="lazy">
                                <div class="producto__datos">
                                    <h3><?= e($producto['nombre']) ?></h3>
                                    <p><?= e($producto['descripcion']) ?></p>
                                    <p class="producto__precio"><?= precio($producto['precio']) ?>
                                        <?php if ($producto['cantidad'] > 0 && $producto['cantidad'] <= 5) : ?>
                                            <small>Quedan <?= (int) $producto['cantidad'] ?></small>
                                        <?php endif; ?>
                                    </p>
                                    <?php if ($producto['cantidad'] > 0) : ?>
                                        <button class="boton" type="button" data-agregar="<?= (int) $producto['id'] ?>" aria-label="Agregar <?= e($producto['nombre']) ?> a la bolsa">Agregar</button>
                                    <?php else : ?>
                                        <button class="boton" type="button" disabled>Agotado</button>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
        </div>

        <section class="videos" id="videos" aria-labelledby="titulo-videos">
            <div class="videos__texto">
                <h2 id="titulo-videos">Míralo puesto</h2>
                <p>Paso a paso, con productos del catálogo.</p>
            </div>
            <ul class="videos__lista">
                <?php foreach ($videos as $video) : ?>
                    <?php if (!isset($por_id[$video['producto']])) continue; ?>
                    <li class="video">
                        <video controls preload="none" playsinline poster="<?= ruta("Videos/{$video['archivo']}.webp") ?>" aria-label="Video: <?= e($video['texto']) ?>">
                            <source src="<?= ruta("Videos/{$video['archivo']}.mp4") ?>" type="video/mp4">
                        </video>
                        <h3><?= e($video['texto']) ?></h3>
                        <button class="boton boton--claro" type="button" data-agregar="<?= $video['producto'] ?>">Agregar <?= e($por_id[$video['producto']]['nombre']) ?></button>
                    </li>
                <?php endforeach; ?>
                <li class="video">
                    <video controls preload="none" playsinline poster="<?= ruta('Videos/look-completo.webp') ?>" aria-label="Video: el look completo, de principio a fin">
                        <source src="<?= ruta('Videos/look-completo.mp4') ?>" type="video/mp4">
                    </video>
                    <h3>El look completo, de principio a fin</h3>
                </li>
            </ul>
        </section>
    </main>

<?php require 'partes/pie.php'; ?>
