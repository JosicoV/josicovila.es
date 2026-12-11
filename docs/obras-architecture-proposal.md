# Obras · Propuesta de arquitectura

## Decisión propuesta

Adoptar **C: una portada común `Obras`, tres categorías enlazables y fichas individuales cuando aporten contenido propio**. Apache y PHP ya soportan páginas de servidor independientes. La portada agrupa la navegación y ofrece acceso directo a la biblioteca desde escritorio y móvil. Relatos y libros se benefician de fichas desde el inicio. En música, el catálogo público de josicovila.com ya muestra los mismos 15 álbumes, por lo que la primera entrega puede usar tarjetas y enlaces externos. Una ficha musical local se justifica con contexto propio, como la relación de un álbum con el Pueblo de los Dragones.

| Criterio | A · Tres enlaces principales | B · Una página con tres bloques | C · Obras, categorías y fichas |
| --- | --- | --- | --- |
| Navegación | Acceso inmediato por tipo, con más elementos en el menú móvil. | Entrada única y scroll creciente. Los enlaces a secciones dependen de anclas. | Entrada única con enlaces directos a categorías y a cada obra. |
| SEO | Buenas URL por tipo si cada una dispone de fichas. Jerarquía común menos visible. | Un canonical y un conjunto de metadatos para todo el catálogo. | Metadatos, sitemap y enlaces profundos por obra publicable. |
| Accesibilidad | Cada enlace es sencillo, con más pasos de tabulación en la cabecera. | Lectura lineal clara con índice, pero crecen la longitud y la carga. | Páginas más breves, migas de pan y enlaces HTML consistentes. |
| Mantenimiento y reutilización | Posible capa de datos común, con mayor riesgo de repetir estructuras por separado. | Plantilla inicial sencilla, con condiciones y bloques cada vez más extensos. | Adaptadores por fuente y plantillas compartidas de tarjeta, portada y ficha. |
| Escala | Buena para catálogos grandes, escasa agrupación editorial. | Baja cuando crezcan relatos y recursos. | Cada categoría escala por separado. Los filtros y paginación pueden esperar. |
| Coste inicial | Medio, por navegación y tres listados. | Bajo, con coste posterior de separar fichas y crear URL. | Medio, acotable con un piloto de un relato y activación progresiva. |

## Rutas y compatibilidad

| Ruta propuesta | Respuesta prevista |
| --- | --- |
| `/obras/` | Portada y acceso a las tres categorías. |
| `/obras/musica/` | Selección o catálogo derivado, orientado al catálogo externo. |
| `/obras/relatos/` y `/obras/relatos/{slug}/` | Listado y lectura HTML con medios opcionales. |
| `/obras/libros/` y `/obras/libros/{slug}/` | Listado y ficha editorial. |
| `/obras/musica/{slug}/` | Reservada para fichas originales aprobadas. |

Las rutas no colisionan con las reglas revisadas de `app/.htaccess`. Proponer un controlador PHP dedicado, por ejemplo `app/obras.php`, con segmentos permitidos explícitamente y 404 para categorías, slugs y obras no publicadas. Evitar crear un directorio físico `app/obras/` que intercepte la ruta por la regla de archivos reales. Usar barra final, definir un plan único de redirección de variantes sin barra y probar la redirección del controlador directo si se habilita. Las URL actuales del blog, currículums, 3D y multimedia siguen siendo las de referencia. No se encontró una URL equivalente de catálogo que requiera migración. El lector empieza en español, sin rutas traducidas hasta que exista contenido equivalente.

```mermaid
flowchart LR
  M["Álbumes y selecciones CRISTAL"] --> L["Lectores PHP de obras"]
  R["Relatos PHP"] --> L
  B["Libros PHP"] --> L
  E["Metadatos editoriales por ID legado"] --> L
  L --> O["Obras y fichas HTML"]
  M --> D["Consumo actual del Pueblo de los Dragones"]
  R --> D
  B --> D
  O --> C["Catálogo público de josicovila.com"]
  L -. "Proyección de solo lectura futura" .-> X["El Códice"]
```

## Datos compartidos

- Mantener las fuentes de dominio actuales. Cargar cada archivo dentro de una función de lectura aislada, con rutas fijas y sin incluir el PHP de presentación. Devolver una vista normalizada de valor, sin efectos sobre índices, orden o claves consumidas por el 3D. Evitar leer archivos a partir de parámetros de URL y evitar llamar a los endpoints POST desde las fichas públicas.
- Los identificadores internos son `tipo + nombrejs`. Definir un `slug` público explícito, único dentro de cada categoría, independiente del título editable y del orden del array. Reservar un mapa de alias solo cuando cambie un slug que ya se publicó.
- Añadir en un archivo editorial versionado únicamente los datos nuevos, como slug, estado público, destacados, género validado, enlace externo, fragmento autorizado o relación con noticias. Mantener títulos, sinopsis, portadas y originales en las fuentes actuales. Probar identidad única, campos mínimos, ruta de medio con prefijo permitido y referencias a obras existentes.
- Construir un modelo interno con título, descripción, cubierta, formatos y relaciones por ID. Conservar medios en sus rutas vigentes. Tratar textos de relatos como HTML editorial, revisar sus etiquetas, eliminar envoltorios inválidos en la vista y escapar metadatos y atributos. Si en el futuro se aceptan textos de origen no controlado, aplicar una política de sanitización explícita.
- En música, la fuente local gobierna su presencia en el mundo 3D y las referencias creativas. Josicovila.com gobierna la navegación musical y la escucha fuera del juego. Enlazar de forma explícita al catálogo externo o a páginas de álbum ya verificadas. No implementar copia de catálogo, sincronización por scraping, ni un servicio caído como requisito para renderizar la página.
- Para El Códice, reservar un contrato de lectura futuro con ID y URL canónica, título, extracto autorizado, tipos y procedencia. En una fase propia podría producirse una API de solo lectura a partir de la misma proyección, con política de visibilidad y límites. No se necesita API, base de datos ni chatbot para esta entrega.
