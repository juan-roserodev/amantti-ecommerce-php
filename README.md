# Amantti · E-commerce de maquillaje en PHP y MySQL

Tienda virtual de maquillaje con catálogo para clientes y un **panel administrativo** para gestionar productos, categorías, proveedores, usuarios y estados. La desarrollé **de forma individual** como uno de mis primeros proyectos. En diciembre de 2026 volví sobre ella con lo que aprendí en el trabajo: cerré el panel a quien no es administrador, unifiqué el código repetido y rehíce la interfaz del panel.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=flat&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat&logo=javascript&logoColor=black)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=flat&logo=xampp&logoColor=white)
[![Licencia MIT](https://img.shields.io/badge/licencia-MIT-green?style=flat)](LICENSE)

![Panel de Amantti con la lista de productos](docs/panel.png)

<details>
<summary>Ver la tienda</summary>

![Vista principal de la tienda Amantti](docs/captura.png)

</details>

🎬 **Video de demostración:** [Video-Resultado-Final.mp4](Proyect-Amantti/Videos/Video-Resultado-Final.mp4)
> Al ser una aplicación PHP con base de datos, no se puede publicar en GitHub Pages; se ejecuta en local con XAMPP (ver instalación).

---

## 🎯 Problema que resuelve

Una tienda pequeña de maquillaje necesita vender en línea y, al mismo tiempo, administrar su inventario sin depender de hojas de cálculo. Amantti centraliza en una sola aplicación el catálogo público, el registro de clientes y la gestión interna del negocio.

## ✨ Características

**Para clientes**
- Catálogo de productos con imágenes, precios y filtrado por categorías.
- Registro e inicio de sesión de usuarios.
- Carrito de compras.

**Para administradores**
- Panel con CRUD de **productos** (incluida la carga de imágenes), **categorías**, **proveedores** y **usuarios**.
- Gestión de **roles** (administrador / cliente) y **estados** (activo / inactivo).
- Vistas de facturas y detalle de facturas.

## 🛠️ Stack tecnológico

| Capa | Tecnologías |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap, JavaScript, SweetAlert2 |
| Backend | PHP (mysqli) |
| Base de datos | MySQL / MariaDB, administrada con phpMyAdmin |
| Entorno local | XAMPP (Apache + MySQL) |

## 🗂️ Arquitectura del proyecto

```
amantti-ecommerce-php/
├── index.php                 # Redirige a la tienda (Views/Cliente/index.php)
├── amantti.sql               # Script de la base de datos con datos de ejemplo
└── Proyect-Amantti/
    ├── Views/
    │   ├── Cliente/          # Tienda: inicio, categorías, carrito
    │   ├── Administrador/    # Panel administrativo; partes/ tiene el menú y el pie comunes
    │   ├── login.php
    │   └── register.php
    ├── Formularios/          # Formularios de creación y edición
    ├── CRUD/                 # Operaciones de inserción y edición
    ├── Suministros/          # Conexión, login, registro, control de acceso y ayudas
    ├── Css/  Js/  Img/  Videos/
```

**Modelo de datos (resumen):** `usuarios` → `roles`, `productos` → `categorias` y `proveedores`, `facturas` → `detalle_facturas`; la tabla `parametros` define los estados (activo/inactivo) usados por las demás tablas mediante llaves foráneas.

## 🚀 Instalación y uso local

1. Instala [XAMPP](https://www.apachefriends.org/) e inicia **Apache** y **MySQL**.
2. Clona el repositorio dentro de la carpeta `htdocs`:
   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/juan-roserodev/amantti-ecommerce-php.git
   ```
3. Abre **phpMyAdmin** (`http://localhost/phpmyadmin`), crea una base de datos llamada `amantti` e importa el archivo `amantti.sql`.
4. Si tu MySQL tiene otro usuario o contraseña, ajústalos en `Proyect-Amantti/Suministros/conexion.php`.
5. Abre `http://localhost/amantti-ecommerce-php/` en el navegador.

**Usuarios de prueba** (datos ficticios incluidos en `amantti.sql`):

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@amantti.com` | `Admin12345` |
| Cliente | `cliente@amantti.com` | `Cliente12345` |

## 🔒 Seguridad

- **El panel es solo del administrador.** Cada página, formulario y operación incluye `Suministros/verificar_admin.php`, que revisa el rol en el servidor. Sin sesión lleva a iniciarla; con una cuenta de cliente responde 403.
- **Token en los formularios (CSRF).** Lo que cambia datos llega por POST y debe traer el token de la sesión.
- **Datos escapados (XSS).** Todo lo que sale de la base de datos pasa por `e()`, que usa `htmlspecialchars`.
- **Consultas preparadas** en todo lo que recibe datos del usuario.
- **Contraseñas** con `password_hash` y `password_verify`, y un identificador de sesión nuevo al entrar.
- **Imágenes** revisadas por su contenido, no por su extensión, y guardadas con un nombre nuevo.
- **La conexión** se lee de variables de entorno (`DB_HOST`, `DB_USUARIO`, `DB_CLAVE`, `DB_NOMBRE`); sin ellas usa los valores de XAMPP.

### Pruebas

`pruebas/permisos.php` abre las 18 páginas del panel sin sesión, con un cliente y con el administrador, e intenta cambiar datos sin el token. Con el proyecto corriendo:

```bash
php pruebas/permisos.php http://localhost/amantti-ecommerce-php
```

GitHub Actions las corre en cada cambio.

## 📝 Créditos

Proyecto individual de mi autoría. Las imágenes de productos pertenecen a sus respectivas marcas y se usan solo como contenido de ejemplo, sin fines comerciales.

## 👤 Autor

**Juan David Rosero Reyes** · Desarrollador web full stack

[![Portafolio](https://img.shields.io/badge/Portafolio-juan--roserodev.github.io-0A66C2?style=flat&logo=githubpages&logoColor=white)](https://juan-roserodev.github.io/)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-juan--roserodev-0077B5?style=flat&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/juan-roserodev)
[![Email](https://img.shields.io/badge/Email-juan.rosero21%40hotmail.com-0078D4?style=flat&logo=microsoftoutlook&logoColor=white)](mailto:juan.rosero21@hotmail.com)
