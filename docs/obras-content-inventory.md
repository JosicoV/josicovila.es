# Obras · Inventario de contenidos

Inventario de `ca82818`, revisado el 11 de diciembre de 2026. Los recuentos se obtuvieron cargando en PHP los archivos de datos existentes dentro de Docker. En el dominio público se hicieron peticiones HEAD para comprobar estado y tipo MIME, sin descargar el cuerpo. Un 200 acredita que el recurso responde, pero queda pendiente comprobar reproducción completa, búsqueda dentro del audio y accesibilidad real de los PDF.

| Colección | Datos disponibles | Qué falta antes de ofrecerla |
| --- | --- | --- |
| Música | 15 álbumes, 115 pistas con rutas MP3 distintas, portadas y descripciones. | Destinos estables por álbum en el catálogo externo, visibilidad editorial, fechas y créditos normalizados si se van a mostrar. |
| Relatos | 13 fichas, 13 textos HTML no vacíos y los 13 conjuntos de medios probados. | Autorización editorial de lectura fuera del 3D, revisión del HTML y géneros aprobados cuando aporten valor. |
| Libros | 4 fichas con portada, sinopsis y tráiler declarado. | Confirmar géneros, ediciones, páginas de publicación o compra y muestras autorizadas por título. |

## Música

Fuente: [musica.estructura-datos.php](../app/api/CRISTAL/includes/musica.estructura-datos.php). Cada pista tiene nombre, `nombrejs`, descripción HTML y `ruta`. La tabla de álbumes de abajo conserva el orden de la fuente y el nombre de las pistas. Para buscar una pista exacta, usar la sección de su álbum en el PHP y anteponer `/CRISTAL/musica/` a `ruta`. Las 15 portadas respondieron HTTP 200 como JPEG o WebP bajo `/CRISTAL/musica/DISCOS/`. La primera pista de cada álbum respondió 200 como `audio/mpeg`. Hay 100 pistas cuya disponibilidad individual no se probó. Los vídeos declarados por álbum forman parte de la interfaz actual y no se verificaron como material editorial.

Las selecciones [cinematics](../app/api/CRISTAL/includes/cinematics.estructura-datos.php), [ballads](../app/api/CRISTAL/includes/ballads.estructura-datos.php), [roles](../app/api/CRISTAL/includes/roles.estructura-datos.php) y [warlikes](../app/api/CRISTAL/includes/warlikes.estructura-datos.php) tienen 22, 5, 10 y 14 referencias respectivamente. En conjunto son 49 rutas distintas y todas coinciden con rutas de los álbumes. Son listas transversales del reproductor actual. Relacionarlas por ruta exacta durante el inventario y conservar sus posiciones e identificadores originales.

