# Backend

Aquí están las reglas de funcionamiento, los accesos y la base de datos.

| Carpeta o archivo | Contenido |
| --- | --- |
| `app/` | Controladores, modelos y validaciones. |
| `routes/` | Páginas y operaciones disponibles. |
| `database/` | Creación de tablas y datos ficticios opcionales. |
| `config/`, `bootstrap/` | Configuración y arranque de Laravel. |
| `storage/` | Archivos y registros de cada instalación. |
| `tests/` | Pruebas del funcionamiento. |
| `docker/` | Configuración del servidor y de HTTPS. |
| `docs/` | Guías de despliegue, API y mantenimiento. |
| `composer.json`, `artisan` | Dependencias y comandos de PHP. |

Para instalar con Docker, ejecuta los comandos del [README principal](../README.md) desde la raíz del repositorio. Docker conecta este backend con las pantallas y archivos de `../frontend`.

Para desarrollo directo con PHP 8.3 y Composer, los comandos `composer install` y `php artisan ...` se ejecutan dentro de esta carpeta. Esa modalidad necesita su propio archivo `backend/.env` y una base configurada; las instrucciones generales recomiendan Docker.
