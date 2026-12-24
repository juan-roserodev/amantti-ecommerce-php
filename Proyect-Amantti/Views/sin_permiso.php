<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sin permiso | Amantti</title>
    <link rel="stylesheet" href="<?= ruta('Css/Styles_panel.css') ?>">
</head>

<body class="aviso">
    <main>
        <h1>No puedes entrar aquí</h1>
        <p><?= e($motivo) ?></p>
        <p><a href="<?= ruta('Views/Cliente/index.php') ?>">Volver a la tienda</a></p>
    </main>
</body>

</html>
