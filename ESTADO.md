# JV Studio Gesture · Integración pública · Estado

Objetivo autorizado: integrar WEB-01 y WEB-02 aprobados por Josico en josicovila.es, preservar exactamente las reglas/dificultad, preparar producción y esperar confirmación final antes de cualquier despliegue o disparador automático. No WEB-03. No modificar Desktop, Route Partner, josicovila.com ni otros servicios.

## Hito 1 · Localización

Repositorio identificado mediante Git Credential Manager y API autenticada sin mostrar ni almacenar credenciales: JosicoV/josicovila.es, rama principal main. GitHub informa que es público, aunque el encargo lo denominaba privado. No cambiar visibilidad. Copia local existente en C:/Users/josev/projects/josicovila.es, main 682cf12, limpia: no se modifica. Preparar clon independiente en esta carpeta y rama feature/gesture-web-integration. WEB-02 base b66d36e aprobada por Josico; informe físico 6/6 local se conserva y no se copia al contenido público.

Últimos comandos válidos: git status/log/remotes de las copias existentes y consulta GitHub API read-only. Siguiente: clonar main actual, leer instrucciones y workflow actualizado, ejecutar pruebas base e inspeccionar rutas/analítica. No se ha hecho push, merge, workflow_dispatch ni cambio de producción.

## Hito 2 · Base y arquitectura verificadas

Clon independiente obtenido de main actual e456b3aa77a260c8537ecd3d6f31eb1584a567f7 (12/12/2026). Rama feature/gesture-web-integration, inicialmente limpia. Sitio PHP 8.2/Apache, sin dependencias npm globales; catálogo JSON y páginas PHP directas. Hay una prueba PHP existente tests/obras-piloto.php (documentación antigua decía que no había suite). Workflow actual: push main/master o workflow_dispatch despliega mediante SSH y docker-compose.prod.yml en /opt/containers/josicovila-es/repo. No ejecutar ni modificar ese disparador sin confirmación final.

Docker Desktop local iniciado. Servicios locales existentes observados y no modificados. Compose de revisión independiente fuera del repo: compose.review.yml, proyecto jv-gesture-review, contenedor jv-gesture-review-web, puerto loopback 4186, sin redes/volúmenes de producción. No se usa docker-compose.prod.yml en local.

Decisión de integración: presentación /gesture/ y experiencias en página completa /gesture/experiencias/, con el build aprobado de WEB-02 sin cambios. Evitar iframe y scripts de analítica dentro de la experiencia. El sitio carga Google Analytics solo tras aceptar cookies; la nueva página no debe heredar su script. Las fuentes y recursos de Gesture serán locales. No nuevas dependencias del sitio ni cambios en assets del Mundo 3D. Siguiente: ejecutar base Apache y revisar diseño real/local; preparar landing, ficha catálogo y políticas locales de /gesture/. Tests WEB-02 88/88 pasan, navegador en curso. Cambios aún sin publicar.

## Hito 3 · Integración navegable

URL de revisión activa: http://localhost:4186/gesture/ ; catálogo http://localhost:4186/laboratorio-de-apps/ . Añadidos app/gesture/index.php, presentación CSS/JS, fuentes locales con licencias OFL y el build aprobado copiado byte a byte a app/gesture/experiencias/. Catálogo añade ficha 006; sitemap añade /gesture/. Root .htaccess, helpers, assets del Mundo 3D y workflow intactos. No dependencias globales nuevas. Cuatro fuentes originales del sitio alojadas localmente (~133 KB) para evitar peticiones a Google en Gesture. Manifest del build en docs/gesture/BUILD-APROBADO.json (19 archivos, revisión b66d36e).

Apache de revisión: primer arranque falló por punto de montaje BLOG_media ausente bajo bind solo lectura; creado directorio vacío local, sin archivo versionado ni cambio de datos. Corregido y arrancado. Prueba PHP preexistente obras-piloto.php supera sus 21 canonical HTTPS en ambos hosts antes y después del cambio. PHP lint de landing correcto. WEB-02 original: 88 unitarias, build y 28 navegador superados, sin modificar sus fuentes.

La nueva .htaccess está acotada a /gesture/: CSP solo origen, micrófono prohibido, WASM MIME, caché revalidable para HTML/modelo/WASM y caché larga solo ficheros con hash. No analytics ni script de consentimiento en la zona nueva; otras secciones conservan su política. Landing y capturas revisadas en escritorio/móvil. Siguiente: pruebas de navegador sobre Apache real, Chrome/Edge, cookies previas, modelo/WASM, salidas y compatibilidad; documentar despliegue/reversión. Ninguna acción en producción.

## Hito 4 · Privacidad y compatibilidad en Apache

