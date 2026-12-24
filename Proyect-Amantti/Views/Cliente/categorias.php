<?php
// El catálogo ahora vive en la portada. Esta página queda para no romper los enlaces viejos.
require_once '../../Suministros/ayudas.php';

header('Location: ' . ruta('Views/Cliente/index.php') . '#catalogo', true, 301);
exit;
