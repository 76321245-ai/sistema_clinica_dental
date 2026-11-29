<div align="center">

<img src="public/img/logo-clinica.svg" alt="Logo de Clínica Dental" width="88" />

# Clínica Dental

### Pacientes, citas y pagos en un solo lugar

Un sistema web para organizar la atención de una clínica odontológica.

![Laravel 13](https://img.shields.io/badge/Laravel-13-EF4444?style=flat-square)
![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square)
![MySQL 8](https://img.shields.io/badge/MySQL-8-00758F?style=flat-square)
![Docker](https://img.shields.io/badge/Docker-incluido-2496ED?style=flat-square)

[Ver demostración](https://clinica-dental-obd.duckdns.org) · [Instalar en mi PC](#instalar-en-tu-pc) · [Frontend y Backend](#frontend-y-backend) · [Instalar en un servidor](docs/DESPLIEGUE.md)

</div>

---

## ¿Qué puedes hacer?

| Área | Para qué sirve |
| --- | --- |
| **Inicio** | Ver un resumen de la actividad y las próximas citas. |
| **Pacientes y profesionales** | Registrar sus datos y mantenerlos actualizados. |
| **Agenda** | Programar, reprogramar y cancelar citas. |
| **Atención clínica** | Consultar historias, registrar diagnósticos y tratamientos. |
| **Pagos y reportes** | Registrar cuotas, emitir comprobantes y consultar ingresos. |
| **Usuarios** | Administrar las cuentas y sus permisos. |

La [demostración en Internet](https://clinica-dental-obd.duckdns.org) utiliza **datos ficticios**. Las credenciales se comparten de forma privada.

## Frontend y Backend

El sistema tiene dos partes que trabajan juntas:

| Frontend | Backend |
| --- | --- |
| **Lo que ves y utilizas.** Pantallas, botones, formularios, colores e iconos. | **Lo que procesa la información.** Accesos, validaciones, citas, pagos y almacenamiento. |
| Blade, HTML, CSS y JavaScript. | Laravel, PHP y MySQL. |

### Frontend · interfaz del sistema

```text
resources/
├── views/                 Pantallas de cada módulo
│   ├── auth/              Inicio de sesión y recuperación
│   ├── layouts/           Menú y diseño compartido
│   ├── pacientes/         Gestión de pacientes
│   ├── citas/             Agenda de citas
│   ├── historial/         Información clínica
│   └── ...                Tratamientos, pagos y otros módulos
├── css/                   Estilos de desarrollo
└── js/                    Código de desarrollo

public/
├── css/                   Estilos que carga el navegador
├── js/                    Acciones de los formularios y tablas
├── img/                   Logo e imágenes
└── vendor/                Iconos y archivos de otras bibliotecas

cypress/e2e/               Pruebas de uso desde el navegador
```

### Backend · funcionamiento y datos

```text
app/
├── Http/Controllers/      Procesa las solicitudes de cada módulo
├── Http/Middleware/       Comprueba quién puede entrar
├── Models/                Trabaja con los registros de la base
├── Rules/                 Reglas para validar los datos
├── Providers/             Configuración de servicios
└── Support/               Ayudas compartidas, como búsquedas

routes/                    Define las páginas y operaciones disponibles
database/
├── migrations/            Crea y actualiza las tablas
├── seeders/               Carga opcional de datos de demostración
└── factories/             Genera datos para pruebas

bootstrap/                 Prepara el arranque de Laravel
config/                    Configuración del sistema
storage/                   Archivos y registros de la instalación
tests/                     Pruebas del funcionamiento y las validaciones
docker/                    Configuración para ejecutar y publicar el sistema
```

Las carpetas se agrupan aquí por su función. En el repositorio conservan las rutas que utiliza Laravel. Los archivos `Dockerfile`, `docker-compose.yml` y `compose.production.yaml` están en la raíz; las guías se encuentran en [`docs/`](docs/).

**Ejemplo:** al guardar una cita, el Frontend muestra el formulario; el Backend comprueba los datos y el horario, guarda la cita y devuelve el resultado a la pantalla.

## ¿Quién utiliza el sistema?

| Rol | Función principal |
| --- | --- |
| **Administrador** | Gestiona la clínica y las cuentas de usuario. |
| **Odontólogo** | Trabaja con pacientes, atención clínica, citas y operaciones permitidas. |
| **Paciente** | Consulta su propia información dentro de los accesos habilitados. |

Cada persona necesita una cuenta. Para vincular un usuario con un paciente u odontólogo, primero debe existir su registro en el sistema.

## Instalar en tu PC

Necesitas **Git y Docker Desktop abierto**. Docker prepara PHP, MySQL y el servidor web.

### 1. Descargar el proyecto

```bash
git clone https://github.com/76321245-ai/sistema_clinica_dental.git
cd sistema_clinica_dental
```

### 2. Preparar la configuración

En **PowerShell de Windows**:

```powershell
Copy-Item .env.docker.example .env
```

<details>
<summary>¿Usas macOS o Linux?</summary>

```bash
cp .env.docker.example .env
```

</details>

Abre `.env` y elige dos contraseñas distintas para `DB_PASSWORD` y `DB_ROOT_PASSWORD`. Este archivo contiene las claves de tu instalación: mantenlo privado.

### 3. Construir y generar la clave

```bash
docker compose build
docker compose run --rm --no-deps app php artisan key:generate --show
```

Copia el resultado completo, que comienza por `base64:`, y guárdalo en `APP_KEY` dentro de `.env`.

### 4. Iniciar y crear tu cuenta

```bash
docker compose up -d
docker compose logs -f app
```

Espera a que termine el arranque y sal del registro con **Ctrl+C**. Después, crea la primera cuenta administradora:

```bash
docker compose exec app php artisan clinica:crear-admin
```

El comando pide nombre, correo y una contraseña de al menos 12 caracteres.

### 5. Abrir el sistema

**[http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)**

Entra con la cuenta que acabas de crear. La instalación comienza vacía: registra profesionales y pacientes antes de crear citas.

> **Primer inicio:** Docker descarga e instala varios componentes. Puede tardar más que los siguientes arranques.

## Comandos del día a día

| Quiero… | Comando |
| --- | --- |
| Iniciar el sistema | `docker compose up -d` |
| Ver si está funcionando | `docker compose ps` |
| Consultar errores | `docker compose logs --tail 50 app` |
| Detenerlo | `docker compose stop` |
| Aplicar cambios del código | `git pull` y después `docker compose up -d --build` |

Los datos se conservan en los volúmenes de Docker. **`docker compose down -v` borra esos datos.**

## Usarlo en un servidor

La configuración para Internet añade **HTTPS**, un dominio y límites de memoria y registros. La instalación local y la del servidor tienen sus propios archivos de configuración.

**[Seguir la guía de despliegue →](docs/DESPLIEGUE.md)**

El correo de recuperación está en modo de prueba: el enlace se registra localmente. Para enviar mensajes reales se debe configurar un servicio de correo de forma privada.

## Guías para continuar

| Guía | Qué encontrarás |
| --- | --- |
| [Despliegue](docs/DESPLIEGUE.md) | Dominio, HTTPS y demostración en un servidor. |
| [Referencia técnica](docs/REFERENCIA_TECNICA.md) | API, copias de seguridad, problemas frecuentes y pruebas. |
| [Validación de la publicación](docs/VALIDACION_PUBLICACION.md) | Comprobaciones realizadas antes de subir el código. |

<details>
<summary><strong>Si el sistema no abre</strong></summary>

1. Comprueba que Docker Desktop esté abierto.
2. Ejecuta `docker compose ps` y consulta los registros de `app` y `db`.
3. Revisa las contraseñas y la clave `APP_KEY` en `.env`.
4. Si el puerto 8000 está ocupado, cambia `APP_PORT` y `APP_URL` antes de iniciar.

Más ayuda en la [referencia técnica](docs/REFERENCIA_TECNICA.md#solución-de-problemas).

</details>

---

<div align="center">

**Clínica Dental** · Organización de la atención odontológica

</div>
