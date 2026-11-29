# Instalar la demostración en un servidor

La configuración de producción reproduce la instalación de demostración: Laravel, MySQL 8.4, Nginx y Caddy para HTTPS. No incluye claves ni datos de la instancia existente. Para una PC, sigue la instalación local del [README](../../README.md).

Ejecuta los comandos de esta guía desde la raíz del repositorio, donde están los archivos de Docker Compose.

## Antes de comenzar

- Tener Docker Engine y Docker Compose instalados en un servidor de 64 bits.
- Crear el subdominio de DuckDNS y apuntarlo a la IP pública del servidor.
- Permitir las conexiones TCP 80 y 443 en el proveedor y en el firewall del servidor. MySQL no se publica en Internet.
- Mantener el plan y los recursos dentro de los límites gratuitos de la cuenta si se usa Oracle Always Free. Este repositorio no crea recursos de Oracle ni activa servicios de pago.

## Preparar las claves

```bash
cp .env.production.example .env
```

Edita `.env`: elige dos contraseñas distintas para `DB_PASSWORD` y `DB_ROOT_PASSWORD`; configura `CLINICA_DOMAIN`, `APP_URL` y `SANCTUM_STATEFUL_DOMAINS` con tu dominio. Conserva `APP_DEBUG=false` y `SESSION_SECURE_COOKIE=true`. No publiques este archivo.

```bash
docker compose -f compose.production.yaml build app
docker compose -f compose.production.yaml run --rm --no-deps app php artisan key:generate --show
```

Copia la clave que comienza por `base64:` a `APP_KEY` en `.env`. Guarda ese archivo en un lugar privado: cada instalación necesita su propia clave.

## Iniciar el sistema

```bash
docker compose -f compose.production.yaml up -d db app web proxy
docker compose -f compose.production.yaml logs --tail 50 app proxy
docker compose -f compose.production.yaml exec app php artisan clinica:crear-admin
```

El primer inicio crea las tablas y aplica las correcciones del esquema. El comando final pide los datos de la primera cuenta administradora. No existen contraseñas predeterminadas.

Abre `https://tu-subdominio.duckdns.org`. Caddy solicita el certificado y lo renueva mientras el dominio y los puertos sigan disponibles. Su almacenamiento debe conservarse en los volúmenes de Docker.

## Datos ficticios opcionales

Para una exposición, puedes usar `DeploymentDemoSeeder`: crea seis pacientes ficticios, dos profesionales y ejemplos de citas, historias, diagnósticos, tratamientos y pagos. No importa la base de datos de otra instalación.

Crea, de forma privada, `demo-credentials.private.json` en la raíz. Su contenido debe ser un objeto JSON con las claves `administrador`, `odontologo` y `paciente`, y una contraseña larga y distinta para cada una. No uses las contraseñas de la demostración existente ni publiques este archivo.

```bash
chmod 600 .env demo-credentials.private.json
docker compose -f compose.production.yaml run --rm seed
```

Las cuentas son `admin@clinica.test`, `odontologo@clinica.test` y `paciente@clinica.test`. El sembrado conserva los registros ya existentes; no restablece las contraseñas de cuentas previamente creadas. Úsalo en una instalación nueva de demostración, sin datos reales.

## Cuidados básicos

- El correo de recuperación queda en el registro local. Para enviarlo de verdad hace falta configurar SMTP de forma privada.
- La configuración limita memoria y tamaño de registros. Un servidor pequeño sirve para demostrar el sistema, sin prometer capacidad para muchos usuarios simultáneos.
- Después de actualizar la imagen de la aplicación, ejecuta `docker compose -f compose.production.yaml up -d --build app` y `docker compose -f compose.production.yaml restart web`.
- Conserva los volúmenes de la base y de Caddy. `down -v` borra los datos persistentes.
- Guarda las copias de seguridad fuera del repositorio y del directorio público de la aplicación.
- Si cambia la IP pública del servidor, actualiza DuckDNS. El token de DuckDNS no es necesario para la configuración de HTTPS incluida.

La instalación local y la de producción son alternativas. Si se ejecutan en la misma computadora, deben usar nombres de proyecto diferentes mediante `docker compose -p nombre ...`, para evitar compartir contenedores o volúmenes.
