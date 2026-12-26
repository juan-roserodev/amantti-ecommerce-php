<?php
// Esta página queda para no romper los enlaces viejos: el catálogo ahora es catalogo.php.
require_once '../../Suministros/ayudas.php';

header('Location: ' . ruta('Views/Cliente/catalogo.php'), true, 301);
exit;
