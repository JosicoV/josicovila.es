// Solo navegación. Esta página no abre cámara ni carga analítica.
(() => {
  const boton = document.querySelector('.nav-hamburger');
  const enlaces = document.querySelector('.nav-links');
  if (!boton || !enlaces) return;
  const cerrar = () => { boton.setAttribute('aria-expanded', 'false'); boton.setAttribute('aria-label', 'Abrir menú'); enlaces.classList.remove('is-open'); };
  boton.addEventListener('click', () => {
    const abrir = boton.getAttribute('aria-expanded') !== 'true';
    boton.setAttribute('aria-expanded', String(abrir)); boton.setAttribute('aria-label', abrir ? 'Cerrar menú' : 'Abrir menú'); enlaces.classList.toggle('is-open', abrir);
  });
  document.addEventListener('click', e => { if (!e.target.closest('nav.site-nav')) cerrar(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && boton.getAttribute('aria-expanded') === 'true') { cerrar(); boton.focus(); } });
})();