16 grupos de comprobaciones superados, 0 fallidos: Chrome/Edge, ocho viewports, dos experiencias 6/6, táctil/DPR2/orientación, permisos, cookies aceptadas/rechazadas/sin elección, detector y WASM reales con vídeo simulado en ambos navegadores, parada y abandono, HTTPS local. La primera medición de abandono perdió el mensaje de consola al navegar; se comprobó que sí se detenían las pistas mediante contador síncrono de ensayo, sin cambiar el juego. Modelo descargado 7.819.105 bytes y WASM 11.153.617 bytes (~3.286.948 comprimidos); 21 FPS orientativos con cámara simulada. No equivalen a nueva prueba física. Documentación de riesgos y procedimiento de publicación/reversión preparada; nada desplegado.

## Hito 5 · Petición adicional: enlace principal

Josico pidió mantener Gesture en el Laboratorio y añadir enlace independiente al menú superior principal. Añadida una línea en las plantillas index.php, obras.php y laboratorio-de-apps.php, y en la nueva landing. Se mantiene la navegación móvil existente y se marca Gesture activo en su página. No tocar Mundo 3D ni reglas del juego. Comprobados cuatro recorridos a ocho anchuras sin solapes en Chrome; se amplía prueba reproducible a ambos navegadores. Serena pudo leer el clon pero rechazó editarlo porque su raíz apunta a la copia anterior; edición acotada con apply_patch para no tocar dicha copia.

Pregunta de Josico sobre Analytics respondida: separar scripts externos del juego facilita verificar privacidad; Analytics no envía automáticamente vídeo. Se explicó la posibilidad de medir solo presentación con consentimiento. No se solicitó ni implementó ese cambio; actualmente landing y experiencias siguen sin Analytics. «Me gusta la idea» y la petición de menú NO son confirmación de despliegue. Producción sigue bloqueada hasta autorización final explícita.

Siguiente: lint de los cuatro PHP, regresión Obras y batería final con menú; registrar revisión local y entregar informe previo. No push, merge ni workflow_dispatch.

## Hito 6 · Revisión previa completa · pendiente de autorización final

Integración lista en http://localhost:4186/gesture/ y catálogo http://localhost:4186/laboratorio-de-apps/ . Enlace independiente Gesture añadido a los menús principales de Blog, Obras, Laboratorio y página Gesture; móvil existente conservado. Resultado final: 18 grupos de integración Apache/Chrome/Edge/HTTPS local superados, 0 fallidos; PHP lint de los cuatro archivos correcto; regresión Obras 21 canonical en ambos hosts correcta; WEB-02 88 unitarias + 28 navegador y build superados. Los 19 archivos del juego siguen idénticos al build aprobado b66d36e. Auditoría npm de ejecución sin vulnerabilidades conocidas informadas. Nuevo build Docker local final preparado con los archivos de integración.

Cinco archivos existentes modificados con 32 líneas añadidas: index.php, obras.php y laboratorio-de-apps.php solo añaden enlace de menú; laboratorio-apps.json añade ficha 006; sitemap.xml añade URL. Nuevos públicos solo bajo app/gesture/ (33 archivos, ~30,7 MB); fuentes y modelos con licencias locales. No grabaciones, informes privados, node_modules o credenciales en el contenido público. Root htaccess, Dockerfile, compose de producción, workflow y assets del Mundo 3D intactos.

Documentación: docs/gesture/REVISION-PREVIA.md, PRUEBAS-Y-PRIVACIDAD.md, DESPLIEGUE-Y-REVERSION.md y HANDOFF.md; BUILD-APROBADO.json y RESULTADOS-AUTOMATICOS.json. Rama local feature/gesture-web-integration; revisión identificada por etiqueta gesture-integracion-revision-1. No push, merge, workflow_dispatch ni cambio de producción. main remoto sigue e456b3a. La copia previa del sitio y las fuentes de WEB-02 no tienen modificaciones de esta tarea. Informe físico privado de Josico sigue fuera de este repositorio.

Riesgos/límites: primera carga modelo+WASM ~11,1 MB transferidos más interfaz; cámaras/dispositivos físicos en nueva ruta, tablets reales y Firefox/Safari/iPhone pendientes; HTTPS real de /gesture/ solo verificable después de despliegue autorizado. Publicación/reversión usarán únicamente el workflow de josicovila.es, con registro del SHA anterior y sin tocar otros servicios ni volúmenes.

Últimos comandos válidos: node tests/gesture-publicacion.mjs con GESTURE_TEST_PACKAGE y HTTPS local (18/18); git diff --check; git ls-remote origin refs/heads/main; docker compose -f docker-compose.gesture-review.yml up -d --build. Docker local de revisión activo en loopback 4186. Proxy HTTPS local de ensayo en 4187, certificado autofirmado fuera del repo. Siguiente acción: Josico revisa la URL y autoriza expresamente el despliegue si da su conformidad. Su petición de menú no autorizó publicar. Mantener la dificultad de WEB-02, no WEB-03. Si hay cambios de criterio sobre Analytics, la opción explicada es medir solo presentación con consentimiento; no se ha solicitado ni implementado.

## Cierre local de Git y paquete

