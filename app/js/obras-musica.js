(() => {
    const catalogo = document.querySelector('.obras-albumes');
    const panel = document.querySelector('.obras-reproductor');
    const audio = panel.querySelector('audio');
    const titulo = panel.querySelector('[data-titulo]');
    const nombreAlbum = panel.querySelector('[data-album-activo]');
    const estado = panel.querySelector('[data-error]');
    const boton = panel.querySelector('[data-reproducir]');
    const posicion = panel.querySelector('input[type="range"]');
    const transcurrido = panel.querySelector('[data-transcurrido]');
    const duracion = panel.querySelector('[data-duracion]');
    const saltos = {
        albumAnterior: panel.querySelector('[data-salto="album-anterior"]'),
        pistaAnterior: panel.querySelector('[data-salto="pista-anterior"]'),
        pistaSiguiente: panel.querySelector('[data-salto="pista-siguiente"]'),
        albumSiguiente: panel.querySelector('[data-salto="album-siguiente"]'),
    };
    const disco = panel.querySelector('.obras-plato-disco');
    const sinMovimiento = matchMedia('(prefers-reduced-motion: reduce)');
    const albumes = Array.from(catalogo.querySelectorAll('.album'), album => ({
        elemento: album,
        galleta: album.querySelector('.vinilo').style.getPropertyValue('--galleta'),
        nombre: album.querySelector('[data-reproducir-album]').textContent.trim(),
        pistas: [...album.querySelectorAll('[data-pista]')],
    }));
    let albumActual = 0;
    let indiceActual = 0;
    let pistaActual = null;

    function formatoTiempo(segundos) {
        const total = Math.floor(segundos);
        return `${Math.floor(total / 60)}:${String(total % 60).padStart(2, '0')}`;
    }

    function actualizarTiempo() {
        const disponible = Number.isFinite(audio.duration) && audio.duration > 0;
        const actual = formatoTiempo(audio.currentTime);
        posicion.disabled = !disponible;
        posicion.max = disponible ? Math.ceil(audio.duration) : 0;
        posicion.value = Math.floor(audio.currentTime);
        panel.style.setProperty('--avance', disponible ? audio.currentTime / audio.duration : 0);
        transcurrido.textContent = actual;
        duracion.textContent = disponible ? formatoTiempo(audio.duration) : '–:––';
        posicion.setAttribute('aria-valuetext', disponible ? `${actual} de ${duracion.textContent}` : actual);
    }

    function actualizarBoton() {
        const pausado = audio.paused || audio.ended;
        const etiqueta = pausado ? 'Reproducir' : 'Pausar';
        document.body.classList.toggle('sonando', !pausado);
        boton.setAttribute('aria-label', etiqueta);
        boton.title = etiqueta;
    }

    /* Pone en el plato el vinilo del álbum elegido, con su carátula como etiqueta */
    function cambiarDisco(album) {
        if (album.elemento.classList.contains('en-el-plato')) return;
        for (const otro of albumes) otro.elemento.classList.toggle('en-el-plato', otro === album);
        panel.style.setProperty('--galleta', album.galleta || 'none');
        if (!panel.hidden && !sinMovimiento.matches) {
            disco.animate(
                [{ transform: 'translate(-70px, 30px) rotate(-50deg)', opacity: 0 }, { transform: 'none', opacity: 1 }],
                { duration: 700, easing: 'cubic-bezier(.16, 1, .3, 1)' },
            );
        }
    }

    function seleccionar(indiceAlbum, indicePista, reproducirAhora) {
        const album = albumes[indiceAlbum];
        const pista = album?.pistas[indicePista];
        if (!pista) return;

        if (pista !== pistaActual) {
            pistaActual?.removeAttribute('aria-current');
            pistaActual = pista;
            pistaActual.setAttribute('aria-current', 'true');
            albumActual = indiceAlbum;
            indiceActual = indicePista;
            titulo.textContent = pista.textContent.trim();
            nombreAlbum.textContent = album.nombre;
            cambiarDisco(album);
            estado.textContent = '';
            audio.src = pista.href;
            actualizarTiempo();
            actualizarBoton();
            saltos.albumAnterior.disabled = albumActual === 0;
            saltos.albumSiguiente.disabled = albumActual === albumes.length - 1;
            saltos.pistaAnterior.disabled = indiceActual === 0;
            saltos.pistaSiguiente.disabled = indiceActual === album.pistas.length - 1;
        }

        if (!reproducirAhora) return;
        estado.textContent = '';
        audio.play().catch(error => {
            if (pista === pistaActual && error.name !== 'AbortError') {
                estado.textContent = error.name === 'NotAllowedError'
                    ? 'Pulsa Reproducir para iniciar el audio.'
                    : `No se pudo reproducir «${pista.textContent.trim()}».`;
            }
        });
    }

    catalogo.addEventListener('click', event => {
        if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.altKey || event.shiftKey) {
            return;
        }

        /* La portada es un atajo del título; en el álbum que ya suena, alterna la pausa */
        const funda = event.target.closest('.funda');
        if (funda) {
            const album = funda.closest('.album');
            if (album.classList.contains('en-el-plato')) boton.click();
            else album.querySelector('[data-reproducir-album]').click();
            return;
        }

        const enlace = event.target.closest('a[data-pista], a[data-reproducir-album]');
        if (!enlace) return;

        event.preventDefault();
        const indiceAlbum = albumes.findIndex(album => album.pistas[0].closest('.album') === enlace.closest('.album'));
        const indicePista = enlace.matches('[data-pista]') ? albumes[indiceAlbum].pistas.indexOf(enlace) : 0;
        seleccionar(indiceAlbum, indicePista, true);
    });

    boton.addEventListener('click', () => {
        if (audio.paused || audio.ended) seleccionar(albumActual, indiceActual, true);
        else audio.pause();
    });
    saltos.albumAnterior.addEventListener('click', () => seleccionar(albumActual - 1, 0, !audio.paused));
    saltos.albumSiguiente.addEventListener('click', () => seleccionar(albumActual + 1, 0, !audio.paused));
    saltos.pistaAnterior.addEventListener('click', () => seleccionar(albumActual, indiceActual - 1, !audio.paused));
    saltos.pistaSiguiente.addEventListener('click', () => seleccionar(albumActual, indiceActual + 1, !audio.paused));
    posicion.addEventListener('input', () => {
        audio.currentTime = Math.min(Number(posicion.value), audio.duration);
    });

    for (const evento of ['loadedmetadata', 'durationchange', 'timeupdate', 'emptied']) {
        audio.addEventListener(evento, actualizarTiempo);
    }
    for (const evento of ['play', 'pause', 'ended']) {
        audio.addEventListener(evento, actualizarBoton);
    }
    audio.addEventListener('ended', () => {
        seleccionar(albumActual, indiceActual + 1, true);
    });

    audio.addEventListener('error', () => {
        if (pistaActual) estado.textContent = `No se pudo cargar «${pistaActual.textContent.trim()}».`;
    });

    seleccionar(0, 0, false);
    panel.hidden = false;
    const reservarEspacio = () => document.documentElement.style.setProperty('--alto-reproductor', `${panel.offsetHeight}px`);
    reservarEspacio();
    new ResizeObserver(reservarEspacio).observe(panel);
})();
