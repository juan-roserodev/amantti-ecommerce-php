<?php
/*
 * Revisa que el panel solo lo abra un administrador y que nada cambie sin el token del formulario.
 * Necesita el proyecto corriendo con los datos de amantti.sql:
 *
 *     php pruebas/permisos.php http://localhost/amantti-ecommerce-php
 */
require __DIR__ . '/sitio.php';

$paginas = [
    ...array_map(fn ($p) => "Views/Administrador/$p.php", ['index_admin', 'crud_productos', 'crud_categorias', 'crud_proveedores', 'crud_usuarios', 'crud_facturas', 'crud_detalle_factura', 'crud_roles', 'crud_estados']),
    ...array_map(fn ($p) => "Formularios/$p.php", ['create_productos', 'create_categorias', 'create_proveedores', 'create_usuarios', 'update_productos', 'update_categorias', 'update_proveedores', 'update_usuarios', 'update_parametros']),
];
$cliente = entrar('cliente@amantti.com', 'Cliente12345');
$admin = entrar('admin@amantti.com', 'Admin12345');

foreach ($paginas as $pagina) {
    $con_id = str_contains($pagina, 'update_') ? "$pagina?id=1" : $pagina;
    revisar("$pagina sin sesión lleva a iniciarla", pedir($con_id)[0] === 302);
    revisar("$pagina con un cliente responde 403", pedir($con_id, $cliente)[0] === 403);
    revisar("$pagina con el administrador abre", pedir($con_id, $admin)[0] === 200);
}

$pagina = 'Views/Administrador/crud_categorias.php';
revisar('un cliente no puede desactivar una categoría', pedir($pagina, $cliente, ['id' => 1])[0] === 403);
revisar('sin el token del formulario no se desactiva nada', pedir($pagina, $admin, ['id' => 1])[0] === 403);
revisar('con un token inventado tampoco', pedir($pagina, $admin, ['id' => 1, 'token' => 'inventado'])[0] === 403);
revisar('crear un producto sin token responde 403', pedir('CRUD/insertar_productos.php', $admin, ['nombre' => 'x'])[0] === 403);

terminar();
