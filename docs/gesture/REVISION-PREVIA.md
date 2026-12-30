# Primera integración de JV Studio Gesture · revisión previa

**No desplegado. Esperar confirmación final de Josico antes de hacer push, merge, workflow_dispatch o cualquier acción capaz de desplegar producción.** No WEB-03. No cambios en Desktop, Route Partner ni josicovila.com.

## Resultado

- Presentación pública propuesta: `https://josicovila.es/gesture/`.
- Revisión local activa: `http://localhost:4186/gesture/`.
- Catálogo local: `http://localhost:4186/laboratorio-de-apps/`.
- Experiencias: `/gesture/experiencias/` y `/gesture/experiencias/?modo=agarrar`.
- Rama local independiente: `feature/gesture-web-integration`, base `e456b3aa77a260c8537ecd3d6f31eb1584a567f7`, actual main al clonar.
- Copia: `C:\JV-Studio-Gesture\Publicacion-Web-01\josicovila.es`. La copia anterior de `C:\Users\josev\projects\josicovila.es` se conserva sin cambios.

GitHub informa que `JosicoV/josicovila.es` es **público**, aunque el encargo lo llamó privado. No se cambia su visibilidad. El último workflow de despliegue que se consultó fue exitoso sobre la misma base: [48991480227](https://github.com/JosicoV/josicovila.es/actions/runs/48991480227). Eso es evidencia del workflow, no una inspección SSH del estado actual del VPS.

La presentación usa la identidad del Laboratorio: fondo nocturno, dorados, Cormorant Garamond, Cinzel, DM Sans y JetBrains Mono; conserva la navegación y firma. Las fuentes de esta página se sirven localmente, con sus licencias OFL. Incluye los textos pedidos, dos instrucciones visuales silenciosas, pasos de inicio, ayuda de cámara, privacidad y contexto de la investigación educativa/de accesibilidad. El control de Windows figura como desarrollo de escritorio, no como función de la web.

Las experiencias se abren en página completa; no se incrustan ni heredan estilos o scripts del sitio. **18 archivos del build 0.2.0 aprobado permanecen idénticos**, incluida toda la lógica JavaScript y los modelos, revisión WEB-02 `b66d36e`. Por petición posterior de Josico, el HTML de envoltura añade dos enlaces de regreso, las hojas de estilos locales del sitio y el color del navegador. La adaptación se registra en `CAPA-VISUAL.json`; `BUILD-APROBADO.json` conserva el manifiesto original de referencia. La nueva capa `tema-experiencias.css` aplica fondo nocturno, paneles oscuros y dorados a selección y juego. Hay regreso visible en selección, juego y vista limpia; en pantallas estrechas aparece como flecha con nombre accesible. No se cambian umbrales, radios, recuperación, puntuación, suavizado, disposición ni dificultad. La geometría se compara automáticamente contra WEB-02 original en ambos modos e inputs. No se añade Analytics al juego ni a la presentación. El catálogo conserva su consentimiento y analítica actuales.

## Archivos

Existentes modificados: `app/laboratorio-apps.json` (solo ficha 006 nueva), `app/sitemap.xml` (solo URL /gesture/) y una línea de enlace Gesture en el menú superior de `app/index.php`, `app/obras.php` y `app/laboratorio-de-apps.php`, por petición posterior de Josico. No cambia el esquema del catálogo, sus filtros ni los helpers PHP. El enlace también está en la nueva presentación y en el menú móvil.

Nuevos públicos: `app/gesture/index.php`, `presentacion.css`, `presentacion.js`, `tema-experiencias.css`, `.htaccess`, `fuentes/` con licencias y `experiencias/` con el build aprobado, HTML visualmente adaptado y las licencias de MediaPipe/Montserrat. No hay informes privados, grabaciones, credenciales, herramientas de desarrollo o node_modules bajo esa ruta.

Nuevos de revisión, fuera del document root: `ESTADO.md`, `Iniciar-Revision-Gesture.cmd`, `docker-compose.gesture-review.yml`, `tests/gesture-publicacion.mjs`, `tests/gesture-geometria.mjs`, atributos Git de preservación de bytes y `docs/gesture/`. No se añaden dependencias npm/PHP al sitio. La prueba usa la instalación de Playwright de WEB-02.

Se mantienen intactos el `.htaccess` raíz, Dockerfile, compose de producción, workflow, helpers, código y assets del Mundo 3D, multimedia y los demás servicios. El contenedor local es `jv-gesture-review-web`, puerto de loopback 4186, con red propia y montajes de solo lectura.

## Reproducir

Abre `Iniciar-Revision-Gesture.cmd` con Docker Desktop en marcha. Equivalente desde el clon:

```powershell
docker compose -f docker-compose.gesture-review.yml up -d --build
docker exec jv-gesture-review-web php -l /var/www/html/gesture/index.php
docker exec jv-gesture-review-web php /tests/obras-piloto.php
$env:GESTURE_TEST_PACKAGE='C:\JV-Studio-Gesture\WEB-02\web\package.json'
node tests\gesture-geometria.mjs
node tests\gesture-publicacion.mjs
```

La revisión usa un punto de montaje vacío local `app/BLOG_media/`; si faltase, créalo antes de arrancar para permitir el montaje anidado de solo lectura. No se versiona contenido adicional allí. Para parar solo esta revisión: `docker compose -f docker-compose.gesture-review.yml down`. No usar el compose de producción ni detener otros proyectos.

La prueba HTTPS utilizó un proxy TLS local en el puerto 4187 y certificado autofirmado de ensayo, fuera del repositorio. Se puede repetir con `GESTURE_TEST_HTTPS_URL=https://localhost:4187` mientras ese proxy esté activo. No se instaló un certificado de confianza ni se alteró el VPS.

## Comprobaciones y límites

Ver `PRUEBAS-Y-PRIVACIDAD.md` y `ESTADO.md` para los resultados finales. Se conserva la batería de WEB-02 (incluye WEB-01): 88 unitarias, build y 28 pruebas de navegador. Prueba PHP preexistente: 21 canonical HTTPS en ambos hosts, antes y después. Nuevas pruebas sobre Apache real: Chrome y Edge, ocho tamaños, ambas experiencias 6/6, táctil/DPR2/orientación, permisos denegados, cookies previas, modelo/WASM reales con cámara simulada, parada y abandono. Prueba HTTPS local con carga del detector real.

No se declara validación física nueva por simular tamaños o cámara. Josico ya aprobó las experiencias originales; queda comprobar esta integración en un móvil/tablet físico, cámara frontal/selección de dispositivos reales y Safari/Firefox/iPhone. La ruta HTTPS pública y las cabeceras efectivas del proxy se comprobarán inmediatamente después del despliegue autorizado.

## Riesgos pendientes antes de publicar

1. Primera carga de modelos: una conexión móvil lenta puede tardar. No se duplican detectores ni se precargan modelos al visitar la presentación. El total de ambos WASM en disco no equivale a una descarga doble: el detector escoge la variante compatible.
2. Caché: HTML y archivos de configuración revalidan; modelos/WASM revalidan tras 24 h; los assets con hash tienen caché immutable. Mantener el despliegue de todos los archivos del build conjuntamente.
3. La política CSP y MIME se verificó en Apache/PHP y HTTPS local. Una cabecera global distinta en el proxy del VPS podría requerir diagnóstico tras publicar; no se cambia ninguna configuración compartida ahora.
4. El workflow actual despliega al hacer push a **main o master** y también permite disparo manual. No utilizar ninguno sin la confirmación final.
5. El repositorio es público: el contenido versionado es visible. El paquete público contiene solo recursos redistribuibles y el código necesario; las credenciales se usaron en memoria mediante Git Credential Manager, no se incorporaron a archivos.

## Publicación y recuperación

Las instrucciones completas, deliberadamente no ejecutadas, están en `DESPLIEGUE-Y-REVERSION.md`. La publicación seguirá el workflow habitual de josicovila.es, con el alcance limitado a su único servicio web. Se registrará la revisión anterior y se comprobarán /gesture/, el Laboratorio, modelos y rutas previas. Ante fallo, se revertirá el commit de integración y se repetirá ese despliegue; sin `down`, borrado de volúmenes o cambios en otros servicios.
