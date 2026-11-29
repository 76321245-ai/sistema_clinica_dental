# Frontend

Aquí están las pantallas y los archivos que utiliza el navegador.

| Carpeta o archivo | Contenido |
| --- | --- |
| `resources/views/` | Pantallas y formularios del sistema. |
| `public/css/`, `public/js/` | Estilos y acciones que carga el navegador. |
| `public/img/`, `public/vendor/` | Imágenes, iconos y bibliotecas visuales. |
| `cypress/` | Pruebas de uso del sistema. |
| `package.json` y `vite.config.js` | Herramientas para trabajar con los recursos del frontend. |

Laravel, ubicado en `../backend`, genera las pantallas. Para abrir el sistema completo, sigue la [instalación con Docker](../README.md#instalar-en-tu-pc) desde la raíz del repositorio.

Si vas a desarrollar con Node.js, ejecuta desde esta carpeta:

```bash
npm ci
npm run dev
```

`npm run build` genera los recursos de Vite en `public/build/`. Las pantallas actuales también utilizan archivos de `public/css/` y `public/js/` directamente.
