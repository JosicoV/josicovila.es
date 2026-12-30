# Pruebas y privacidad · integración Gesture

## Aprobación y conservación

Josico declara WEB-01 y WEB-02 probados y aprobados personalmente, incluida la dificultad de colocar las fichas. Se usa el build aprobado de WEB-02 0.2.0 con ambos modos; `BUILD-APROBADO.json` conserva la referencia de 19 archivos. Tras la petición de coherencia visual, 18 permanecen idénticos y el HTML incorpora estilos y enlaces de regreso; `CAPA-VISUAL.json` registra esa única excepción y los hashes de adaptación. La lógica JS y todos los recursos del detector no cambian. Las pruebas nuevas de integración no sustituyen esa aprobación ni añaden experiencias.

## Evidencia automática

- WEB-02 original: 88/88 unitarias, build correcto, 28/28 pruebas Chrome, sin modificar sus fuentes.
- Sitio anterior: `tests/obras-piloto.php` supera sus 21 canonical HTTPS en ambos hosts antes y después de integrar; lint PHP de la nueva página correcto.
- `tests/gesture-publicacion.mjs`: comprobaciones agrupadas sobre Apache real; resultados en el estado y evidencia local `Resultados-integracion.json`. Chrome y Edge instalados. Incluye ocho viewports (2560×1080, 1920×1080, 1366×768, 1024×768, 768×1024, 390×844, 844×390 y 320×568), menú por teclado, metadatos, límites horizontales, dos rondas 6/6 sin cámara, táctil, DPR2 y orientación.
- Cámara **simulada** con detector real 0.10.35: modelo, WASM y GPU/CPU de la librería según disponibilidad; vídeo solo tras pulsar; `audio:false`, preferencia `facingMode:user`, un flujo al cambiar de modo, pistas ended al detener y llamada a stop al navegar fuera.
- El primer ensayo de abandono falló porque los mensajes de consola se perdían durante la navegación. Se comprobó con un contador síncrono de ensayo que las dos paradas sí ocurrían y se corrigió la prueba. No se modificó el juego para hacerla pasar. Ese contador existe solo en el navegador de pruebas, no en la aplicación.
- Permisos denegados y dos reintentos sin recargar en Chrome y Edge.
- HTTPS local con certificado autofirmado de ensayo: contexto seguro, sin contenido mixto, carga del detector y recursos. No es una comprobación de la nueva ruta en producción.

## Privacidad comprobada

| Requisito | Evidencia y alcance |
| --- | --- |
| Consentimiento de cámara | No hay getUserMedia al cargar landing o experiencia; se llama después de Activar cámara. La autorización del navegador sigue siendo necesaria. |
| Sin micrófono | Constraints audio:false y Permissions-Policy microphone=(). |
| Procesamiento local | Detector de MediaPipe en la pestaña; recursos del propio origen; código aprobado sin subida ni grabación. |
| No enviar imágenes/coordenadas | En los ensayos solo GET a archivos del propio origen, sin cuerpos; no se añade Analytics y CSP connect-src self limita conexiones externas. Se revisó el código y se conserva la librería fijada. No es una certificación universal frente a extensiones, navegadores modificados o futuras actualizaciones. |
| Sin grabación automática | No se añade API de grabación ni endpoints de subida; el TXT continúa siendo una descarga voluntaria de tiempos/contadores. |
| Detener y salir | Pistas ended al detener, stop observado al abandonar; el bucle se invalida. El modelo puede conservarse dentro de la misma página al parar para permitir reintentos, como en la versión aprobada. |
| Cookies y Analytics | Probado sin elección y con jv_analytics_consent=aceptar/rechazar: en /gesture/ y experiencias no se carga consentimiento.js, gtag ni Google Fonts remotos. El resto del sitio conserva su consentimiento habitual. |
| HTTPS/MIME | Probado en HTTPS local y Apache real; WASM application/wasm, modelo application/octet-stream. HTTPS público existente responde correctamente, pero la nueva ruta solo podrá verificarse allí tras autorización y despliegue. |
| Licencias | MediaPipe/Hand Landmarker Apache 2.0 y Montserrat OFL conservados del build; cuatro fuentes del sitio bajo OFL con textos y orígenes locales en fuentes/licencias. |

