<?php
// Cabecera de la tienda. La página que la incluye define antes $titulo y $catalogo.
$sesion = isset($_SESSION['id_usuario']);
$es_admin = (int) ($_SESSION['rol_id'] ?? 0) === 1;
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?></title>
    <meta name="description" content="Labiales, bases, delineadores, rubores y paletas desde $10.000. Di con cuánto cuentas y arma tu cosmetiquera.">
    <meta name="theme-color" content="#f6f8fb">
    <link rel="icon" href="<?= ruta('Img/icono.svg') ?>" type="image/svg+xml">
    <link rel="preload" href="<?= ruta('Fuentes/archivo.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= ruta('Css/tienda.css') ?>">
</head>

<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    <header class="barra">
        <a class="marca" href="<?= ruta('Views/Cliente/index.php') ?>">
            <svg class="marca__mariposa" viewBox="0 0 123 128" aria-hidden="true"><use href="<?= ruta('Img/mariposa.svg') ?>#mariposa"></use></svg>
            Amantti
        </a>
        <form class="buscador" action="<?= ruta('Views/Cliente/catalogo.php') ?>" role="search">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.500" cy="10.500" r="6.500"/><path d="m15.500 15.500 5 5"/></svg>
            <input type="search" name="buscar" aria-label="Buscar en la tienda" placeholder="Producto o marca" value="<?= e($_GET['buscar'] ?? '') ?>">
        </form>
        <nav class="barra__enlaces" aria-label="Tienda">
            <a href="<?= ruta('Views/Cliente/catalogo.php') ?>">Catálogo</a>
            <?php if ($es_admin) : ?>
                <a href="<?= ruta('Views/Administrador/index_admin.php') ?>">Panel</a>
            <?php elseif ($sesion) : ?>
                <a href="<?= ruta('Views/Cliente/pedidos.php') ?>">Mis pedidos</a>
            <?php endif; ?>
            <?php if ($sesion) : ?>
                <a class="solo-ancho" href="<?= ruta('Suministros/logout.php') ?>">Salir</a>
            <?php else : ?>
                <a href="<?= ruta('Views/login.php') ?>">Entrar</a>
            <?php endif; ?>
        </nav>
        <button class="barra__bolsa" type="button" data-abrir-bolsa aria-haspopup="dialog">
            Cosmetiquera <span class="barra__cuenta" data-cuenta>0</span>
        </button>
    </header>
