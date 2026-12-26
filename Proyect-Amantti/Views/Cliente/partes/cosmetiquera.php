<?php
// La cosmetiquera de la portada. Al principio trae un look de muestra ($muestra) y, cuando el
// cliente agrega algo, Js/cosmetiquera.js pone adentro lo que lleva y cuánto suma.
?>
            <div class="cosmetiquera" data-cosmetiquera>
                <div class="cosmetiquera__adentro" data-adentro aria-hidden="true">
                    <?php foreach ($muestra['productos'] ?? [] as $id) : ?>
                        <span><img src="<?= $productos[$id]['imagen'] ?>" alt="" style="--alto: <?= $productos[$id]['alto'] ?>"></span>
                    <?php endforeach; ?>
                </div>
                <div class="cosmetiquera__tela">
                    <svg class="cosmetiquera__cierre" viewBox="0 0 640 60" aria-hidden="true">
                        <defs>
                            <pattern id="dientes" width="10" height="14" patternUnits="userSpaceOnUse" y="12"><rect x="1.500" y="1" width="6" height="12" rx="2" fill="#f3cf8d"/></pattern>
                        </defs>
                        <path d="M0 0H640V38H0Z" fill="#35205c"/>
                        <path d="M18 12H622V26H18Z" fill="url(#dientes)"/>
                        <g fill="#e9b872" stroke="#9c6c27" stroke-width="1.500">
                            <rect x="558" y="6" width="34" height="26" rx="8"/>
                            <circle cx="575" cy="41" r="9" fill="none" stroke="#e9b872" stroke-width="4"/>
                            <use href="<?= ruta('Img/mariposa.svg') ?>#mariposa" stroke-width="2.500" transform="translate(541 48) scale(.56)"/>
                        </g>
                    </svg>
                    <div class="cosmetiquera__etiqueta">
                        <?php if ($muestra) : ?>
                            <p data-lema><?= e($muestra['nombre']) ?></p>
                            <p class="cosmetiquera__total" data-suma aria-live="polite"><?= precio($muestra['total']) ?></p>
                            <button class="boton boton--claro" type="button" data-look="<?= implode(',', $muestra['productos']) ?>">Llevar este look</button>
                            <a class="boton boton--claro" href="<?= ruta('Views/Cliente/carrito.php') ?>" data-pedir hidden>Hacer el pedido</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