Commit local d5ba08d, etiqueta gesture-integracion-revision-1, rama feature/gesture-web-integration, árbol limpio. Nunca se hizo push. Se añadió .gitattributes acotado a app/gesture/experiencias/** -text para evitar que Git en Windows altere finales de línea de los archivos aprobados. Se verificaron los 19 hashes tanto en el índice/commit como dentro de Gesture-integracion-revision-1.zip, no solo en el directorio de trabajo. ZIP de revisión fuera del repositorio, sin datos privados. Apache final reconstruido/activo y GET /gesture/ responde 200. No queda implementación pendiente de esta fase; se espera confirmación final de producción y las comprobaciones físicas documentadas.

## Hito 7 · Revisión solicitada: colores interiores y salida

Josico solicita que la selección y las experiencias compartan al menos los colores de la página y que exista salida a la sección anterior o menú principal. Se implementará una capa CSS local y enlaces nativos de regreso en selección y durante el juego; no un menú que ocupe el tablero. Las reglas/JS, tiempos, radios y dificultad siguen bloqueados sin cambios. El HTML de envoltura será la única excepción al manifiesto original de 19 archivos; los otros 18 y toda la lógica seguirán idénticos. Conservar manifiesto original y registrar aparte la adaptación visual autorizada. Producción NO autorizada.

Último punto estable: commit d5ba08d, etiqueta gesture-integracion-revision-1. Comando en curso: captura de geometría base en 16 escenarios (ratón/cámara simulada y ocho tamaños) para asegurar que la salida y el tema no mueven ni facilitan los objetivos. Siguiente: CSS y enlaces, comprobar geometría, salida/cámara y regresión de integración.

## Hito 8 · Tema interior y regreso verificados

Implementado tema nocturno/dorado en selección, paneles, botones y opciones mediante app/gesture/tema-experiencias.css. Fuente editorial local solo para el título de selección; tipografía de controles y Canvas conservada para no mover objetivos. Enlace Volver a Gesture en selección y en la cabecera del juego, visible también en vista limpia; flecha con nombre accesible en pantallas estrechas. Navegación nativa usa la parada pagehide ya existente. Solo se adapta el HTML de envoltura; los otros 18 archivos, toda la lógica JavaScript y la dificultad siguen intactos. Manifiesto original preservado y adaptación autorizada registrada en CAPA-VISUAL.json. Atributo Git -text para el CSS de adaptación mantiene hashes entre plataformas.

La comparación completa detectó inicialmente un aumento de 4 px de cabecera en Señalar horizontal; se compactó el enlace bajo 1120 px y se repitió. Resultado final: 32/32 tableros idénticos al original (ambos modos, ratón/cámara simulada y ocho tamaños) y 20/20 grupos de integración Chrome/Edge/HTTPS local. Se comprobó el regreso por teclado, selección, juego y vista limpia; las pistas de cámara se detienen al pulsar el enlace. Sin errores de consola ni envíos externos en los ensayos. Casos físicos pendientes sin cambios.

Últimos comandos válidos: node tests/gesture-geometria.mjs; node tests/gesture-publicacion.mjs; git diff --check. Resultados actualizados en docs/gesture/RESULTADOS-AUTOMATICOS.json y GEOMETRIA-VERIFICADA.json; capturas en evidencia/. Revisión anterior preservada en gesture-integracion-revision-1; siguiente revisión local identificada por gesture-integracion-revision-2. Siguiente: build Docker final y commit/ZIP locales de revisión. No push ni despliegue. Producción sigue pendiente de confirmación final explícita.

## Cierre de la revisión visual

Build Docker local final correcto y revisión navegable activa. Git conserva CRLF del HTML de envoltura mediante atributo acotado y acepta ese final de línea en la revisión de espacios; el resto de bytes aprobados no se transforma. Documentación, integridad y pruebas actualizadas. Revisión guardada localmente bajo gesture-integracion-revision-2, sin publicación. Próximo paso del usuario: recargar la página y comprobar colores y regreso; sigue pendiente su confirmación final explícita de despliegue.

## Hito 9 · Publicación autorizada por Josico

Josico dio confirmación final explícita para publicar y comprobar producción. Se verificó main remoto: e456b3aa77a260c8537ecd3d6f31eb1584a567f7, sin cambios desde la revisión. Revisión aprobada: fbce7eb (gesture-integracion-revision-2). Se conserva rama de integración y etiqueta local pre-gesture-publicacion-1 en la revisión anterior de producción. Se prepara un único commit squash en main para permitir reversión acotada. Workflow, Dockerfile, compose de producción y configuración compartida no se modifican.

Últimos comandos válidos: git fetch origin main; comprobación de diff sensible vacío; preparación squash local. Siguiente: commit/push normal a main (autodeploy autorizado), monitorizar GitHub Actions y verificar HTTPS, rutas, modelos, MIME, dos experiencias, cámara simulada y privacidad en producción. Si aparece un fallo atribuible a la integración, diagnosticar y revertir la integración mediante el procedimiento acotado. No tocar otros servicios ni iniciar WEB-03.
