# Obras · Catálogos locales de Música, Relatos y Libros

El catálogo local incluye los trece relatos existentes. «Phibo y Nachi», ID legado `phibo`, conserva su URL del piloto. Las narraciones y los PDF se recuperaron de las rutas existentes de josicovila.es y se copiaron solo a los volúmenes locales ignorados por Git. Los vídeos se excluyen por decisión editorial.

## Cómo probarlo

Con Docker Desktop en marcha, ejecuta desde la raíz del proyecto:

```powershell
docker compose up -d --no-build
Get-Content -Raw -Encoding utf8 tests/obras-piloto.php | docker compose exec -T web php
```

Si todavía no existe la imagen local del sitio, el comando de construcción del proyecto es `docker compose up -d --build`.

- [Portada mínima de Obras](http://127.0.0.1:8081/obras/)
- [Listado de Música](http://127.0.0.1:8081/obras/musica/)
- [Listado de Relatos](http://127.0.0.1:8081/obras/relatos/)
- [Listado de Libros](http://127.0.0.1:8081/obras/libros/)
- [Phibo y Nachi](http://127.0.0.1:8081/obras/relatos/phibo-y-nachi/)
- [Ejemplo de relato no disponible](http://127.0.0.1:8081/obras/relatos/no-existe/) con respuesta 404.

Los formatos aparecen si el archivo correspondiente está en `data/relatos-audios/` o `data/relatos-pdf/`, con el nombre exacto de la fuente PHP. En un checkout sin esos medios, se puede probar igualmente la lectura y la prueba comprueba que no haya enlaces rotos.

## Decisiones técnicas

- [Adaptador](../app/includes/obras/relatos.php). Lee el array legado dentro de una función. El mapa explícito de slug e ID delimita las trece fichas visibles y fija el orden del listado. Título, sinopsis, texto y medios se obtienen del registro original. Las portadas y los enlaces usan rutas de medios existentes.
- [Controlador y vista](../app/obras.php). Apache dirige las rutas de Obras al controlador. Este resuelve la ruta real de la petición y devuelve 404 para slugs no admitidos, categorías pendientes y acceso directo al PHP. El HTML se renderiza en servidor y usa [los estilos editoriales del blog](../app/css/blog-styles.css) y [estilos acotados del piloto](../app/css/obras.css).
- [Adaptador de Libros](../app/includes/obras/libros.php). Reutiliza título, sinopsis y cubierta del array legado de LIBROS. La tabla editorial solo añade el slug y el identificador de Amazon que corresponde a cada ID. Las fichas enlazan a Amazon España y usan las cubiertas versionadas de `/LIBROS/libros/`.
- [Adaptador de Música](../app/includes/obras/musica.php). Lee los quince álbumes del catálogo de CRISTAL y usa las cubiertas originales de `/CRISTAL/musica/DISCOS/`. Para Docker se descargaron únicamente las portadas a `data/cristal-musica/DISCOS/`, fuera de Git. El listado enlaza a [JosicoVila.com](https://josicovila.com/) para escuchar el catálogo.
- **HTML editorial.** Se usa el analizador DOM disponible en PHP para permitir solo marcado básico de lectura sin atributos. Se eliminan nodos no permitidos con su contenido y se desactiva el acceso de red durante el análisis. Los saltos del párrafo original se presentan como párrafos cuando el HTML solo contiene texto y saltos. La prueba compara el texto visible normalizado con el registro original. Al ampliar la biblioteca, se debe revisar el marcado de cada relato antes de admitirlo.
- **Visibilidad.** Las rutas y el menú están habilitados en ambos entornos. El Compose de desarrollo usa `OBRAS_PILOTO_LOCAL=1` y enlaza su puerto a `127.0.0.1`. En ese modo Obras añade `noindex` y `no-store`. Producción conserva las fichas válidas como indexables. Los 404 de Obras no declaran canonical.
- **Navegación y SEO.** La portada ofrece tres tarjetas y el Blog y el Laboratorio enlazan a Obras, también en móvil. El sitemap contiene 21 URL de Obras. Cada página válida declara un canonical absoluto en `https://josicovila.es`, con barra final y sin parámetros, incluso al probarla por HTTP en Docker o cuando se solicita mediante `www`.
- **Formatos.** El audio usa controles nativos, sin reproducción automática y con carga al solicitarlo. El texto se ofrece como alternativa al audio. El PDF es opcional, con enlace que identifica el formato. No se ha auditado el etiquetado accesible del PDF original.

## Verificación

La [prueba PHP](../tests/obras-piloto.php) compara el contenido de las fichas con sus fuentes. También cubre saneado, control de visibilidad, orden, estado HTTP, medios y los cuatro destinos de Amazon tal como salen en el HTML local. Chrome comprobó el listado de Relatos a 320, 390, 768 y 1440 px, su primer foco de teclado y las trece fichas a 390 px. Las portadas se decodificaron y los trece reproductores leyeron los metadatos de los MP3. Los trece PDF responden y `pdfinfo` puede leerlos. La accesibilidad del PDF original queda fuera de esta validación.

## Rediseño visual

- **Vista.** [obras.php](../app/obras.php) usa el menú, las tipografías y el pie del blog. [obras.css](../app/css/obras.css) añade los volúmenes y vinilos en CSS, sin imágenes ni dependencias nuevas. Con `prefers-reduced-motion` se desactivan animaciones y transiciones.
- **Miniaturas.** `app/media/img/obras/` guarda copias JPEG de 480 px con el mismo nombre base que la portada original, que llega a medir 4000 px. Al añadir una obra conviene generar la suya. Si falta, se carga el original.
- **Obras que se cruzan.** Las parejas entre álbumes y textos están en `OBRAS_CONEXIONES`, dentro de [comun.php](../app/includes/obras/comun.php).
