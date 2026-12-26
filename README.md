# Amantti, tienda de maquillaje en PHP y MySQL

Una tienda con catálogo, pedidos y un panel para administrarla. La portada es una cosmetiquera: lo que uno escoge va cayendo adentro y la etiqueta dice cuánto suma. En el catálogo se dice con cuánto se cuenta, y la tienda muestra lo que alcanza.

**[Ver la demostración](https://juan-roserodev.github.io/amantti/)** (es la tienda sin servidor: se puede recorrer y armar la cosmetiquera, pero el pedido no se guarda)

[![Pruebas](https://github.com/juan-roserodev/amantti-ecommerce-php/actions/workflows/pruebas.yml/badge.svg)](https://github.com/juan-roserodev/amantti-ecommerce-php/actions/workflows/pruebas.yml)
[![Licencia MIT](https://img.shields.io/badge/licencia-MIT-green?style=flat)](LICENSE)

![Portada de la tienda: una cosmetiquera morada acolchada con tres productos que asoman y el total del look](docs/captura.png)

La hice **solo**, como uno de mis primeros proyectos. En diciembre de 2026 volví sobre ella con lo que aprendí en el trabajo: cerré el panel a quien no es administrador, hice que los pedidos se guarden de verdad y rediseñé la tienda y el panel.

| Catálogo | Panel |
|---|---|
| ![El catálogo con un presupuesto de 50 mil: 13 de 16 productos, la cuenta y cuánto queda](docs/catalogo.png) | ![Lista de productos del panel](docs/panel.png) |

## Qué hace

**La tienda**
- **¿Con cuánto cuentas?** Con 20, 50 o 100 mil, el catálogo muestra lo que alcanza y avisa cuánto se pasa de ahí. Al lado va la cuenta, con un semáforo que dice cuánto queda y qué más cabe.
- **Looks listos:** combinaciones con la suma hecha, que se llevan de un toque. Si un producto se agota, su look deja de salir.
- **Los más pedidos** salen de las facturas, no de una lista fija.
- Búsqueda por producto o marca, sin importar tildes.
- La cosmetiquera se abre desde cualquier página. En el navegador solo se guarda qué productos y cuántos; los precios siempre salen de la base de datos.
- Pedidos con forma de pago, y una página donde cada cliente ve los suyos.
- Registro e inicio de sesión.

**El panel**
- Al entrar muestra lo que necesita atención: qué se está acabando, los últimos pedidos y lo que más se vende.
- Productos (con carga de imágenes), categorías con su color, proveedores, usuarios, roles y estados.
- Facturas y su detalle.

## Cómo se guarda un pedido

`crear_pedido()`, en `Suministros/pedidos.php`, hace todo dentro de una transacción:

1. Aparta cada producto con `SELECT ... FOR UPDATE`, para que dos personas no compren la misma última unidad.
2. Revisa que esté activo y que alcance, y calcula el total con los precios de la base de datos, no con los que diga el navegador.
3. Guarda la factura y su detalle, y descuenta las existencias.

Si un producto no alcanza, se deshace todo y el cliente ve cuál fue.

## Con qué está hecho

| Parte | Tecnologías |
|---|---|
| Tienda | HTML, CSS y JavaScript, sin librerías |
| Panel | Bootstrap 5, DataTables y SweetAlert2 |
| Servidor | PHP 8 con mysqli |
| Base de datos | MySQL o MariaDB |

```
amantti-ecommerce-php/
├── amantti.sql            la base de datos con datos de ejemplo
├── demo/                  saca la copia que funciona sin servidor
├── pruebas/               looks, permisos del panel y pedidos
└── Proyect-Amantti/
    ├── Views/Cliente/        portada, catálogo, pedido y mis pedidos; partes/ tiene lo común
    ├── Views/Administrador/  el panel
    ├── Formularios/          crear y editar
    ├── CRUD/                 guardar lo de los formularios
    ├── Suministros/          conexión, acceso, catálogo, pedidos y ayudas
    └── Css/ Js/ Img/ Fuentes/
```

## Correrlo con XAMPP

1. Inicia **Apache** y **MySQL** en [XAMPP](https://www.apachefriends.org/).
2. Clona el repositorio dentro de `htdocs`:
   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/juan-roserodev/amantti-ecommerce-php.git
   ```
3. En phpMyAdmin (`http://localhost/phpmyadmin`) crea una base de datos llamada `amantti` e importa `amantti.sql`. Si ya la tenías de antes, bórrala y vuelve a importarla: cambiaron algunas columnas.
4. Abre `http://localhost/amantti-ecommerce-php/`.

Si tu MySQL tiene otro usuario o contraseña, se cambian en `Proyect-Amantti/Suministros/conexion.php` o con las variables `DB_HOST`, `DB_USUARIO`, `DB_CLAVE` y `DB_NOMBRE`.

Cuentas de prueba, con datos inventados:

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@amantti.com` | `Admin12345` |
| Cliente | `cliente@amantti.com` | `Cliente12345` |

## Seguridad

- **El panel es solo del administrador.** Cada página, formulario y operación incluye `Suministros/verificar_admin.php`, que revisa el rol en el servidor. Sin sesión lleva a iniciarla; con una cuenta de cliente responde 403.
- **Token en los formularios (CSRF).** Lo que cambia datos en el panel y los pedidos llegan por POST con el token de la sesión.
- **Datos escapados (XSS).** Lo que sale de la base de datos pasa por `e()`, que usa `htmlspecialchars`.
- **Consultas preparadas** en todo lo que recibe datos del usuario.
- **Contraseñas** con `password_hash`, un identificador de sesión nuevo al entrar y el mismo mensaje si falla el correo o la clave.
- **Imágenes** revisadas por su contenido, no por su extensión, y guardadas con un nombre nuevo.

## Pruebas

Con el proyecto corriendo y los datos recién importados:

```bash
php pruebas/catalogo.php http://localhost/amantti-ecommerce-php
php pruebas/permisos.php http://localhost/amantti-ecommerce-php
php pruebas/pedidos.php  http://localhost/amantti-ecommerce-php
```

La primera revisa que las cuentas de los looks y los más pedidos sean ciertos. La segunda abre las 18 páginas del panel sin sesión, como cliente y como administrador. La tercera hace pedidos buenos y malos, y mira en la base de datos el total, el detalle y las existencias. GitHub Actions corre las tres en cada cambio.

## Créditos

Proyecto individual y de práctica: los pedidos no se cobran ni se envían. Las fotos de los productos son de sus marcas y se usan solo como ejemplo. La fuente Archivo tiene licencia SIL Open Font; está en `Fuentes/`.

**Juan David Rosero Reyes**, desarrollador web full stack en Cali.
[Portafolio](https://juan-roserodev.github.io/) | [LinkedIn](https://www.linkedin.com/in/juan-roserodev) | [juan.rosero21@hotmail.com](mailto:juan.rosero21@hotmail.com)
