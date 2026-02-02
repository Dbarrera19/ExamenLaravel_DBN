# Sistema de Blog Laravel - ExamenLaravelDBN

## Descripción del Proyecto

Sistema de blog desarrollado en Laravel con modelos relacionados (User, Post, Comment) que implementa:
- **Relaciones entre modelos**: Un usuario tiene muchos posts y comentarios, un post tiene muchos comentarios
- **Factories y Seeders**: Generación de datos de prueba realistas con Faker
- **Eager Loading**: Consultas optimizadas con carga ansiosa
- **Controlador**: Gestión de la lógica de negocio con eager loading
- **Vistas responsivas**: Interfaz moderna y atractiva

## Estructura del Proyecto

### Modelos (Models)
- **User** (`app/Models/User.php`)
  - Relación: `hasMany(Post)` - Un usuario tiene muchos posts
  - Relación: `hasMany(Comment)` - Un usuario tiene muchos comentarios

- **Post** (`app/Models/Post.php`)
  - Relación: `belongsTo(User)` - Un post pertenece a un usuario
  - Relación: `hasMany(Comment)` - Un post tiene muchos comentarios

- **Comment** (`app/Models/Comment.php`)
  - Relación: `belongsTo(Post)` - Un comentario pertenece a un post
  - Relación: `belongsTo(User)` - Un comentario pertenece a un usuario

### Migraciones (Migrations)
- `create_posts_table` - Tabla de posts con campos: id, user_id, title, content, timestamps
- `create_comments_table` - Tabla de comentarios con campos: id, post_id, user_id, content, timestamps

### Factories
- **UserFactory** - Genera usuarios con datos ficticios usando Faker
- **PostFactory** - Genera posts asociados a usuarios con títulos y contenido aleatorio
- **CommentFactory** - Genera comentarios asociados a posts y usuarios con contenido aleatorio

### Seeders
- **DBN_BlogSeeder** (`database/seeders/DBN_BlogSeeder.php`)
  - Crea 5 usuarios
  - Cada usuario crea 2 posts
  - Cada post tiene 3 comentarios del usuario creador
  - Cada post recibe 2 comentarios adicionales de otros usuarios
  - Total: ~50 registros entre usuarios, posts y comentarios

### Controlador
- **BlogDBN_Controller** (`app/Http/Controllers/BlogDBN_Controller.php`)
  - `index()`: Obtiene todos los posts con eager loading de usuario y comentarios
  - `show()`: Obtiene un post específico con todos sus comentarios y autores

### Vistas (Blade)
- **posts_DBN.blade.php** - Listado de todos los posts con vista previa y comentarios
- **post_detail_DBN.blade.php** - Vista detallada de un post individual

### Rutas
```php
GET  /                     → BlogDBN_Controller@index (Listado de posts)
GET  /post/{post}          → BlogDBN_Controller@show  (Detalle de post)
```

## Requisitos

- PHP 8.1+
- Composer
- Laravel 12+
- SQLite (base de datos por defecto)

## Instalación y Uso

### 1. Instalar dependencias
```bash
cd c:\Users\CampusFP\Desktop\Daniel_Barrera\Laravel\ExamenLaravel2_DBN\ExamenLaravelDBN
composer install
```

### 2. Ejecutar migraciones y seeders
```bash
php artisan migrate:fresh --seed
```

Este comando:
- Elimina todas las tablas
- Recrea las migraciones
- Ejecuta el seeder DBN_BlogSeeder con datos de prueba

### 3. Iniciar el servidor
```bash
php artisan serve
```

El servidor estará disponible en: **http://127.0.0.1:8000**

### 4. Acceder a la aplicación
- Abre tu navegador web
- Navega a `http://127.0.0.1:8000`
- Verás el listado de todos los posts con sus comentarios

## Características Principales

### Eager Loading
Se utiliza eager loading para optimizar las consultas a la base de datos:

```php
// En el controlador
$posts = Post::with(['user', 'comments.user'])->get();
// Esto carga: posts → usuarios → comentarios → autores de comentarios
// En una sola consulta a la BD (N+1 Query Solution)
```

### Datos de Prueba Realistas
Utiliza Faker para generar:
- Nombres de usuarios aleatorios
- Títulos y contenidos de posts realistas
- Comentarios variados y contenido completo

### Interfaz Moderna
- Diseño responsivo con CSS personalizado
- Gradientes modernos
- Cards interactivas con hover effects
- Visualización clara de relaciones entre datos

## Información de la Base de Datos

Después de ejecutar `php artisan migrate:fresh --seed`, la BD contiene:

| Tabla | Registros | Descripción |
|-------|-----------|-------------|
| users | 5 | Usuarios del sistema |
| posts | 10 | Posts creados por usuarios |
| comments | 50+ | Comentarios en los posts |

## Archivos Importantes

| Ruta | Descripción |
|------|-------------|
| `app/Models/` | Modelos con relaciones |
| `database/migrations/` | Migraciones de BD |
| `database/factories/` | Factories para datos |
| `database/seeders/DBN_BlogSeeder.php` | Seeder principal |
| `app/Http/Controllers/BlogDBN_Controller.php` | Controlador con eager loading |
| `resources/views/posts_DBN.blade.php` | Vista con DBN en nombre |
| `resources/views/post_detail_DBN.blade.php` | Detalle de post |
| `routes/web.php` | Rutas de la aplicación |

## Comandos Útiles

```bash
# Recrear la BD con datos de prueba
php artisan migrate:fresh --seed

# Ver la BD en tiempo real
php artisan tinker
>>> Post::with(['user', 'comments.user'])->first();

# Acceder a consultas optimizadas
>>> $posts = Post::with(['user', 'comments.user'])->get();
>>> echo $posts->count(); // Muestra número de posts

# Detener el servidor
# Presiona Ctrl+C en la terminal
```

## Pruebas Realizadas

✅ Migraciones creadas correctamente
✅ Modelos con relaciones funcionando
✅ Factories generando datos realistas
✅ Seeders cargando datos correctamente
✅ Eager loading optimizando consultas
✅ Controlador mostrando datos con relaciones
✅ Vistas renderizando correctamente
✅ Servidor iniciado correctamente con `php artisan serve`
✅ Navegación entre listado y detalle funcionando

## Autor
Daniel Barrera (DBN)

## Proyecto
ExamenLaravelDBN - Sistema de Blog con Laravel

## Fecha
Febrero 2, 2026
