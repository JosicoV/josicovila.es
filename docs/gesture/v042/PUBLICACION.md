# Gesture 0.4.2

Aprobada por Josico en local. «Pinta las letras» guía con una voz sintética: 22 frases, botón «Voz: sí/no» y, al terminar con la cámara, los círculos Continuar y Repetir. Las otras tres experiencias no cambian.

Las voces **no están en este repositorio**. El contenedor las monta desde `../data/gesture-voces` en `/gesture/experiencias/locuciones/web04/`. Hay que subirlas al servidor antes del despliegue. Si faltan, el juego sigue con texto. Para cambiarlas basta con sustituir los WAV en el servidor.

Publicación: push a main, con el workflow de siempre. El contenedor se recrea al añadir el volumen.

Recuperación: revertir los commits de esta versión y hacer push a main. Base anterior: b8a6f0ce566046d7b9970eeadd03c58c6b0c4438. No forzar el historial.
