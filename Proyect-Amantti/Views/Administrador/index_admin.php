<?php
require_once '../../Suministros/verificar_admin.php';
require '../../Suministros/conexion.php';

$titulo = 'Inicio';
require 'partes/encabezado.php';

// Cuántos registros hay en cada sección. Los nombres de las tablas son fijos: no vienen del usuario.
$conteos = [];
foreach (['productos' => 'Productos', 'categorias' => 'Categorías', 'proveedores' => 'Proveedores', 'usuarios' => 'Usuarios'] as $tabla => $nombre) {
    $activos = $conexion->query("SELECT COUNT(*) FROM $tabla WHERE estado = 1")->fetch_row()[0];
    $conteos[] = ['seccion' => $tabla, 'nombre' => $nombre, 'activos' => (int) $activos];
}
?>

    <main class="pagina container-xxl">
        <div class="titulo">
            <h1>Hola, <?= e($_SESSION['nombre']) ?></h1>
        </div>

        <ul class="secciones">
            <?php foreach ($conteos as $conteo) : ?>
                <li>
                    <a href="crud_<?= $conteo['seccion'] ?>.php">
                        <strong><?= $conteo['activos'] ?></strong>
                        <?= e($conteo['nombre']) ?> en estado activo
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>

<?php require 'partes/pie.php'; ?>
