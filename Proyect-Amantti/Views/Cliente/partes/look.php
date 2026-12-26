<?php // Un look con su cuenta. Lo usan la portada y el catálogo; la página define antes $look y $productos. ?>
                    <li class="look" data-total-look="<?= $look['total'] ?>">
                        <div class="look__fotos" aria-hidden="true">
                            <?php foreach (array_slice($look['productos'], 0, 3) as $id) : ?>
                                <img src="<?= $productos[$id]['imagen'] ?>" alt="" loading="lazy" style="--alto: <?= $productos[$id]['alto'] ?>">
                            <?php endforeach; ?>
                        </div>
                        <div class="look__cuenta">
                            <h3><?= e($look['nombre']) ?></h3>
                            <dl>
                                <?php foreach ($look['productos'] as $id) : ?>
                                    <div><dt><?= e($productos[$id]['nombre']) ?></dt><dd><?= precio($productos[$id]['precio']) ?></dd></div>
                                <?php endforeach; ?>
                                <div class="look__total"><dt>Total</dt><dd><?= precio($look['total']) ?></dd></div>
                            </dl>
                            <button class="boton" type="button" data-look="<?= implode(',', $look['productos']) ?>" >Llevar este look<span class="oculto">: <?= e($look['nombre']) ?></span></button>
                        </div>
                    </li>
