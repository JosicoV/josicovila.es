<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>JV Studio Gesture — Tus manos son la interfaz · JosicoVila.es</title>
  <meta name="description" content="Aprender y crear con cinco experiencias: señala, agarra, descubre las matemáticas, dibuja letras en el aire y amuebla una casa con tus manos. Acceso libre, sin instalaciones ni registro.">
  <meta name="theme-color" content="#080b13">
  <meta name="referrer" content="no-referrer">
  <link rel="canonical" href="https://josicovila.es/gesture/">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="es_ES">
  <meta property="og:site_name" content="JosicoVila.es">
  <meta property="og:title" content="JV Studio Gesture · Tus manos son la interfaz">
  <meta property="og:description" content="Cinco experiencias para aprender y crear: gestos, matemáticas, letras en el aire y una casa por amueblar. Acceso libre, sin instalaciones ni registro.">
  <meta property="og:url" content="https://josicovila.es/gesture/">
  <meta name="twitter:card" content="summary">
  <meta name="twitter:title" content="JV Studio Gesture · Tus manos son la interfaz">
  <meta name="twitter:description" content="Señala, agarra, cuenta, pinta letras y amuebla una casa con tus manos. Cinco experiencias abiertas del Laboratorio de Apps de Josico Vila.">
  <link rel="icon" href="./experiencias/icono.svg" type="image/svg+xml">
  <link rel="stylesheet" href="./fuentes/fuentes.css">
  <link rel="stylesheet" href="/css/blog-styles.css">
  <link rel="stylesheet" href="./presentacion.css">
  <script defer src="./presentacion.js"></script>
</head>
<body class="jv-gesture">
<a class="jv-gesture-saltar" href="#contenido">Saltar al contenido</a>
<nav class="site-nav" aria-label="Navegación principal">
  <a class="nav-logo" href="/" aria-label="Inicio JosicoVila.es"><img src="/media/img/firma-transparente-blanco.png" alt="Josico Vila" width="120" height="36"></a>
  <button class="nav-hamburger" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="nav-links-menu"><span></span><span></span><span></span></button>
  <ul class="nav-links" id="nav-links-menu" role="list">
    <li><a href="/">Blog</a></li><li><a href="/obras/">Obras</a></li><li><a href="/mundo3D/">Mundo 3D</a></li><li><a href="/blog/guia-nuevos-jugadores/">Guía</a></li><li><a href="/laboratorio-de-apps/">Laboratorio</a></li><li><a href="/gesture/" aria-current="page">Gesture</a></li>
  </ul>
  <a class="nav-cta" href="/mundo3D/">▶ Jugar ahora</a>
