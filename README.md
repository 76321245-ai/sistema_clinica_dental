# Clínica API — gestión odontológica

Aplicación web para administrar pacientes, odontólogos, citas, historiales clínicos, diagnósticos, tratamientos, pagos, usuarios y reportes. Incluye una API JSON utilizada por la interfaz. Desarrollada con Laravel 13, PHP 8.3, MySQL 8, Blade y JavaScript.

La interfaz usa una acción principal por módulo y un menú `···` por registro. El nombre del paciente abre su historial. Pacientes y Citas buscan y paginan desde el servidor; los catálogos pequeños se filtran en el navegador. Inicio muestra únicamente datos reales y próximas citas pendientes o confirmadas.

Para mantener una carga rápida en Windows, PHP y sus dependencias se ejecutan dentro de la imagen de Docker, con OPcache y las cachés de Laravel activadas. Después de editar código PHP, vistas o JavaScript, aplica los cambios con `docker compose up -d --build`. Reiniciar el contenedor sin reconstruir la imagen no actualiza el código PHP. Los datos de MySQL permanecen en el volumen `db_data`.

phpMyAdmin es opcional: actívalo con `docker compose --profile admin up -d` y abre [http://127.0.0.1:8080](http://127.0.0.1:8080). Solicita las credenciales de base de datos configuradas en tu `.env`; no inicia sesión automáticamente. Las pruebas usan la base independiente `clinica_testing`, que debe prepararse antes de ejecutarlas.

> **Dos formas de instalación:** `docker-compose.yml` es para esta PC y publica solo en `127.0.0.1`. `compose.production.yaml` incluye HTTPS para un servidor; consulta [la guía de despliegue](docs/DESPLIEGUE.md). El servidor de demostración contiene datos ficticios. Nunca publiques respaldos reales ni archivos `.env`.

## Arquitectura

Este diagrama usa [Mermaid](https://mermaid.js.org/) y se renderiza directamente en GitHub:

```mermaid
flowchart LR
    U[Usuario en navegador] -->|HTTP localhost:8000| N[Nginx]
    N -->|PHP-FPM| L[Laravel 13]
    L -->|Eloquent| M[(MySQL 8)]
    L -->|Blade y API JSON| N
    L -->|archivos y registros| V[(Volumen app_storage)]
    M -->|datos persistentes| D[(Volumen db_data)]
```

El navegador carga las vistas Blade y llama a `/api` con la misma sesión. Nginx entrega los archivos públicos y envía las solicitudes PHP a Laravel. Docker conserva base de datos y almacenamiento en volúmenes independientes.

## Instalación rápida con Docker

Solo se necesita [Docker Desktop](https://www.docker.com/products/docker-desktop/) en funcionamiento y Git. No hace falta instalar PHP, Composer, Node ni MySQL en la computadora.

1. Clona el proyecto y entra a la carpeta:

   ```bash
   git clone https://github.com/76321245-ai/sistema_clinica_dental.git
   cd sistema_clinica_dental
   ```

2. Copia `.env.docker.example` a `.env`:

   **Windows PowerShell:**

   ```powershell
   Copy-Item .env.docker.example .env
   ```

   **macOS/Linux:**

   ```bash
   cp .env.docker.example .env
   ```

3. Abre `.env` en un editor. Sustituye `DB_PASSWORD` y `DB_ROOT_PASSWORD` por dos contraseñas propias distintas. No uses espacios ni el carácter `#` sin comillas. Mantén este archivo privado.

4. Construye la imagen y genera una clave Laravel:

   ```bash
   docker compose build
   docker compose run --rm --no-deps app php artisan key:generate --show
   ```

   Copia el valor completo que empieza por `base64:` y pégalo en `APP_KEY=` de `.env`. Guarda el archivo. La clave debe conservarse para poder leer sesiones y datos cifrados existentes.

5. Inicia los contenedores:

   ```bash
   docker compose up -d
   docker compose ps
   ```

   En el primer arranque, MySQL crea una base vacía y Laravel ejecuta las migraciones. Espera a que `app`, `web` y `db` aparezcan activos. Si tarda, consulta `docker compose logs -f app db` y sal con Ctrl+C.

6. Crea la primera cuenta administradora. El comando solicita nombre, correo y contraseña de forma interactiva; esta última debe tener al menos 12 caracteres:

   ```bash
   docker compose exec app php artisan clinica:crear-admin
   ```

7. Abre [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login) e inicia sesión con el correo y la contraseña recién elegidos. La base comienza vacía; registra primero odontólogos y pacientes para poder crear citas.

En Windows, macOS y Linux se usan los mismos comandos `docker compose` después de copiar el archivo. Si el puerto 8000 está ocupado, cambia `APP_PORT` y `APP_URL` en `.env` (por ejemplo, `APP_PORT=8001` y `APP_URL=http://127.0.0.1:8001`) antes de iniciar.

## Qué hace cada módulo

| Módulo | Uso principal |
| --- | --- |
| Dashboard | Resumen de la actividad de la clínica. |
| Pacientes | Registrar y actualizar datos de contacto. |
| Odontólogos | Registrar profesionales, especialidad y tarifa. |
| Citas | Programar, reprogramar y cancelar citas entre paciente y odontólogo. |
| Historial clínico | Registrar antecedentes, alergias, observaciones y diagnósticos. |
| Tratamientos | Asociar tratamientos y costos a una cita. |
| Pagos | Registrar cuotas, método e importe; emitir comprobante HTML o PDF. |
| Reportes | Consultar pacientes, citas e ingresos; exportar PDF. |
| Usuarios | Administrar cuentas y roles. |

Los roles son `administrador`, `odontologo` y `paciente`. El administrador tiene acceso a Usuarios; administrador y odontólogo pueden abrir Pacientes, Odontólogos, Tratamientos y Reportes. Las demás pantallas requieren inicio de sesión. No hay registro público. Para crear odontólogos o pacientes como usuarios, primero registra la entidad correspondiente y luego vincúlala desde Usuarios.

## API

Las rutas están definidas en [`routes/api.php`](routes/api.php). Usan el prefijo `/api` y el middleware `auth:sanctum`; la interfaz usa la sesión del navegador. Las operaciones de escritura desde el navegador requieren token CSRF. Una solicitud sin sesión o token válido no podrá operar como usuario autenticado. No se entrega ningún token de API por defecto.

| Recurso | Rutas principales |
| --- | --- |
| Pacientes | `GET/POST /api/pacientes`, `GET/PUT/DELETE /api/pacientes/{id}` |
| Odontólogos | `GET/POST /api/odontologos`, `GET/PUT/DELETE /api/odontologos/{id}` |
| Citas | CRUD `/api/citas`; `PATCH /api/citas/{id}/cancelar`, `PATCH /api/citas/{id}/reprogramar` |
| Historiales | `GET/POST /api/historiales`, `GET/PUT/DELETE /api/historiales/{id}`, `GET /api/historiales/paciente/{idpaciente}` |
| Diagnósticos | `POST /api/diagnosticos`, `DELETE /api/diagnosticos/{id}` |
| Tratamientos | CRUD `/api/tratamientos` |
| Pagos | CRUD `/api/pagos` |
| Reportes | `GET /api/reportes/pacientes`, `/citas`, `/ingresos` |
| Usuarios | CRUD `/api/usuarios` (administrador) |

CRUD significa listar, crear, ver, actualizar y eliminar con `GET`, `POST`, `GET`, `PUT` y `DELETE`. Algunos identificadores se proporcionan manualmente: odontólogo `O001`, cita `C001`, tratamiento `T001` y pago `P001`. La validación exacta de campos y reglas está en los controladores de [`app/Http/Controllers/Api`](app/Http/Controllers/Api). Los comprobantes están en `/pagos/{id}/comprobante` y `/pagos/{id}/comprobante/pdf`.

## Operación y datos

```bash
# Ver el estado y los registros
docker compose ps
docker compose logs -f app

# Detener y volver a iniciar sin borrar la base
docker compose down
docker compose up -d

# Actualizar tras descargar cambios
git pull
docker compose up -d --build

```

Los datos de MySQL se conservan en el volumen `db_data` y los archivos de Laravel en `app_storage`. **`docker compose down -v` elimina esos volúmenes y todos los datos de la instalación.** Para respaldar la base:

```bash
docker compose exec -T db sh -c 'exec mysqldump -u root -p"$MYSQL_ROOT_PASSWORD" clinica' > clinica_respaldo.sql
```

Guarda el respaldo fuera del repositorio y con acceso restringido: puede contener información personal y clínica. Para restaurarlo en una instalación vacía, usa un cliente MySQL o `docker compose exec -T db mysql -u clinica -p clinica < clinica_respaldo.sql` (pedirá la contraseña). No importes `clinica_backup.sql` ni `database/clinica.sql` para instalar desde GitHub: son respaldos locales excluidos de la publicación.

## Solución de problemas

- **No abre la web:** comprueba que Docker Desktop esté iniciado y revisa `docker compose ps` y `docker compose logs app web db`. Confirma que `APP_URL` corresponda al puerto publicado.
- **Error de conexión a MySQL al arrancar:** espera a que la comprobación de salud de `db` termine y consulta `docker compose logs db`. Tras cambiar contraseñas de una base ya creada, también debes actualizar la contraseña del usuario dentro de MySQL; las variables de inicialización solo se aplican a volúmenes nuevos.
- **Error de clave de aplicación:** comprueba que `APP_KEY` en `.env` contiene el valor completo `base64:...` y reinicia con `docker compose up -d --force-recreate app`.
- **No llegan correos de recuperación:** por defecto `MAIL_MAILER=log`; el enlace se registra en `storage/logs` dentro del contenedor. Para envío real, configura un proveedor SMTP en tu `.env` privado.

## Estructura y desarrollo

- `app/`: modelos, controladores y middleware de roles.
- `routes/web.php`: páginas, autenticación y exportaciones.
- `routes/api.php`: endpoints JSON.
- `resources/views/` y `public/js/`: interfaz Blade y JavaScript.
- `database/migrations/`: esquema inicial y cambios posteriores.
- `tests/`: pruebas automatizadas.
- `docker/`, `Dockerfile`, `docker-compose.yml`: PHP-FPM, Nginx y MySQL.

Para desarrollo PHP sin Docker se requieren PHP 8.3+, Composer y MySQL 8. La ruta recomendada para una instalación nueva es Docker. Los archivos `.env`, volcados SQL y documentos de trabajo quedan fuera del repositorio para evitar publicar credenciales y datos de pacientes.

## Cambios de esta versión

- Validación de texto, DNI de ocho dígitos y celular de nueve dígitos en creación y edición.
- Conservación de los ceros iniciales del DNI en instalaciones nuevas.
- Validación de importes, cuotas, costos y conservación de centavos; pagos positivos desde 0,01.
- Restricción de horarios duplicados y correcciones de reprogramación de citas canceladas.
- Correcciones de perfiles, recuperación de contraseña y pruebas de sesión y concurrencia.
- Interfaz y formularios actualizados; cachés de Laravel y OPcache para reducir el trabajo por página.
- Despliegue de demostración con Caddy, HTTPS y límites de memoria y registros.

Las capturas de Jira, informes personales, respaldos y claves del servidor no forman parte del código publicado. La recuperación por correo continúa en modo de registro local hasta configurar SMTP de forma privada.

## Pruebas

Los casos incluidos en `tests/Feature` usan exclusivamente la base `clinica_testing`; algunos requieren datos iniciales de prueba y cuentas de los tres roles. No ejecutar contra la base real. La documentación de la entrega registra 72 pruebas y 893 comprobaciones, más 5 pruebas de aceptación y 78 comprobaciones en el entorno local de revisión. Esa ejecución histórica no sustituye una ejecución en una instalación nueva.
