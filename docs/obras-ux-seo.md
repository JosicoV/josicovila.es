# Obras · Experiencia, navegación y SEO

## Diseño funcional

Reutilizar la identidad del blog y Laboratorio: fondo, tonos dorados, tipografía editorial, cabecera y tarjetas. Tomar [blog-styles.css](../app/css/blog-styles.css) y el marcado sencillo del Laboratorio como punto de partida. Las funciones de tarjetas del blog pueden orientar el diseño, sin introducir dependencias de entradas, categorías de noticias o lógica del juego. Cuando se añada el menú, compartir solo un parcial de navegación entre las páginas tradicionales que ya lo usan y validar que sus enlaces y el CTA al juego se mantienen.

```text
Portada Obras
  Header del sitio · Obras destacado
  H1 Obras
  Presentación breve
  Música        Relatos        Libros
  Destacados aprobados (si los hay)
  Explora El Pueblo de los Dragones

Ficha
  Inicio > Obras > Categoría > Obra
  H1 Título
  Portada · metadatos disponibles
  Sinopsis
  Acción principal y formatos opcionales
  Obras y noticias relacionadas
```

| Pantalla | Tarjeta y acciones | Estado incompleto |
| --- | --- | --- |
| Portada | Cada categoría tiene título, frase concisa y enlace HTML. Destacados seleccionados por ID si hay una selección editorial. | Omitir destacados sin selección. Si una categoría aún no abre, indicar su estado y evitar enlaces vacíos. |
| Música | Cuadrícula de portadas con título y contexto breve. Botón «Escuchar en JosicoVila.com» hacia destino verificado. | Si no hay destino profundo comprobado, enlazar al catálogo externo identificándolo como tal. Fichas locales solo con valor editorial independiente. |
| Relatos | Portada, título y sinopsis. Ficha con lectura HTML en columna cómoda, audio con controles nativos y PDF adicional cuando se valide. | Mostrar solo los formatos disponibles. Si se autoriza únicamente la sinopsis, indicar qué puede consultar el lector. Omitir filtro de género hasta que haya datos suficientes. |
| Libros | Portada, sinopsis, año si se confirma y tráiler bajo demanda. Acciones de muestra o tienda con nombres claros cuando estén verificadas. | Omitir ISBN, género, fragmento o tienda ausentes. Si el tráiler falla, conservar toda la ficha y su navegación. |

En móvil, apilar portada y metadatos, usar una o dos tarjetas por fila según el ancho real y mantener visible la acción de lectura. En escritorio, usar cuadrícula para el catálogo y una columna de prosa de unas 65–75 letras por línea. Ofrecer enlaces a la categoría anterior y, cuando tengan sentido editorial, a obras relacionadas. Evitar carruseles automáticos y cargar elementos de vídeo solo a demanda.

## SEO

- HTML renderizado en servidor con `main`, `article`, encabezado principal único, migas y enlaces rastreables sin depender de JavaScript. Cada URL pública tiene título y descripción específicos en español.
- Canonical absoluto al HTTPS de la ficha preferida en `josicovila.es`. Mantener rutas, enlaces internos y sitemap coherentes. Sitemap XML con entradas publicadas que respondan 200, fuera de borradores y duplicados. Evitar canonical cruzado por defecto. Un destino musical externo funciona como enlace, mientras que las fichas locales aportan contenido original. [Guía de canonicalización de Google](https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls).
- Open Graph con título, descripción, URL e imagen de cada ficha cuando exista. JSON-LD generado con valores visibles y verificados: `CollectionPage` e `ItemList` para listados, `BreadcrumbList` para jerarquía, `MusicAlbum` y eventualmente `MusicRecording`, `ShortStory` para relatos y `Book` para libros. Omitir los campos desconocidos. [MusicAlbum](https://schema.org/MusicAlbum) · [ShortStory](https://schema.org/ShortStory) · [Book](https://schema.org/Book).
- Mantener solo `lang="es"` en el lanzamiento. Añadir `hreflang` recíproco cuando existan traducciones completas con URL propia.

## Accesibilidad y rendimiento

- Objetivo WCAG 2.2 AA. Probar orden de foco y navegación por teclado, enlace de salto a contenido, hamburguesa con ID, `aria-expanded` y foco correctos, zoom y reflujo a 320 px, contraste, nombres accesibles y objetivos táctiles. Dar títulos específicos a reproductores de vídeo. Para audio y vídeo, ofrecer texto equivalente y subtítulos adecuados. El PDF se ofrece como formato adicional. [WCAG 2.2](https://www.w3.org/TR/WCAG22/).
- Imágenes con dimensiones reservadas y tamaños acordes al viewport, preferentemente reutilizando WebP existentes. Usar carga diferida bajo el primer pliegue. Cargar vídeo, audio y terceros por intención del usuario. Mantener el recurso principal fuera de la carga diferida y evitar incluir los bundles 3D.
- Comparar LCP, INP y CLS en pruebas móviles. Usar como referencia de campo LCP ≤ 2,5 s, INP ≤ 200 ms y CLS ≤ 0,1 en el percentil 75 cuando haya datos. En Docker, registrar tamaño y número de peticiones como referencia de laboratorio. Verificar MIME, Range en audio y una política de caché para medios versionados antes de introducirla. [Core Web Vitals](https://web.dev/articles/vitals).

## Relación con el blog y los proyectos

Registrar relaciones editoriales por slug de noticia y por ID estable de obra. Mostrar enlaces semánticos desde la ficha a la noticia. En una fase posterior, usar el mismo mapa para un bloque «Obras relacionadas» del blog, con consulta inversa. Ya existen `/blog/banda-sonora-expandida-inspiracion-composicion/`, `/blog/relatos-cortos-vivos/`, `/blog/libros-escondidos-encontrados/` y `/blog/dos-webs-un-universo-creativo/`. Sus temas justifican candidatos de enlace a las categorías. Vincular una obra concreta solo cuando el artículo la identifique. Por ejemplo, una futura noticia de Dragon Rage podría enlazar a su ficha si se publica una con contexto del 3D. Mantener el enlace al Pueblo de los Dragones como experiencia complementaria. El Códice queda fuera de esta interfaz.
