# Gesture v0.4.0 · revisión previa y despliegue autorizado

Josico autoriza expresamente la integración, las comprobaciones y la publicación conjunta de WEB-03/04 si las validaciones resultan satisfactorias. Esta autorización posterior sustituye la aprobación pendiente que consta en el relevo de Claude. Sin WEB-05 ni trabajo paralelo.

## Base y entrega

- Main anterior: `1434d185d23b4f2cee8ebdb1d801f22bc7ea2d02`. No hay commits posteriores al iniciar esta integración. Los veinte recursos comprobados de la versión publicada coinciden con la revisión aprobada anterior. El workflow registra el SHA real del VPS antes y después.
- Rama: `feature/gesture-v040`. Integración final mediante avance rápido de main, un commit identificable y un solo push que activa el workflow habitual. Sin force-push ni workflow_dispatch adicional.
- Fuente de Claude: `23538e2`, etiqueta `web-04-revision-1`; WEB-03 base `ab413ed`. Copia independiente de revisión. Paquete `WEB04-conjunta-0.4.0.zip`: SHA-256 `7900c93eb4bced293ca775c365ce69587bb685e8a49a1f00481ddbf7fb457d7e`, 12.806.483 bytes.
- 43 archivos del payload público. JavaScript, CSS, SVG, modelo y WASM preservados en sus bytes; cuatro HTML adaptados para enlaces, tema previo, rótulos públicos y atributo de versión. Las diferencias de reconstrucción previas a adaptar son finales de línea en dos HTML y un salto antes del cierre de letras.
- Manifiesto independiente en BUILD-APROBADO.json. Los manifiestos de versiones anteriores se conservan como historial.

## Comportamiento y privacidad

Cuatro experiencias: Señala y descubre, Agarra y coloca, Matemáticas con tus manos y Pinta las letras. Portada y catálogo mantienen estilo y rutas anteriores; se añaden las dos tarjetas educativas. El selector permite regresar a la portada; las páginas educativas regresan al selector. WEB-01/02 conservan el tema y el enlace de salida publicados.

No se añaden locuciones: WEB-03 y WEB-04 aprobados son silenciosos. El manifiesto de textos heredado existe, pero no se importa un reproductor ni se solicitan archivos de audio. No hay audios que conservar o perder en la entrega; la futura voz educativa no se anuncia disponible. No se incluyen muestras de clonación, grabaciones, informes privados ni el revisor de audio.

Cámara por acción expresa y permiso. Camara solicita audio false; detector local único por página y recursos del propio origen. No se integran Analytics ni código de cookies en Gesture. Las pruebas incluyen consentimientos previos aceptar/rechazar/ausente. Sin envíos de imágenes, coordenadas ni cuerpos de petición en los ensayos; sin MediaRecorder, identificación ni imágenes persistentes en las experiencias nuevas. TXT solo por descarga voluntaria, con datos de actividad y sin posiciones/fotogramas. No se certifica cumplimiento legal ni metodología educativa.

HTML no-cache; recursos con nombre hash inmutables; modelo/WASM con revalidación a 24 h y huella fija. No se cambia caché global de otros sitios. Se conserva CSP, cámara propia y microphone=(), MIME application/wasm y licencias. Cuatro HTML con noindex; la portada mantiene canonical y metadatos educativos. La nueva versión llega al recargar el HTML; no se fuerza una sesión ya abierta.

## Evidencia local

132 unitarias y build correctos. Regresión: WEB-01/02 28, WEB-03 14 y WEB-04 27 pruebas de navegador superadas. HOLA dio un fallo intermitente al leer datos de diagnóstico antes de su siguiente dibujo: pasó tres veces en serie sin cambiar motores; se esperó un animation frame en el ayudante de pruebas de la copia y después pasaron las 27 completas. El parche de prueba se conserva para el siguiente relevo; no cambia el payload.

Apache/PHP real en subruta `/gesture/experiencias/`: 19 grupos heredados y 9 grupos nuevos Chrome/Edge superados. Incluyen las cuatro entradas, recargas, retorno, responsive, matemáticas con manipulación y tres operandos, HOLA por teclado, cámara única, solo vídeo y parada/abandono. Los 43 archivos públicos coinciden con el manifiesto. La revisión de geometría detectó inicialmente el enlace de regreso fuera del grupo de salidas: se corrigió antes de publicar y **32/32 tableros** son exactamente iguales al WEB-02 aprobado, en ambos modos, ratón/cámara simulada y ocho tamaños. No se relaja su dificultad.

PHP lint correcto y prueba Obras 21 canonical HTTPS en ambos hosts correcta. Docker local de revisión aislado; no configura redes, medios ni volúmenes del VPS. No se cambian Dockerfile, compose de producción, Apache global, medios de otras aplicaciones ni datos.

**Todo reconocimiento automatizado usa geometría o vídeo simulado. No son pruebas físicas de Josico, niños, Redmi, tablets, Safari, Firefox o iPhone.** Siguen pendientes. El trazo de letras es una propuesta por revisar con una educadora; no certificación Montessori ni herramienta terapéutica.

## Despliegue y recuperación

El mismo workflow SSH y compose habitual despliega solo josicovila.es. Se añade registro del commit anterior/final y una comprobación que aborta si hay cambios locales versionados en el VPS. No se alteran claves, usuarios, puertos, redes, bases de datos ni servicios ajenos.

Tras revisar el diff completo y confirmar main remoto sin cambios, commit en la rama, avance rápido de main y push normal. Supervisar una única ejecución. Si tarda, comprobar primero workflow y estado de Actions; no lanzar duplicados. Después ejecutar las dos baterías de integración contra HTTPS público y comparar los 43 recursos.

Reversión preferida desde main actualizado y limpio: `git revert <commit-v040>`; revisar el diff, commit de reversión y `git push origin main`. Conserva cambios posteriores y activa el mismo despliegue. No reset --hard, no force-push ni borrado de volúmenes. Referencia anterior `1434d18` y etiqueta local `pre-gesture-v040`. Si hay cambios locales en el VPS, conservarlos y diagnosticar antes de actuar.

Resultados reales de publicación, SHA nuevo y ejecución de Actions se registran después del despliegue en el informe local de entrega para evitar un segundo despliegue solo por actualizar documentación.
