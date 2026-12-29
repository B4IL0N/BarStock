# Bar Stock

Aplicación web para gestionar el stock de un bar de copas: productos, categorías y cócteles con sus recetas.

Proyecto Intermodular de 2º DAW · Desarrollo Web en Entorno Servidor  
Autor: Jesús Herrera Bailón

## Tecnologías

- PHP 8.6 y Laravel 13
- Blade como motor de plantillas (MPA renderizada en el servidor)
- MySQL / MariaDB (XAMPP)

## Funcionalidades

- CRUD de productos, categorías y cócteles con validación en el servidor.
- Relación 1:N categorías → productos. El listado de productos muestra la categoría de cada uno.
- Relación N:M cócteles ↔ productos. La tabla pivote guarda los ml de cada ingrediente.
- Borrado con dependencias:
  - Una categoría con productos no se puede borrar.
  - Un producto usado en algún cóctel no se puede borrar.
  - Al borrar un cóctel se borra su receta.
- Login con rutas protegidas y cierre de sesión.
- Búsqueda por nombre, filtro por categoría y paginación.
- Mensajes de confirmación (flash).
- Aviso de los productos con stock por debajo del mínimo.

## Puesta en marcha

Requisitos: PHP 8.3 o superior, Composer y MySQL.

```
composer install
copy .env.example .env
php artisan key:generate
```

Crear la base de datos:

```sql
CREATE DATABASE bar_stock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Crear las tablas, cargar los datos de prueba y arrancar el servidor:

```
php artisan migrate --seed
php artisan serve
```

La aplicación queda en http://127.0.0.1:8000.

Usuario de prueba: `encargado@bar.test` / `barcopas`

También se puede levantar la base de datos desde cero con los scripts de `database/sql`, ejecutados en este orden:

1. `01_creacion_tablas.sql`: crea la base de datos `bar_stock` y sus tablas.
2. `02_datos_prueba.sql`: inserta los mismos datos de prueba que los seeders.

## Estructura

| Carpeta | Contenido |
|---|---|
| `routes/web.php` | Rutas de la aplicación |
| `app/Http/Controllers` | Controladores: `ProductoController`, `CategoriaController`, `CoctelController`, `AuthController` |
| `app/Models` | Modelos Eloquent: `Producto`, `Categoria`, `Coctel` |
| `resources/views` | Vistas Blade |
| `database/migrations` | Creación de las tablas |
| `database/seeders` | Datos de prueba |
| `database/sql` | Scripts SQL de creación de tablas y de datos de prueba |
| `lang/es` | Mensajes de validación en español |
| `public/css` | Hoja de estilos |
