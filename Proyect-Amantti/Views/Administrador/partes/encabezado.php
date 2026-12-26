<?php
// Cabecera y menú del panel. La página que lo incluye define antes $titulo y, si está en el menú, $seccion.
$menu = [
    'productos' => ['Productos', '#b02a3c'],
    'categorias' => ['Categorías', '#9a6a36'],
    'proveedores' => ['Proveedores', '#2465ae'],
    'usuarios' => ['Usuarios', '#17734a'],
    'facturas' => ['Facturas', '#e9b872'],
    'detalle_factura' => ['Detalle de facturas', '#8b66c4'],
    'roles' => ['Roles', '#b8426a'],
    'estados' => ['Estados', '#be4f14'],
];
$seccion ??= '';
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | Panel de Amantti</title>
    <link rel="icon" href="<?= ruta('Img/icono.svg') ?>" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="<?= ruta('Css/panel.css') ?>">
</head>

<body data-token="<?= token() ?>">
    <header class="lado navbar navbar-expand-lg">
        <a class="marca" href="<?= ruta('Views/Administrador/index_admin.php') ?>">
            <svg class="marca__mariposa" viewBox="0 0 123 128" aria-hidden="true"><use href="<?= ruta('Img/mariposa.svg') ?>#mariposa"></use></svg>
            Amantti
        </a>
        <button class="lado__abrir" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false">Menú</button>
        <nav class="collapse navbar-collapse" id="menu" aria-label="Panel">
            <ul class="lado__menu">
                <?php foreach ($menu as $archivo => [$nombre, $color]) : ?>
                    <li>
                        <a href="<?= ruta("Views/Administrador/crud_$archivo.php") ?>" style="--tono: <?= $color ?>" <?= $archivo === $seccion ? 'aria-current="page"' : '' ?>><?= e($nombre) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="lado__sesion">
                <span><?= e($_SESSION['nombre'] ?? '') ?></span>
                <a href="<?= ruta('Views/Cliente/index.php') ?>">Ver la tienda</a>
                <a href="<?= ruta('Suministros/logout.php') ?>">Cerrar sesión</a>
            </div>
        </nav>
    </header>
