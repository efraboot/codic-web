# CODIC · Web completa

Sitio de la Corporación de Desarrollo Integral y Competitividad (CODIC).

- **Web pública en GitHub Pages:** https://efraboot.github.io/codic-web/
- **Sitio institucional:** https://corporacioncodic.com/

Incluye historia, identidad institucional, misión y visión, objetivos, fundador, proyectos de abonos orgánicos, galerías, la iniciativa Panamá 2027 y contacto. Conserva las interacciones y la portada reencuadrada con tres personas.

## Vista local

Sirve esta carpeta con un servidor estático. No requiere compilación ni dependencias de JavaScript.

## GitHub Pages

Publicación desde la rama `main`, carpeta raíz. `.nojekyll` permite servir los archivos directamente. En el dominio de GitHub, el formulario prepara un correo dirigido a CODIC para que el visitante lo revise y envíe con su propia aplicación de correo; no envía mensajes automáticamente. El botón de aportes conserva WhatsApp.

## cPanel

Respalda la instalación actual y sube `index.html`, `style.css`, `app.js`, `contact.php` y la carpeta `assets` a la raíz del dominio, normalmente `public_html`.

En cPanel, el formulario utiliza `contact.php` y PHP `mail()`, con destino a `codicecuador1994@gmail.com`. Verifica la recepción y la configuración del remitente `web@corporacioncodic.com` en el hosting. Las credenciales de servicios no se incluyen en el repositorio.
