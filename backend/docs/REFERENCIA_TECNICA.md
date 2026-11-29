# Referencia técnica

Detalles para quienes desarrollan o mantienen el sistema. Para comenzar, consulta el [README](../../README.md).

## API

Las rutas están definidas en [`routes/api.php`](../routes/api.php). Usan el prefijo `/api` y el middleware `auth:sanctum`; la interfaz usa la sesión del navegador. Las operaciones de escritura desde el navegador requieren token CSRF. Una solicitud sin sesión o token válido no podrá operar como usuario autenticado. No se entrega ningún token de API por defecto.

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

CRUD significa listar, crear, ver, actualizar y eliminar con `GET`, `POST`, `GET`, `PUT` y `DELETE`. Algunos identificadores se proporcionan manualmente: odontólogo `O001`, cita `C001`, tratamiento `T001` y pago `P001`. La validación exacta de campos y reglas está en los controladores de [`app/Http/Controllers/Api`](../app/Http/Controllers/Api). Los comprobantes están en `/pagos/{id}/comprobante` y `/pagos/{id}/comprobante/pdf`.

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


## Pruebas

Las pruebas de `backend/tests/Feature` utilizan la base independiente `clinica_testing`. Algunas necesitan registros iniciales y cuentas de los tres roles. No deben ejecutarse contra la base utilizada por la clínica.

La entrega anterior registró 72 pruebas con 893 comprobaciones y otras 5 pruebas de aceptación con 78 comprobaciones. Son resultados históricos del entorno de revisión. Las comprobaciones previas a esta publicación están explicadas en [Validación de la publicación](VALIDACION_PUBLICACION.md).

## Base de datos y campos

Las reglas de los formularios se verifican también en el servidor. El DNI debe tener ocho dígitos y el celular nueve. Las migraciones conservan los ceros iniciales del DNI y los centavos de los importes. Las cuotas admitidas van de 1 a 127. Los pagos y costos deben ser positivos y respetar los límites del campo.
