<?php
// Los valores por defecto son los de XAMPP. En un servidor se cambian con variables de entorno,
// así la contraseña de la base de datos no queda escrita en el repositorio.
$conexion = new mysqli(
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_USUARIO') ?: 'root',
    getenv('DB_CLAVE') ?: '',
    getenv('DB_NOMBRE') ?: 'amantti',
);
$conexion->set_charset('utf8mb4');
