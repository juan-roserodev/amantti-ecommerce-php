<?php // La paleta de adorno que acompaña los formularios de entrar y registrarse. ?>
        <div class="acceso__paleta" aria-hidden="true">
            <?php foreach (array_slice($catalogo, 0, 8) as $categoria) : ?>
                <span class="godet" style="<?= tono($categoria['color']) ?>"><span class="godet__polvo"><span class="godet__sello"></span></span></span>
            <?php endforeach; ?>
        </div>