Las cookies ya existentes del dominio pueden acompañar las peticiones HTTP normales al servidor; no se promete que no existan cookies en el navegador. La nueva zona no las consulta ni las crea. Como cualquier sitio, el servidor ve solicitudes de archivos, IP y cabeceras; no se presenta la ausencia de envío de vídeo como ausencia de todo tratamiento de datos del sitio. No se altera la política general ni la analítica del catálogo.

## Compatibilidad física pendiente

| Plataforma/caso | Estado |
| --- | --- |
| Windows Chrome/Edge, interfaz e inferencia | Superado en automatización con cámara simulada; aprobación física de las experiencias originales aportada por Josico |
| Escritorio, portátil y ultrapanorámico | Viewports superados; monitor/cámara original ya aprobados, nueva ruta física pendiente |
| Móvil vertical/horizontal y tablet | Viewports, táctil y DPR2 superados; dispositivos físicos pendientes |
| Cámara frontal y selección real de dispositivos | Preferencia frontal comprobada en constraints; cambio físico de cámara y orientación con mano real pendientes |
| Firefox/Safari/iPhone | Pendientes; no disponibles en la batería ejecutada |
| Rendimiento móvil y red lenta | Pendiente medir en hardware real; primera descarga de modelo relevante |

Prueba física breve de la integración: abrir la revisión por localhost en Windows y comprobar los dos accesos con Redmi; en el Redmi usar reenvío USB de 4186 a localhost:4186 para disponer de un contexto seguro sin exponer el servidor local. En producción, tras autorización, comprobar cámara frontal, permiso, selección de mano, dos rondas y parada, vertical/horizontal. No cambiar parámetros para facilitar la colocación.

## Enlace independiente en el menú

Petición incorporada: Gesture aparece en el menú principal de Blog (listados, artículos y etiquetas), Obras (su plantilla común), Laboratorio y la presentación Gesture. La ficha del Laboratorio sigue disponible. Se comprueban cuatro rutas a ocho anchuras, incluyendo el umbral 760/761 px, apertura móvil y ausencia de solapes en escritorio, en Chrome y Edge. No se altera el menú del Mundo 3D ni las experiencias aprobadas.

## Resultado final registrado

20 grupos de integración superados, 0 fallidos, en Chrome/Edge y HTTPS local. Resultado detallado sin datos de personas en RESULTADOS-AUTOMATICOS.json. Cámara siempre simulada en esta batería. Auditoría npm de dependencias de ejecución de WEB-02: 0 vulnerabilidades conocidas comunicadas por npm audit --omit=dev; no es una auditoría exhaustiva del modelo o del navegador. Contenido público nuevo: 34 archivos, aproximadamente 30,7 MB en disco; primera carga medida de modelo + variante SIMD: aproximadamente 11,1 MB transferidos, además de interfaz/fuentes. El WASM de 11,15 MB se sirvió comprimido a unos 3,29 MB. La otra variante WASM queda disponible para compatibilidad, no se cargan ambas en el ensayo. Muestras orientativas en esta revisión: 21 FPS con GPU y vídeo simulado; rendimiento físico móvil pendiente.

## Revisión visual y salida solicitadas por Josico

La selección y los paneles de ambas experiencias incorporan colores nocturnos/dorados del sitio. El enlace Volver a Gesture permanece visible al jugar y en vista limpia; su versión compacta tiene nombre accesible y no sustituye al botón de detener cámara. El regreso nativo activa la parada ya existente al abandonar la experiencia. Se comprueba con cámara simulada en ambos navegadores.

Se añadió tests/gesture-geometria.mjs: compara el original aprobado servido por separado con la versión adaptada, en ambos modos, ratón/cámara simulada y ocho tamaños. La primera comparación encontró 4 px de aumento de cabecera en Señalar horizontal; se compactó el enlace bajo 1120 px para conservar la geometría. No se ajustó ningún radio, regla ni tolerancia para hacer pasar la prueba. Las marcas decorativas se ocultan bajo 480 px, manteniendo el recuento 0/6 y los seis objetivos completos.

Cierre de la revisión visual: 32/32 geometrías idénticas al original (GEOMETRIA-VERIFICADA.json) y 20/20 grupos de integración superados. Salida comprobada por enlace nativo con cámara simulada en Chrome y Edge; las pistas se detienen al regresar.
