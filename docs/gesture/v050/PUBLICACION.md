# Gesture 0.5.0 · Gesture Home

Añade la quinta experiencia, Gesture Home, en `/gesture/home/`. Las cuatro anteriores siguen en la 0.4.3, sin cambios.

- `app/gesture/home/`: compilación de WEB-05. Usa el modelo y el WASM de `../experiencias/recursos/`; **no retirar esa carpeta**.
- `app/gesture/index.php` y `presentacion.css`: tarjeta 05, textos y privacidad.
- `app/gesture/experiencias/experiencias.html`: tarjeta de Home.
- `app/laboratorio-apps.json`: cinco experiencias, v0.5.0.

Sin cambios de contenedor, volúmenes, `.htaccess`, dependencias ni datos. Home no lleva voces.

Despliegue: push a main, con el workflow de siempre. Comprobar que main sigue en la base; si no, integrar y repetir pruebas.

Recuperación: `git revert` del commit de esta versión y push a main. Base anterior: d15448f. No forzar el historial. Las distribuciones guardadas están en el navegador de cada visitante y no se pierden.
