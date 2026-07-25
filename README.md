# E-commerce en Laravel 12

Tienda en línea con catálogo público y panel de administración. El visitante navega
y busca productos, los guarda en favoritos y arma su carrito; el administrador
gestiona el catálogo, los usuarios y los permisos desde un panel aparte.

Construido con **Laravel 12** y **PHP 8.2**, con control de acceso por roles usando
`spatie/laravel-permission`.

> **Origen del proyecto.** Partió de un curso de Laravel y fue creciendo con
> decisiones e implementaciones propias sobre esa base. Lo publico como proyecto de
> aprendizaje: sirve para mostrar cómo trabajo con Laravel 12, no como producto
> terminado.

## Funcionalidades

### Cara pública
- Catálogo de productos con detalle e imágenes múltiples por producto
- Búsqueda de productos
- Favoritos por usuario
- Carrito de compras
- Registro, inicio de sesión y recuperación de contraseña

### Panel de administración
- Gestión de productos y de sus imágenes
- Gestión de categorías
- Gestión de usuarios
- Gestión de roles y permisos
- Ajustes generales del sitio
- Dashboard

## Stack

| Capa | Tecnología |
|------|-----------|
| Framework | Laravel 12 |
| Lenguaje | PHP 8.2 |
| Vistas | Blade |
| Base de datos | MySQL |
| Roles y permisos | spatie/laravel-permission |
| Autenticación | laravel/ui |
| Build de assets | Vite |

## Modelo de datos

| Tabla | Contenido |
|-------|-----------|
| `products` | Catálogo de productos |
| `product_images` | Imágenes asociadas a cada producto |
| `categorias` | Categorías del catálogo |
| `carritos` | Carrito por usuario |
| `producto_favoritos` | Productos marcados como favoritos |
| `ajustes` | Configuración general del sitio |
| `users` | Usuarios |
| Tablas de `spatie/laravel-permission` | Roles, permisos y sus asignaciones |

## Estructura

```
app/
├── Http/Controllers/
│   ├── Auth/                        Login, registro, recuperación, verificación
│   ├── WebController.php            Catálogo público y búsqueda
│   ├── ProductController.php        CRUD de productos
│   ├── ProductImageController.php   Imágenes por producto
│   ├── CategoriaController.php      CRUD de categorías
│   ├── CarritoController.php        Carrito
│   ├── ProductoFavoritoController.php
│   ├── UserController.php           Usuarios
│   ├── RoleController.php           Roles y permisos
│   ├── AjusteController.php         Configuración del sitio
│   ├── AdminController.php
│   └── DashboardController.php
└── Models/                          Product, ProductImage, Categoria,
                                     Carrito, ProductoFavorito, Ajuste, User

resources/views/
├── web/                             Catálogo, detalle, búsqueda, carrito, favoritos
├── admin/                           Productos, categorías, usuarios, roles, ajustes
└── layouts/                         Plantillas base (web y admin)
```

## Cómo ejecutarlo

Requisitos: **PHP 8.2 o superior**, **Composer**, **MySQL** y **Node.js**.

```bash
# 1. Dependencias
composer install
npm install

# 2. Configuración
cp .env.example .env
php artisan key:generate
```

Ajustar las credenciales de base de datos en `.env`:

```
DB_DATABASE=ecommerce
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_clave
```

```bash
# 3. Esquema de base de datos
php artisan migrate

# 4. Enlace de almacenamiento (necesario para las imágenes de producto)
php artisan storage:link

# 5. Compilación de assets y servidor
npm run dev
php artisan serve
```

La aplicación queda en `http://localhost:8000`.

> El archivo `.env` no se versiona: contiene credenciales locales. Usa
> `.env.example` como plantilla.

## Autor

Jose Miguel Trujillo — desarrollador backend
[LinkedIn](https://linkedin.com/in/josetrujillot) · [GitHub](https://github.com/Miguel12T)
