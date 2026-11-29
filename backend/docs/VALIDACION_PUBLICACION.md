# Comprobaciones antes de publicar

Fecha: 29 de noviembre de 2026.

Se preparó una copia del código actualizado para este repositorio. La instalación existente de Oracle y la base de datos de la computadora no se utilizaron como base de estas pruebas.

## Qué se comprobó

- Construcción de la imagen de producción con PHP 8.3, sin dependencias de desarrollo.
- Sintaxis de 74 archivos PHP y 10 archivos JavaScript.
- Configuración de Docker Compose y de Caddy con un dominio de ejemplo.
- Inicio en un proyecto de Docker aislado, con MySQL 8.4 y una base vacía.
- Aplicación de las 19 migraciones y carga explícita de datos ficticios.
- Inicio de sesión de administrador, odontólogo y paciente; acceso a sus páginas y rechazo de administración de usuarios para los dos últimos roles.
- Conservación del DNI con ceros iniciales, pago de 50,25 con sus centavos y rechazo de importe cero. Los datos de esa comprobación se revirtieron.
- Ausencia de las claves y contraseñas reales del VPS en los archivos preparados para GitHub.

Estas comprobaciones no constituyen una nueva ejecución de toda la suite histórica ni una prueba de carga. Los resultados históricos citados en el README corresponden a la entrega revisada previamente en el entorno de pruebas del proyecto.

## Archivos que quedan fuera

No se publican archivos `.env` privados, contraseñas de demostración, claves SSH, volcados SQL, copias de seguridad, capturas personales, informes de Jira ni documentos de exposición. Los archivos `.env.*.example` contienen únicamente plantillas.

## Reorganización física en Frontend y Backend

El 29 de noviembre de 2026 se trasladaron las pantallas y recursos a `frontend/`, y Laravel, sus pruebas, las guías y la configuración del servidor a `backend/`. La raíz conserva únicamente esas dos carpetas y los archivos compartidos de Git, Docker y configuración.

Se ajustaron el arranque de Laravel, la ubicación de las vistas y archivos públicos, los comprobantes PDF, Docker, Nginx y los comandos de desarrollo. Las comprobaciones de esta reorganización fueron:

- Construcción de las imágenes para uso local y producción.
- Instalación de las dependencias del frontend desde su archivo de versiones y compilación con Vite.
- Tres pruebas de estructura aprobadas, con once comprobaciones: rutas, vistas y servicio de PDF.
- Inicio de los servicios con una base nueva y carga de ejemplos ficticios.
- Inicio de sesión y navegación de los tres roles.
- Consultas de citas, pagos y pacientes a la API usando sesión, según los permisos de cada rol.
- Descarga de CSS, JavaScript, logo e iconos desde las nuevas rutas.
- Generación de un comprobante PDF desde las vistas del frontend.
- Revisión de enlaces de las guías y exclusión de dependencias instaladas, archivos privados y recursos generados del commit.

## Cuentas de prueba para la instalación local

Se añadió una carga opcional de ejemplos mediante `LocalDemoSeeder` y se simplificó el README con sus tres cuentas públicas de prueba. La plantilla de Docker local usa `APP_ENV=local`; la de producción conserva su configuración independiente y sus claves privadas.

Se comprobó la creación de los ejemplos en una base nueva y el inicio de sesión de los tres perfiles con las contraseñas documentadas. Las cinco pruebas de estructura y protección de la carga local pasaron con quince comprobaciones. Se verificó que la carga pública se rechace tanto en producción como para un dominio de Internet. No se cambiaron los accesos de Oracle.