</nav>
<main id="contenido" class="jv-gesture-main">
  <section class="jv-gesture-hero" aria-labelledby="titulo">
    <div>
      <a class="jv-gesture-miga" href="/laboratorio-de-apps/">← Laboratorio de Apps</a>
      <p class="jv-gesture-ceja">Interacción gestual · Experimento abierto</p>
      <h1 id="titulo">JV Studio Gesture</h1>
      <p class="jv-gesture-lema">Tus manos<br>son <em>la interfaz.</em></p>
      <p class="jv-gesture-intro">Aprender jugando. Descubre una nueva forma de interactuar con la tecnología y explorar los números, las letras y los espacios utilizando tus manos.</p>
      <p class="jv-gesture-libre">Sin instalaciones. Sin registros. Con acceso libre.</p>
      <div class="jv-gesture-acciones"><a class="jv-gesture-boton" href="#experiencias">Elegir una experiencia <span aria-hidden="true">↗</span></a><a class="jv-gesture-enlace" href="#primeros-pasos">Cómo empezar ↓</a></div>
    </div>
    <figure class="jv-gesture-figura">
      <div class="jv-gesture-figura-cabecera"><span>Un gesto. Cinco experiencias.</span><span aria-hidden="true">✦</span></div>
      <svg class="jv-gesture-mano" viewBox="0 0 480 440" role="img" aria-labelledby="mano-titulo mano-desc">
        <title id="mano-titulo">Una mano señala uno de seis círculos</title><desc id="mano-desc">El índice se acerca al círculo número tres. Un anillo representa el avance de la interacción.</desc>
        <g fill="none" stroke-width="2"><circle cx="72" cy="65" r="29" stroke="#ff7a59"/><circle cx="408" cy="65" r="29" stroke="#ffc93c"/><circle cx="190" cy="207" r="34" stroke="#4dd68c"/><circle cx="317" cy="207" r="29" stroke="#5aa9ff"/><circle cx="72" cy="358" r="29" stroke="#b08cff"/><circle cx="408" cy="358" r="29" stroke="#ff7fb4"/></g>
        <g fill="#ece8df" font-family="DM Sans, sans-serif" font-size="20" text-anchor="middle"><text x="72" y="72">1</text><text x="408" y="72">2</text><text x="190" y="214">3</text><text x="317" y="214">4</text><text x="72" y="365">5</text><text x="408" y="365">6</text></g>
        <circle class="jv-gesture-anillo" cx="190" cy="207" r="42" fill="none" stroke="#ece8df" stroke-width="3" stroke-dasharray="195 70"/>
        <path d="M214 410L205 352C189 331 171 311 165 296C161 287 168 280 176 284L200 301L180 236C176 221 193 214 199 230L219 282L220 265C220 250 237 248 242 261L247 278C251 263 267 268 270 281L273 294C280 282 294 289 296 303L301 341C302 360 295 377 289 393L289 410" fill="#161d2a" stroke="#d4b465" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        <g fill="#5fb5b5"><circle cx="190" cy="232" r="4"/><circle cx="205" cy="273" r="4"/><circle cx="220" cy="316" r="4"/><circle cx="244" cy="370" r="4"/></g>
        <path d="M190 232L205 273L220 316L244 370" fill="none" stroke="#5fb5b5" stroke-width="1.5" opacity=".8"/>
      </svg>
      <figcaption>Tú haces el gesto.<br><strong>La experiencia responde.</strong></figcaption>
      <p class="jv-gesture-nota-figura">La cámara permanece apagada hasta que decidas activarla.</p>
    </figure>
  </section>

  <section id="experiencias" class="jv-gesture-seccion" aria-labelledby="experiencias-titulo">
    <div class="jv-gesture-seccion-cabecera"><div><p class="jv-gesture-ceja">Cinco formas de aprender jugando</p><h2 id="experiencias-titulo">Empieza con un gesto.</h2></div><p>Una o dos manos, según la experiencia. A tu ritmo.<br>Sin límite de tiempo.</p></div>
    <div class="jv-gesture-experiencias">
      <article class="jv-gesture-tarjeta">
        <span class="jv-gesture-numero">Experiencia 01</span>
        <svg class="jv-gesture-esquema" viewBox="0 0 320 150" role="img" aria-label="Señala un círculo con el índice y mantenlo hasta completar el anillo"><g fill="none" stroke="#5fb5b5" stroke-width="2"><circle cx="88" cy="72" r="34"/><circle cx="88" cy="72" r="43" stroke-dasharray="210 60"/></g><text x="88" y="80" text-anchor="middle" fill="#ece8df" font-size="24">3</text><path d="M222 124L159 83L153 47C150 32 166 28 171 43L181 72L203 71C216 71 228 78 235 88L251 113" fill="none" stroke="#d4b465" stroke-width="3" stroke-linecap="round"/><path d="M127 72H145" stroke="#ece8df" stroke-width="2" stroke-dasharray="3 4"/></svg>
        <h3>01 — Señala y descubre</h3><p>Alcanza los seis círculos utilizando tu dedo índice.</p><p class="jv-gesture-detalle">Lleva el índice hasta un círculo y mantenlo quieto hasta completar el anillo. Cada marca cuenta una sola vez.</p>
        <a class="jv-gesture-boton" id="experiencia-01" href="./experiencias/">Probar Señala y descubre <span aria-hidden="true">↗</span></a>
      </article>
      <article class="jv-gesture-tarjeta">
        <span class="jv-gesture-numero">Experiencia 02</span>
        <svg class="jv-gesture-esquema" viewBox="0 0 320 150" role="img" aria-label="Junta índice y pulgar sobre una ficha, arrástrala y abre los dedos dentro del destino del mismo número"><circle cx="70" cy="76" r="26" fill="#d4b465"/><circle cx="70" cy="76" r="20" fill="none" stroke="#080b13"/><text x="70" y="84" text-anchor="middle" fill="#080b13" font-size="24">1</text><path d="M111 76H200M190 67L202 76L190 85" fill="none" stroke="#5fb5b5" stroke-width="2" stroke-dasharray="5 5"/><circle cx="250" cy="76" r="34" fill="none" stroke="#d4b465" stroke-width="2"/><text x="250" y="84" text-anchor="middle" fill="#ece8df" font-size="24">1</text><path d="M20 24L52 51M20 127L52 99M293 26L277 44M293 126L277 108" fill="none" stroke="#ece8df" stroke-width="3" stroke-linecap="round"/></svg>
        <h3>02 — Agarra y coloca</h3><p>Utiliza el índice y el pulgar para recoger las fichas y colocarlas en sus destinos.</p><p class="jv-gesture-detalle">Junta las yemas sobre la ficha, llévala al destino del mismo número y abre los dedos con su centro dentro. Si sueltas fuera, vuelve a recogerla.</p>
        <a class="jv-gesture-boton" id="experiencia-02" href="./experiencias/?modo=agarrar">Probar Agarra y coloca <span aria-hidden="true">↗</span></a>
      </article>
      <article class="jv-gesture-tarjeta">
        <span class="jv-gesture-numero">Experiencia 03</span>
        <svg class="jv-gesture-esquema" viewBox="0 0 320 150" role="img" aria-label="Objetos que se agrupan para sumar y restar"><g fill="#d4b465"><circle cx="50" cy="64" r="18"/><circle cx="95" cy="64" r="18"/></g><path d="M139 64h32m-16-16v32" stroke="#5fb5b5" stroke-width="4"/><circle cx="211" cy="64" r="18" fill="#ed7666"/><path d="M252 54h32m-32 20h32" stroke="#ece8df" stroke-width="4"/></svg>
        <h3>03 — Matemáticas con tus manos</h3><p>Descubre los números, las sumas y las restas aprendiendo con tus manos.</p><p class="jv-gesture-detalle">Mueve objetos con la pinza y muestra el resultado con tus dedos. Diez niveles y tres modalidades para explorar, aprender y jugar, sin prisas ni penalizaciones.</p>
        <a class="jv-gesture-boton" id="experiencia-03" href="./experiencias/matematicas.html">Probar Matemáticas <span aria-hidden="true">↗</span></a>
      </article>
      <article class="jv-gesture-tarjeta">
        <span class="jv-gesture-numero">Experiencia 04</span>
        <svg class="jv-gesture-esquema" viewBox="0 0 320 150" role="img" aria-label="El índice sigue el recorrido guiado de la letra L"><path d="M108 24v102h104" fill="none" stroke="#ece8df" stroke-width="18" stroke-linecap="round" stroke-linejoin="round"/><path d="M108 24v68" stroke="#ed7666" stroke-width="12" stroke-linecap="round"/><circle cx="108" cy="92" r="10" fill="#d4b465"/></svg>
        <h3>04 — Pinta las letras</h3><p>Aprende a dibujar letras en el aire siguiendo el camino con el índice.</p><p class="jv-gesture-detalle">Practica trazos y las letras H, O, L y A, o pinta HOLA. Una guía visual indica el recorrido y te ayuda a retomarlo donde lo dejaste.</p>
        <a class="jv-gesture-boton" id="experiencia-04" href="./experiencias/letras.html">Probar Pinta las letras <span aria-hidden="true">↗</span></a>
      </article>
      <article class="jv-gesture-tarjeta jv-gesture-tarjeta-ancha">
        <svg class="jv-gesture-esquema" viewBox="0 0 320 190" role="img" aria-label="Plano de una vivienda con un sofá, una mesa y una cama colocados a escala"><path d="M30 20H290V170H196M164 170H30V20M180 20V72M180 104V170M180 96H214M246 96H290" fill="none" stroke="#ece8df" stroke-width="5" stroke-linecap="square"/><path d="M164 170V138A32 32 0 0 1 196 170" fill="none" stroke="#5fb5b5" stroke-width="1.5" stroke-dasharray="4 4"/><g fill="none" stroke="#d4b465" stroke-width="2.5"><rect x="48" y="36" width="84" height="32" rx="5"/><path d="M48 46H132M76 46V68M104 46V68"/><circle cx="88" cy="118" r="20"/><rect x="226" y="32" width="50" height="52" rx="4"/><path d="M226 48H276"/></g><rect x="206" y="118" width="68" height="28" rx="4" fill="#5fb5b522" stroke="#5fb5b5" stroke-width="2.5" stroke-dasharray="6 4"/><circle cx="206" cy="146" r="6" fill="#4d9577"/><circle cx="222" cy="154" r="6" fill="#d4b465"/></svg>
        <div><span class="jv-gesture-numero">Experiencia 05</span>
        <h3>05 — Gesture Home</h3><p>Amuebla una casa con tus manos sobre un plano a escala.</p><p class="jv-gesture-detalle">Agarra sofás, mesas y camas con la pinza, llévalos a su estancia y gíralos. Cada mueble conserva sus medidas reales y te avisa si no cabe. Al terminar, puedes descargar tu plano.</p>
        <a class="jv-gesture-boton" id="experiencia-05" href="./home/">Probar Gesture Home <span aria-hidden="true">↗</span></a></div>
      </article>
    </div>
    <p class="jv-gesture-alternativa">¿Prefieres probar sin cámara? En todas las experiencias puedes usar ratón o toque. También hay controles de teclado.</p>
  </section>

  <section id="primeros-pasos" class="jv-gesture-seccion" aria-labelledby="pasos-titulo">
    <p class="jv-gesture-ceja">Antes de empezar</p><h2 id="pasos-titulo">Haz sitio a tus manos.</h2>
    <ol class="jv-gesture-pasos">
      <li><span aria-hidden="true">☀</span><h3>Busca buena luz</h3><p>Colócate frente a la cámara y deja espacio para que se vea la mano completa.</p></li>
      <li><span aria-hidden="true">◎</span><h3>Activa tu cámara</h3><p>Pulsa «Activar cámara» y acepta el permiso del navegador. No se usa el micrófono.</p></li>
      <li><span aria-hidden="true">↔</span><h3>Elige tu mano</h3><p>Izquierda o derecha para señalar y mover. En Matemáticas puedes responder con los dedos de ambas manos.</p></li>
      <li><span aria-hidden="true">✦</span><h3>Explora sin prisa</h3><p>Sigue los números y las señales. Pulsa «Detener cámara» en cualquier momento.</p></li>
    </ol>
    <details class="jv-gesture-ayuda"><summary>¿No aparece la cámara o cuesta reconocer la mano?</summary><p>Comprueba el permiso de cámara del navegador y que otra aplicación no la esté usando. En las opciones o ajustes puedes seleccionar otro dispositivo y consultar las ayudas disponibles. Acerca un poco la mano, mejora la luz y evita tapar las yemas. Si tu dispositivo va lento, prueba sin cámara con ratón, dedo o teclado.</p></details>
  </section>

  <section id="proyecto" class="jv-gesture-seccion jv-gesture-contexto" aria-labelledby="proyecto-titulo">
    <div><p class="jv-gesture-ceja">Del taller al navegador</p><h2 id="proyecto-titulo">Una investigación<br>que se puede tocar.</h2></div>
    <div><p>JV Studio Gesture es una iniciativa experimental de Josico Vila para explorar la interacción gestual, la educación y la accesibilidad. Un pequeño laboratorio abierto donde probar cómo se relacionan nuestros movimientos con la tecnología.</p><p>Las cinco experiencias invitan a señalar, agarrar y colocar, descubrir las matemáticas con nuestras manos, aprender a dibujar letras en el aire y distribuir los muebles de una casa. Matemáticas ofrece diez niveles con objetos y respuestas con los dedos. Pinta las letras permite practicar trazos, H, O, L, A y la palabra HOLA, con guías visuales. Gesture Home propone un plano a escala y un catálogo de muebles con medidas reales. En paralelo seguimos investigando el control de Windows mediante gestos en la aplicación de escritorio, actualmente en desarrollo. Esa función no forma parte de estas experiencias web.</p></div>
  </section>

  <section id="privacidad" class="jv-gesture-privacidad" aria-labelledby="privacidad-titulo">
    <div><p class="jv-gesture-ceja">Tu cámara, bajo tu control</p><h2 id="privacidad-titulo">El gesto se queda<br>en tu dispositivo.</h2></div>
    <div><ul><li>La cámara solo se activa cuando pulsas «Activar cámara» y concedes el permiso.</li><li>Las imágenes y las coordenadas de las manos se procesan localmente; la experiencia no las envía a servidores.</li><li>Sin micrófono, grabaciones automáticas ni analítica en esta página o en las experiencias.</li><li>Puedes detener la cámara en cualquier momento. Al salir de la experiencia se detienen sus pistas.</li></ul><p>Los modelos y archivos de la experiencia se descargan desde esta web. Como en cualquier visita, el servidor recibe las peticiones de esos archivos. Otras secciones del sitio tienen su propia configuración de cookies estadísticas.</p><p>El informe TXT es opcional: solo se descarga si lo solicitas y contiene tiempos, contadores y datos de la actividad, no imágenes ni posiciones de tus manos.</p><p>Gesture Home guarda tu distribución de muebles solo en este navegador, para que la encuentres al volver. El plano en PNG se descarga si lo pides y nunca incluye la cámara.</p><a class="jv-gesture-enlace" href="/politica-de-privacidad.html">Política de privacidad del sitio ↗</a></div>
  </section>
</main>
<footer class="jv-gesture-footer"><span class="jv-gesture-firma">Josico Vila</span><p>© <?= date('Y') ?> · Laboratorio de Apps</p><div><a href="/laboratorio-de-apps/">Volver al laboratorio</a><a href="./experiencias/recursos/licencias/LEEME.txt">Licencias de las experiencias</a><a href="./fuentes/licencias/ORIGEN.json">Fuentes y licencias</a></div></footer>
</body>
</html>
