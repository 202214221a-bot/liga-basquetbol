# 🏀 Liga de Básquetbol

Aplicación web para gestionar una liga de básquetbol: usuarios, equipos, jugadores, partidos, resultados y estadísticas. Proyecto final del curso, desarrollado en equipo con **GitFlow**.

**Versión:** 1.1.0 · **Video de presentación:** [ver el video](https://drive.google.com/drive/folders/1NyOPbmh4WDBmjqajlY9az123ankvO5CK?usp=sharing)

## Objetivo

Que los organizadores de una liga registren equipos, jugadores y partidos en un solo lugar, y que los aficionados consulten la tabla de posiciones, los resultados y el detalle de cada equipo.

## Integrantes

| Integrante | Usuario de GitHub | Historias de usuario |
|---|---|---|
| Nilton Carrasco Ramos | [@202214221a-bot](https://github.com/202214221a-bot) | [#1, #2, ...] |
| Erick Daniel Vargas Gutierrez | [@202214206k-lgtm](https://github.com/202214206k-lgtm) | [#9, #10, ...] |
| Dennys Aroon Puma Quispe | [@201804621A](https://github.com/201804621A) | [#3, ...] |

## Tecnologías

PHP 8.2, Laravel 12, MySQL, Blade, CSS, Git y GitHub (GitFlow, GitHub Projects y pull requests con revisión).

## Funcionalidades

- Registro e inicio de sesión, con rol de **usuario** o **administrador**.
- Gestión de equipos, jugadores y partidos (solo el administrador crea, edita y elimina).
- Búsqueda de equipos por nombre o ciudad y detalle de cada equipo con su plantilla y últimos resultados.
- Filtro de partidos por equipo y por estado.
- Tabla de posiciones con la racha de los últimos cinco resultados y descarga en CSV.
- Equipos favoritos de cada usuario.
- Comparación de dos equipos con su historial de enfrentamientos.
- Perfil de usuario: cambio de nombre y de contraseña.

## Requisitos previos

PHP 8.2 o superior, Composer, MySQL o MariaDB (por ejemplo, con XAMPP) y Git.

## Cómo ejecutar el proyecto

1. Clonar el repositorio:
   ```
   git clone https://github.com/202214221a-bot/liga-basquetbol.git
   cd liga-basquetbol
   ```
2. Instalar las dependencias:
   ```
   composer install
   ```
3. Crear el archivo de configuración y la clave de la aplicación (en CMD de Windows usa `copy` en lugar de `cp`):
   ```
   cp .env.example .env
   php artisan key:generate
   ```
4. Crear una base de datos vacía llamada `basquetbol` (por ejemplo, desde phpMyAdmin, con cotejamiento `utf8mb4_unicode_ci`). Si tu MySQL tiene contraseña, escríbela en `DB_PASSWORD` dentro de `.env`.
5. Crear las tablas:
   ```
   php artisan migrate
   ```
6. Iniciar el servidor y abrir http://127.0.0.1:8000:
   ```
   php artisan serve
   ```
7. Registrarse desde **Regístrate**. Todo usuario nuevo es **usuario** (solo consulta). Para probar las funciones de gestión, marcar a un usuario como administrador:
   ```sql
   UPDATE users SET rol = 'administrador' WHERE email = 'tucorreo@ejemplo.com';
   ```

## Estructura del proyecto

```
routes/web.php                          rutas, agrupadas por acceso (visitante, usuario y administrador)
app/Http/Controllers/                   un controlador por módulo
app/Models/                             User, Equipo, Jugador, Partido y sus relaciones
app/Providers/AppServiceProvider.php    regla de permiso "administrar"
database/migrations/                    tablas de la base de datos
resources/views/                        vistas Blade de cada módulo
public/css/estilos.css                  estilos de la aplicación
doc/practica_liga.md                    documentación técnica de la versión 1.0
```

## Flujo de trabajo del equipo

Se trabajó con **GitFlow** y un tablero de GitHub Projects:

- `main`: solo versiones lanzadas (`v1.0.0`, `v1.1.0`).
- `develop`: integración de las funcionalidades terminadas.
- Una rama por historia de usuario, creada desde `develop` y unida con un pull request.
- `release/x.y.z`: preparación de cada lanzamiento.
- Cada pull request necesita la aprobación de al menos un compañero.
