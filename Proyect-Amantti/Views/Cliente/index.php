<?php
require_once '../../Suministros/ayudas.php';
require_once '../../Suministros/conexion.php';
require_once '../../Suministros/catalogo.php';

$titulo = 'Amantti | Maquillaje que cabe en tu presupuesto';
$catalogo = catalogo($conexion);
$productos = productos_para_bolsa($catalogo);
$descripciones = array_column(array_merge(...array_column($catalogo, 'productos')), 'descripcion', 'id');
$looks = looks($productos);

require 'partes/encabezado.php';
?>

    <main id="contenido">
        <section class="portada" aria-labelledby="titulo">
            <div class="portada__texto">
                <h1 id="titulo">Maquillaje que cabe en tu cosmetiquera y en tu presupuesto</h1>
                <p>Desde <?= precio(min(array_column($productos, 'precio'))) ?>. Ve echando lo que te gusta y mira cuánto llevas antes de pedir.</p>
                <p class="botones">
                    <a class="boton" href="<?= ruta('Views/Cliente/catalogo.php') ?>">Ver el catálogo</a>
                    <a class="boton boton--linea" href="#looks">Ver looks listos</a>
                </p>
            </div>
            <?php $muestra = $looks[0] ?? null; require 'partes/cosmetiquera.php'; ?>
        </section>

        <!-- El organizador: una casilla de acrílico por categoría -->
        <section class="seccion" aria-labelledby="titulo-categorias">
            <h2 id="titulo-categorias">¿Qué te falta en la cosmetiquera?</h2>
            <ul class="organizador">
                <?php foreach ($catalogo as $categoria) : ?>
                    <li>
                        <a class="casilla" href="<?= ruta('Views/Cliente/catalogo.php') ?>?categoria=<?= $categoria['id'] ?>">
                            <span class="casilla__productos" aria-hidden="true">
                                <?php foreach (array_slice($categoria['productos'], 0, 2) as $producto) : ?>
                                    <img src="<?= $productos[$producto['id']]['imagen'] ?>" alt="" loading="lazy" style="--alto: <?= $productos[$producto['id']]['alto'] ?>">
                                <?php endforeach; ?>
                            </span>
                            <span class="casilla__frente">
                                <strong><?= e($categoria['nombre']) ?></strong>
                                desde <?= precio(min(array_column($categoria['productos'], 'precio'))) ?>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="seccion seccion--papel" aria-labelledby="titulo-pedidos">
            <h2 id="titulo-pedidos">Los más pedidos</h2>
            <ul class="vitrina">
                <?php foreach (mas_pedidos($conexion, 4) as $id) : ?>
                    <li class="tarjeta">
                        <span class="tarjeta__foto"><img src="<?= $productos[$id]['imagen'] ?>" alt="" loading="lazy" style="--alto: <?= $productos[$id]['alto'] ?>"></span>
                        <h3><?= e($productos[$id]['nombre']) ?></h3>
                        <p><?= e($descripciones[$id]) ?></p>
                        <div class="tarjeta__pie">
                            <strong class="precio"><?= precio($productos[$id]['precio']) ?></strong>
                            <button class="boton boton--linea" type="button" data-agregar="<?= (int) $id ?>">Agregar</button>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="seccion" id="looks" aria-labelledby="titulo-looks">
            <h2 id="titulo-looks">Looks listos para llevar</h2>
            <p class="seccion__texto">Productos que van bien juntos, con la cuenta hecha.</p>
            <ul class="looks">
                <?php foreach (array_slice($looks, 0, 3) as $look) : ?>
                    <?php require 'partes/look.php'; ?>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>

<?php $scripts = '<script src="' . ruta('Js/cosmetiquera.js') . '"></script>'; require 'partes/pie.php'; ?>
