# Handoff · Integración Gesture preparada, no desplegada

Leer primero ESTADO.md y docs/gesture/REVISION-PREVIA.md. Objetivo activo: primera integración/publicación en josicovila.es de WEB-01 y WEB-02 aprobados por Josico. No desarrollar WEB-03 ni cambiar la dificultad. Todo se preparó en clon nuevo y rama feature/gesture-web-integration, base e456b3a. La revisión local se identifica mediante la etiqueta gesture-integracion-revision-2.

## Estado seguro para retomar

- URL local: http://localhost:4186/gesture/ ; Apache/PHP en contenedor jv-gesture-review-web, independiente de otros proyectos. Lanzador Iniciar-Revision-Gesture.cmd.
- Build de WEB-02 con 18 archivos originales intactos; solo HTML de envoltura adaptado por petición de Josico, CSS nocturno/dorado y enlaces nativos para salir. CAPA-VISUAL.json documenta la excepción. JS, recursos y dificultad sin cambios. Landing, ficha de catálogo, sitemap y enlace Gesture en los menús principales (petición adicional de Josico).
- 88 unitarias y 28 navegador del proyecto original; 20 grupos de integración y comparación geométrica idéntica en 32 escenarios en Chrome/Edge/HTTPS local; cuatro PHP lint y prueba Obras 21 canonical, todo correcto. Detector real con cámara simulada: no afirmar nueva prueba física.
- Carpeta original del sitio y WEB-02 sin cambios de fuentes; informes privados fuera del repo. Ningún acceso de escritura al VPS ni cambios en Route Partner, josicovila.com u otros servicios.
- No se ha hecho push, merge ni workflow_dispatch. No confundir la aprobación previa de los juegos o «me gusta la idea» con permiso de despliegue. Falta confirmación final explícita de Josico.

## Analytics

Josico preguntó por qué se dejó fuera. Se explicó que Analytics no envía automáticamente vídeo y que puede tener sentido medir la presentación con consentimiento manteniendo el juego limpio. No pidió implementarlo todavía. Landing y experiencias siguen sin Analytics; el resto del sitio conserva su consentimiento habitual. No reintroducir scripts externos en las experiencias sin revisión explícita.

## Próxima acción

Entregar/leer el informe previo y esperar confirmación de publicación. Si llega, revisar estado/remote main y workflows actuales, registrar SHA de retorno, integrar sin sobrescribir cambios y seguir DESPLIEGUE-Y-REVERSION.md. main/master o workflow_dispatch despliegan automáticamente. No ejecutar ninguno anticipadamente. Si main cambia, actualizar rama de integración y repetir pruebas afectadas. No force-push ni reset destructivo.

Recursos: BUILD-APROBADO.json, RESULTADOS-AUTOMATICOS.json y PRUEBAS-Y-PRIVACIDAD.md. Evidencia y capturas locales adicionales en C:/JV-Studio-Gesture/Publicacion-Web-01/evidencia, fuera del contenido público. HTTPS local de ensayo usa proxy en 4187 y certificado autofirmado privado de prueba fuera del repositorio; no es el certificado público. Cámara Redmi en nueva ruta, tablet, Firefox/Safari/iPhone y rendimiento móvil siguen pendientes de comprobación física.