El [catálogo musical de josicovila.com](https://josicovila.com/) muestra los mismos 15 nombres de álbum, búsqueda y enlaces generales a Spotify, Apple Music, Amazon Music, Deezer y SoundCloud. La coincidencia se comprobó por nombre de álbum. Quedan por validar la correspondencia pista por pista, los destinos directos estables de cada álbum y los enlaces de distribución individuales. La portada del catálogo externo es un enlace disponible para el primer lanzamiento.

### Dragon Rage

- Identificador actual: `DraRa`
- Portada: `DragonRage.jpg`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Álbum temático sobre la vida de los dragones.
- Pistas (10): Riding Oriental Winds · Blue Fire Nest · First Flight (Leaving the Nest) · The Night Glides · Dracones Venandi · Wind in My Wings · Flying Through Clouds · Dragon Rage · Learning To Fly · Drakonian Warcry
- Primera pista comprobada: `/CRISTAL/musica/DragonRage/1Riding_Oriental_Winds.mp3`

### Black & White

- Identificador actual: `Bawhi`
- Portada: `blackAndWhite.webp`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Intentando poner luz a mi lado oscuro.
- Pistas (11): Misunderstood Tales · Reach the Truth · Whisper a Lie to Me · Land of No Return · Mind Without Frontiers · Red Tattoo Dream · What I Carry With Me · Let the Wolf Out · Alone In the Crowd · Even and Prime · What Now?
- Primera pista comprobada: `/CRISTAL/musica/blackAndWhite/1misunderstoodTales.mp3`

### Once Upon a Tale, Pt.2

- Identificador actual: `OuaTale2`
- Portada: `OnceUponATale2.jpg`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: El segundo de una serie de cuentos.
- Pistas (6): The distant island · The Guide Girl · Salute Yo'king · The dark side · Be a three X · Nocturnal fierce sea
- Primera pista comprobada: `/CRISTAL/musica/OnceUponATale2/TheDistantIsland.mp3`

### Once Upon a Tale, Pt.1

- Identificador actual: `OuaTale`
- Portada: `OnceuponatalePt.1.jpg`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: El primero de una serie de cuentos.
- Pistas (5): The cry of the elves · Ivory Castle · Valley of the dragons · Tales of the enchanted sword · The reason
- Primera pista comprobada: `/CRISTAL/musica/Onceuponatalept1/Thecryoftheelves.mp3`

### I just can't say Farewell

- Identificador actual: `ICF`
- Portada: `Ijustcantsayfarewell.jpg`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Me gusta decir 'Hasta luego', nunca adiós
- Pistas (10): Pegasus · Live · The right side of an orange · Dark Blue Horizon · Believe · Light Awaits · Re-encarnación · Short message from'er soul · Thanks to my gipsy roots · Feel
- Primera pista comprobada: `/CRISTAL/musica/IJustCantSayFarewell/Pegasus.mp3`

### Feel, Believe, Live

- Identificador actual: `FBL`
- Portada: `Feel-Believe-Live.webp`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Pequeño gran single de tres temas que cerrarán el proximo álbum. Me han dicho muchas cosas sobre el título y la portada, para mí, es muy metafísico: es una mezcla entre religión y ciencia.
- Pistas (3): Feel · Believe · Live
- Primera pista comprobada: `/CRISTAL/musica/FeelBelieveLive/Feel.mp3`

### 9

- Identificador actual: `disco9`
- Portada: `9.webp`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Nueve temas, en el noveno disco de nombre 9. Empieza con una persecución en el bosque para pasar a recorrer los campos ibéricos, soñar que tocas como un niño y embarcarte en busca de la isla mágica Avalon. Pero hay mucho más.
- Pistas (9): Chase in the woods · Iberian fields · Dreaming of playing like a child, pt.1 · Dreaming of playing like a child, pt.2 · David, the scholar · Quest for Avalon · The edge of the unknown · Teal jewel's enigma · Epiphany
- Primera pista comprobada: `/CRISTAL/musica/9/Chase.mp3`

### Experimenting on her own

- Identificador actual: `experimenting`
- Portada: `Experimenting-on-her-Own.webp`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Disco experimental, al menos en su inicio. Tal como va avanzando, vuelve todo a lo épico y fantástico.
- Pistas (10): Classical is so metal · Wardrums on a saturday night · Classics go on Fiesta · Last beginning · Epic western · Fall of the angel · Ascension of a demon · Awekening of the humankind · Beyond the axiomatic truth · Sir Hector
- Primera pista comprobada: `/CRISTAL/musica/ExperimentingOnHerOwn/1.-classical-is-so-metal.mp3`

### The pathmaker

- Identificador actual: `pathmaker`
- Portada: `The-pathmaker.webp`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Atraviesa la puerta astral para llegar a un nuevo planeta ¿Será habitable y tendrá recursos? ¿Qué peligros encontrarás? Banda sonora de mi relato corto El explorador.
- Pistas (9): Astral door · Hic sunt dracones · Bread crumbs · Wounded · Healing Wind · Last man standing · A narrow passage · Raven lullaby · Returning home
- Primera pista comprobada: `/CRISTAL/musica/ThePathmaker/1.-Astral-Door.mp3`

### In love or versus

- Identificador actual: `love`
- Portada: `In-love-or-Versus.webp`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Disco experimental. Descubre las vivencias de esta pareja imaginaria.
- Pistas (9): This primal feeling from you · When you say Hi · Your crazy moments · My finger on your back · That tickels · A minute to be with you · Making war · The time I win · What you give me
- Primera pista comprobada: `/CRISTAL/musica/InLoveOrVersus/This-primal-feeling-from-you.mp3`

### Dawn in Istoccar

- Identificador actual: `Istoccar`
- Portada: `Dawn-in-Istoccar.webp`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Disco temático sobre el mundo fantástico de Istoccar que narro en mi libro El juego de Hansik.
- Pistas (10): Dawn in Istoccar · Fly no matter how far · Inside the tower of the wizard · Red Belt · Galloping to Kugrant · Regunast at war · Bloody and metalish · Not all the answers · Back cover · Back cover (massive)
- Primera pista comprobada: `/CRISTAL/musica/DawnInIstoccar/Dawn-in-Istoccar.mp3`

### Never without The Bards

- Identificador actual: `never`
- Portada: `Never-Without-The-Bards.webp`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Homenaje a mi grupo de música preferido (BG). Como ellos en sus discos, en este, desarrollo mundos fantásticos en cada tema.
- Pistas (7): Ancient Ritual · Goblins path · Wizard on the cliff · Elders will · Rise of the young heroine · Dragon revenge · And the journey ends
- Primera pista comprobada: `/CRISTAL/musica/NeverWithoutTheBards/ancient-ritual.mp3`

### Night Clockwork

- Identificador actual: `clockwork`
- Portada: `Night-Clockwork.webp`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Descubre un nuevo mundo steampunk con sus ruedas dentadas y mucho aceite de motor.
- Pistas (5): Big steam flying machine · Icebreaker into the storm · Heavy fuel hearted · Cracked soul engine · Dark crimsom oil as Blood
- Primera pista comprobada: `/CRISTAL/musica/BigSteamFlyingMachine/Big-steam-flying-machine.mp3`

### Reunion's tavern

- Identificador actual: `tavern`
- Portada: `reunions-tavern.webp`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Segunda parte del primer álbum en el que se sigue desarollando el mismo mundo fantástico.
- Pistas (6): Intro · A night at the tavern · The sinner mission · Hero's pray for duty · Marching through city gates · Hero versus sinner
- Primera pista comprobada: `/CRISTAL/musica/ReunionsTavern/0.-Intro.mp3`

### New old world order

- Identificador actual: `order`
- Portada: `new-old-world-order.webp`
- Vídeo de interfaz declarado: `icono.mp4`
- Descripción de origen: Primera parte de la introducción a un mundo fantástico que tiene como protagonistas a su diosa y el hacendoso pueblo minero que protege.
- Pistas (5): Behind the door · Cristal mines · Cristal wars · Doubtfull goddess · Of goddess and mankind
- Primera pista comprobada: `/CRISTAL/musica/NewOldWorldOrder/1.-behind-the-door.mp3`

## Relatos

Fuente: [relatos.estructura-datos.php](../app/api/RELATOS/includes/relatos.estructura-datos.php). El `nombrejs` selecciona la pieza en [ajax.relato.php](../app/api/RELATOS/includes/ajax.relato.php). Los 13 registros tienen sinopsis y texto HTML sustancial en español. Las portadas WebP están versionadas bajo `app/RELATOS/relatos/portadas/`. Todas las portadas, MP3, PDF y MP4 de la tabla respondieron HTTP 200 con tipo MIME correcto en producción. Las rutas públicas parten de `/RELATOS/relatos/` y las subcarpetas son `portadas`, `audios`, `pdf` y `videos`. Mantener mayúsculas y nombres exactos.

| Título · ID legado | Sinopsis existente | Portada | Audio | PDF | Vídeo |
| --- | --- | --- | --- | --- | --- |
| Phibo y Nachi · `phibo` | Sigue a esta simpática familia en su celebración y descubre como la famosa serie matemática va dando forma a su vida | `phibo-y-nachi-josico-vila.webp` | `phiboynachi.audio.mp3` | `Phibo_y_Nachi.pdf` | `phiboynachi.mp4` |
| Prácticamente inútiles · `practicamente` | Universo post apocaliptico y distópico ¿Tendrá sentido la sopresa que guarda el protagonista para su mejor amiga? | `practicamente-inutiles-josico-vila.webp` | `Practicamente.inutiles.audio.mp3` | `practicamente-inutiles.pdf` | `practicamenteinutiles.mp4` |
| Omirp, rey de Modrolimpa · `omirp` | Época medieval fantástica. Sigue la aparición de los números Omirp en el relato | `omirp-de-modrolimpa-josico-vila.webp` | `omirp.audio.mp3` | `Omirp_rey_de_Modrolimpa.pdf` | `omirp.mp4` |
| Su regalo · `suRegalo` | En épocas navideñas todo el mundo tiene su regalo, pero ¿todos? Descubrelo en el siguiente relato | `micro-Su-regalo.webp` | `microrrelato-Su-regalo.mp3` | `Su-regalo_Josico-Vila.pdf` | `suregalo.mp4` |
| La temida hoja en blanco · `hojaBlanco` | Me enfrenté a una hoja en blanco sin guión ni ideas preconcebidas | `la-temida-hoja-en-blanco-jose-vila-villa-ceballos.webp` | `latemidahojaenblanco.audio.mp3` | `La-temida-hoja-en-blanco-Jose-Vila-Villa-Ceballos.pdf` | `hojablanco.mp4` |
| El sueño de un ángel · `suenoAngel` | En un mundo futurista, cuida que se conserve la paz y la justicia ¿Cuál es el verdadero sueño de este ángel? | `el-sueno-de-un-angel-josico-vilawebp.webp` | `elsuenodeunangel.audio.mp3` | `El-sueno-de-un-angel.pdf` | `elsuenodeunangel.mp4` |
| El explorador · `explorador` | Se abre la puerta astral a un nuevo mundo ¿Será habitable? ¿Qué peligros acechan? | `El-Explorador.webp` | `El-explorador.mp3` | `El-explorador_Josico-Vila.pdf` | `elexplorador.mp4` |
| El circo · `elCirco` | Relato de suspense. Una tranquila visita al circo que acaba de llegar a la ciudad puede convertirse en la experiencia más agobiante | `El-circo.webp` | `El-circo.mp3` | `El-circo_Josico-Vila.pdf` | `elcirco.mp4` |
| Corre, Neko · `correNeko` | Neko vive en una tranquila tribu. Se aproxima su prueba de iniciación ¿La superará? | `corre-neko-josico-vila.webp` | `correneko.audio.mp3` | `CorreNeko.pdf` | `correneko.mp4` |
| ¡Bruja! · `bruja` | Cilia, a la que tachan de bruja por sus conocimientos sobre su entorno y naturaleza, guarda un as en la manga | `bruja.webp` | `bruja.audio.mp3` | `bruja.pdf` | `bruja.mp4` |
| 4 Microrrelatos · `4Microrrelatos` | 4 pequeños relatos muy distintos entre ellos. Publicados como premio en una revista local | `4-microrrelatos-jose-vila-villa-ceballos.webp` | `4microrrelatos.audio.mp3` | `4-microrrelatos-Jose-Vila-Villa-Ceballos.pdf` | `4microrrelatos.mp4` |
| 3 Folios · `3Folios` | Susana trabaja muy duro y siempre con una sonrisa ¿Cuál será su recompensa? | `3-folios-josico-vila.webp` | `3folios.audio.mp3` | `3_folios.pdf` | `3folios.mp4` |
| 0010 (Dos) · `0010Dos` | Dos inteligencia artificiales del futuro se preguntan si pueden ser algo más juntas | `0010-dos-josico-vila.webp` | `0010-dos.audio.mp3` | `0010_dos_.pdf` | `0010dos.mp4` |

La fuente carece de campos estructurados de género, etiquetas o fecha. Algunas sinopsis contienen indicios como suspense o fantasía. Convertirlos a etiquetas requerirá revisión editorial. [La noticia de los relatos vivos](https://josicovila.es/blog/relatos-cortos-vivos/) menciona 15 relatos, mientras que el catálogo PHP contiene 13 entradas. Algunas son colecciones de microrrelatos. No se verificó la equivalencia entre ambos recuentos. El MP3 independiente `PROYECTO-PRACTICAMENTE-INUTILES.mp3` figura en Git, pero la ficha referencia otro nombre en el volumen de audio.

## Libros

Fuente: [libros.estructura-datos.php](../app/api/LIBROS/includes/libros.estructura-datos.php) y su [carrusel](../app/api/LIBROS/index.php). Las cuatro portadas se sirven desde `/LIBROS/libros/`, están versionadas y respondieron HTTP 200 como WebP. Los tráileres son enlaces declarados en la fuente. Quedan por comprobar su disponibilidad audiovisual y subtítulos.

| Título tal como aparece en la fuente · ID legado | Sinopsis existente | Portada | Tráiler declarado |
| --- | --- | --- | --- |
| Un manojo de llaves(2018) · `manojo` | Colección de relatos cortos. Fantásticas historias breves en mundos muy diferentes con una moraleja final inesperada. | `Un-manojo-de-llaves-Josico-Vila.webp` | [YouTube](https://www.youtube.com/embed/IXzlTLCu1aM) |
| Preguntas Sabáticas (El nombre de Irish)(2018) · `preguntas` | Sigue a esta original pareja en su viaje-juego de preguntas en el que irán conociendo los rincones más escondidos el uno del otro. | `Preguntas-sabaticas-Josico-Vila.webp` | [YouTube](https://www.youtube.com/embed/07DvkudNymo) |
| Mis demonios, mis ángeles(2019) · `demonios` | El mundo guarda oscuros secretos. Ni demonios, ni ángeles, aunque con una parte de cada, los protagonistas se verán inmersos en la Guerra Eterna. | `Mis-demonios-mis-angeles-Josico-Vila.webp` | [YouTube](https://www.youtube.com/embed/ptgdiL3aLqw) |
| El juego de Hansik(2020) · `juego` | Una partida de rol que dura varios días y reune a un nutrido grupo de amigos. Qué aventuras correrán Hansik y su compañeros en Istoccar, el continente conocido. | `El-juego-de-Hansik-Josico-Vila.webp` | [YouTube](https://www.youtube.com/embed/-UdRqeKpkpg) |

El año forma parte del título en PHP. Puede separarse para presentación a partir de ese dato y confirmarse con el autor. No hay campos de género editorial, ISBN, edición, extracto o enlace de compra por obra. [La noticia de los libros escondidos](https://josicovila.es/blog/libros-escondidos-encontrados/) menciona fragmentos y las [preguntas frecuentes](https://josicovila.es/blog/preguntas-frecuentes-FAQ/) remiten a Amazon por nombre del autor. No se identificaron en el catálogo PHP ni en su consumidor los fragmentos individuales o fichas de Amazon verificadas. No se atribuye un ejemplar de tienda a un título sin revisar edición y destino.

### Enlaces localizados en Amazon España

El 12 de diciembre de 2026, la búsqueda por «José Vila Villa-Ceballos» en Amazon.es devolvió los cuatro títulos del catálogo. Estos enlaces de producto quedan para la fase de Libros. Antes de usarlos en las fichas públicas, conviene reconfirmar la edición y la disponibilidad.

| ID legado | Ficha de Amazon España |
| --- | --- |
| `manojo` | [Un manojo de llaves](https://www.amazon.es/dp/1679413988) |
| `preguntas` | [Preguntas sabáticas: El nombre de Irish](https://www.amazon.es/dp/1679150294) |
| `demonios` | [Mis demonios, mis ángeles](https://www.amazon.es/dp/1679344242) |
| `juego` | [El juego de Hansik](https://www.amazon.es/dp/B08N3R7G8N) |
