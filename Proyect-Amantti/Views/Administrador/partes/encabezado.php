<?php
// Cabecera y menú del panel. La página que lo incluye define antes $titulo y, si está en el menú, $seccion.
$menu = [
    'productos' => 'Productos',
    'categorias' => 'Categorías',
    'proveedores' => 'Proveedores',
    'usuarios' => 'Usuarios',
    'facturas' => 'Facturas',
    'detalle_factura' => 'Detalle de facturas',
    'roles' => 'Roles',
    'estados' => 'Estados',
];
$seccion ??= '';
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | Panel de Amantti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="<?= ruta('Css/Styles_panel.css') ?>">
</head>

<body data-token="<?= token() ?>">
    <header class="barra navbar navbar-expand-xl">
        <div class="container-xxl">
            <a class="marca" href="<?= ruta('Views/Administrador/index_admin.php') ?>">
                <img src="<?= ruta('Img/logo.jpeg') ?>" width="44" height="44" alt="">
                <span>Amantti</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir el menú">
                <span class="navbar-toggler-icon"></span>
            </button>
            <nav class="collapse navbar-collapse" id="menu" aria-label="Panel">
                <ul class="navbar-nav">
                    <?php foreach ($menu as $archivo => $nombre) : ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= ruta("Views/Administrador/crud_$archivo.php") ?>" <?= $archivo === $seccion ? 'aria-current="page"' : '' ?>><?= e($nombre) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="sesion">
                    <span><?= e($_SESSION['nombre'] ?? '') ?></span>
                    <a href="<?= ruta('Suministros/logout.php') ?>">Cerrar sesión</a>
                </div>
            </nav>
        </div>
    </header>
