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
