(() => {
    const medicion = 'G-MZ739R29ER';
    const clave = 'jv_analytics_consent';
    const dominio = /^(www\.)?josicovila\.es$/i.test(location.hostname) ? '; Domain=josicovila.es' : '';
    const seguro = location.protocol === 'https:' ? '; Secure' : '';
    const ingles = document.documentElement.lang === 'en';
    const texto = ingles ? {
        titulo: 'Analytics cookies',
        mensaje: 'We use analytics cookies to measure how this site is used. Do you allow them?',
        politica: 'Privacy policy',
        aceptar: 'Accept',
        rechazar: 'Reject',
        ajustes: 'Cookie settings',
    } : {
        titulo: 'Cookies estadísticas',
        mensaje: 'Utilizamos cookies estadísticas para medir el uso del sitio. ¿Nos permites usarlas?',
        politica: 'Política de privacidad',
        aceptar: 'Aceptar',
        rechazar: 'Rechazar',
        ajustes: 'Preferencias de cookies',
    };

    const leerEleccion = () => document.cookie.split('; ').find(cookie => cookie.startsWith(clave + '='))?.split('=')[1];
    let cargado = false;
    window['ga-disable-' + medicion] = true;

    function cargarAnalytics() {
        if (cargado) return;
        cargado = true;
        window['ga-disable-' + medicion] = false;
        window.dataLayer = window.dataLayer || [];
        window.gtag = function () { window.dataLayer.push(arguments); };
        window.gtag('js', new Date());
        window.gtag('config', medicion);
        const script = document.createElement('script');
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtag/js?id=' + medicion;
        document.head.append(script);
    }

    function desactivarAnalytics() {
        window['ga-disable-' + medicion] = true;
        for (const cookie of document.cookie.split('; ')) {
            const nombre = cookie.split('=')[0];
            if (!/^_ga(?:_[\w-]+)?$/.test(nombre)) continue;
            const borrar = nombre + '=; Path=/; Max-Age=0';
            document.cookie = borrar;
            if (dominio) document.cookie = borrar + dominio;
            document.cookie = borrar + '; Domain=' + location.hostname;
        }
        if (cargado) location.reload();
    }

    const aviso = document.createElement('section');
    aviso.className = 'jv-consentimiento';
    aviso.id = 'jv-consentimiento-aviso';
    aviso.setAttribute('aria-labelledby', 'jv-consentimiento-titulo');
    aviso.innerHTML = `
        <h2 id="jv-consentimiento-titulo">${texto.titulo}</h2>
        <p>${texto.mensaje} <a href="/politica-de-privacidad.html">${texto.politica}</a></p>
        <div class="jv-consentimiento-acciones">
            <button type="button" data-eleccion="aceptar">${texto.aceptar}</button>
            <button type="button" data-eleccion="rechazar">${texto.rechazar}</button>
        </div>`;
    const preferencias = document.createElement('button');
    preferencias.type = 'button';
    preferencias.className = 'jv-consentimiento-preferencias';
    preferencias.setAttribute('aria-label', texto.ajustes);
    preferencias.setAttribute('aria-controls', aviso.id);
    preferencias.title = texto.ajustes;
    preferencias.innerHTML = '<span aria-hidden="true">🍪</span>';

    function mostrarAviso(visible) {
        aviso.hidden = !visible;
        preferencias.setAttribute('aria-expanded', String(visible));
    }

    preferencias.addEventListener('click', () => {
        const abrir = aviso.hidden;
        mostrarAviso(abrir);
        if (abrir) aviso.querySelector('button').focus();
    });
    aviso.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        mostrarAviso(false);
        preferencias.focus();
    });

    const inicial = leerEleccion();
    mostrarAviso(inicial !== 'aceptar' && inicial !== 'rechazar');
    document.body.append(preferencias, aviso);

    aviso.addEventListener('click', event => {
        const eleccion = event.target.closest('button[data-eleccion]')?.dataset.eleccion;
        if (!eleccion) return;
        document.cookie = clave + '=' + eleccion + '; Path=/; Max-Age=15552000; SameSite=Lax' + dominio + seguro;
        mostrarAviso(false);
        preferencias.focus({ preventScroll: true });
        if (eleccion === 'aceptar') cargarAnalytics();
        else desactivarAnalytics();
    });

    if (inicial === 'aceptar') cargarAnalytics();
    else if (inicial === 'rechazar') desactivarAnalytics();

    window.addEventListener('pageshow', () => {
        if (cargado && leerEleccion() === 'rechazar') desactivarAnalytics();
    });
})();
