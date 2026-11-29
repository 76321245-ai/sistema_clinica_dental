<div align="center">

<img src="frontend/public/img/logo-clinica.svg" alt="Logo de Clínica Dental" width="88" />

# Clínica Dental

**Pacientes, citas y pagos en un solo lugar.**

![Laravel](https://img.shields.io/badge/Laravel-13-EF4444?style=flat-square)
![Docker](https://img.shields.io/badge/Docker-incluido-2496ED?style=flat-square)

[Instalar](#instalar-en-tu-pc) · [Cuentas de prueba](#cuentas-de-prueba) · [Carpetas](#carpetas-del-proyecto) · [Servidor](backend/docs/DESPLIEGUE.md)

</div>

---

## ¿Para qué sirve?

Este sistema ayuda a una clínica odontológica a organizar:

- **Pacientes y profesionales:** datos y cuentas de acceso.
- **Citas:** horarios, cambios y cancelaciones.
- **Atención:** historias clínicas, diagnósticos y tratamientos.
- **Pagos:** cuotas, comprobantes y reportes.

## Instalar en tu PC

Necesitas **Git y Docker Desktop**. Abre Docker Desktop antes de empezar. Ejecuta los comandos desde la carpeta principal del proyecto.

### 1. Descargar

```bash
git clone https://github.com/76321245-ai/sistema_clinica_dental.git
cd sistema_clinica_dental
```

### 2. Preparar la configuración

En **Windows PowerShell**:

```powershell
Copy-Item .env.docker.example .env
```

En **macOS o Linux**, usa `cp .env.docker.example .env`.

Abre `.env` con un editor y cambia `DB_PASSWORD` y `DB_ROOT_PASSWORD` por dos contraseñas distintas. Son las claves de la base de datos; para entrar a la pantalla del sistema usarás las cuentas de prueba de abajo.

Conserva `APP_ENV=local` y `APP_URL=http://127.0.0.1:8000`, que ya vienen en la plantilla.

### 3. Preparar el sistema

```bash
docker compose build
docker compose run --rm --no-deps app php artisan key:generate --show
```

Copia la clave que aparece, incluido `base64:`, y pégala después de `APP_KEY=` en `.env`. Guarda el archivo.

### 4. Iniciar y cargar los ejemplos

```bash
docker compose up -d
docker compose logs -f app
```

Espera a ver **ready to handle connections**. Pulsa **Ctrl+C** para salir del registro; el sistema seguirá encendido. Después, crea las cuentas y los datos ficticios:

```bash
docker compose exec app php artisan db:seed --class=LocalDemoSeeder
```

Este paso carga pacientes, profesionales, citas y otros ejemplos para que puedas probar las pantallas.

### 5. Entrar

Abre **[http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)** y usa una de estas cuentas.

## Cuentas de prueba

Estas cuentas se crean en **tu instalación local** al ejecutar el comando del paso 4.

| Perfil | Correo | Contraseña | Qué puedes probar |
| --- | --- | --- | --- |
| **Administrador** | `admin@clinica.test` | `DemoAdmin2026!` | Todos los módulos y la gestión de usuarios. |
| **Odontólogo** | `odontologo@clinica.test` | `DemoOdonto2026!` | Atención, citas y operaciones permitidas. |
| **Paciente** | `paciente@clinica.test` | `DemoPaciente2026!` | Sus propias citas, pagos e información habilitada. |

**Para empezar, entra como administrador.** Copia el correo y la contraseña tal como aparecen. Respeta las mayúsculas de la contraseña.

Los ejemplos son ficticios. Si esas cuentas ya existían, se conserva su contraseña anterior. La carga de estas contraseñas públicas está limitada al entorno local.

La [demostración de Oracle](https://clinica-dental-obd.duckdns.org) tiene accesos privados que se comparten por separado.

## Carpetas del proyecto

```text
sistema_clinica_dental/
├── frontend/                 Lo que ves y utilizas
│   ├── resources/views/     Pantallas y formularios
│   ├── public/              Estilos, JavaScript, imágenes e iconos
│   └── cypress/             Pruebas desde el navegador
├── backend/                  Lo que hace funcionar el sistema
│   ├── app/                 Reglas, permisos y operaciones
│   ├── database/            Tablas y datos de ejemplo
│   ├── routes/              Páginas y operaciones disponibles
│   ├── tests/               Pruebas del funcionamiento
│   ├── docker/              Configuración del servidor
│   └── docs/                Guías para continuar
└── Archivos compartidos      README, Git, Docker y plantillas de configuración
```

El **Frontend** muestra el formulario de una cita. El **Backend** comprueba sus datos y la guarda. Ambas carpetas forman un solo sistema.

## ¿Cómo se conecta todo?

```mermaid
flowchart LR
    U["Usuario"] -->|"Usa las pantallas"| F["Frontend: pantallas y formularios"]
    F -->|"Envía los datos"| B["Backend: Laravel"]
    B -->|"Consulta y guarda"| D[("Base de datos: MySQL")]
    D -->|"Entrega la información"| B
    B -->|"Devuelve el resultado"| F
```

**Ejemplo:** eliges un horario en el frontend; el backend comprueba si está disponible y guarda la cita en MySQL. Después, la pantalla muestra el resultado.

## Después de instalar

| Quiero… | Comando |
| --- | --- |
| Encender el sistema | `docker compose up -d` |
| Detenerlo | `docker compose stop` |
| Ver su estado | `docker compose ps` |
| Ver errores | `docker compose logs --tail 50 app` |
| Descargar cambios | `git pull` y luego `docker compose up -d --build` |

Los datos se conservan al detener el sistema. **`docker compose down -v` borra la base de esta instalación.**

## Si algo no funciona

- **No abre:** comprueba que Docker Desktop esté abierto y revisa `docker compose ps`.
- **No puedes entrar:** confirma que ejecutaste el paso 4 y copiaste bien las credenciales.
- **No se crean las cuentas de prueba:** revisa `APP_ENV=local` y la dirección local en `.env`; después ejecuta `docker compose up -d --force-recreate app` y repite la carga de ejemplos.
- **No llegan correos:** la recuperación está en modo de prueba y registra el enlace localmente. El envío real requiere configurar un servicio de correo.

## Más información

[Frontend](frontend/README.md) · [Backend](backend/README.md) · [Instalar en un servidor](backend/docs/DESPLIEGUE.md) · [Ayuda técnica](backend/docs/REFERENCIA_TECNICA.md)

Las claves de `.env`, los accesos del servidor y las copias de la base se guardan de forma privada.
