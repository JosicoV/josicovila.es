// Ejecucion con Playwright ya instalado en WEB-02. No anade dependencias al sitio PHP.
import assert from 'node:assert/strict';
import { createRequire } from 'node:module';
import { readFile, mkdir, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { createHash } from 'node:crypto';

if (!process.env.GESTURE_TEST_PACKAGE) throw new Error('Indica GESTURE_TEST_PACKAGE con la ruta al package.json de WEB-02 que contiene Playwright.');
const require = createRequire(path.resolve(process.env.GESTURE_TEST_PACKAGE));
const { chromium, expect } = require('@playwright/test');
const base = process.env.GESTURE_TEST_URL || 'http://localhost:4186';
const salida = path.resolve(process.env.GESTURE_TEST_OUTPUT || '../evidencia');
await mkdir(salida, { recursive: true });
const resultados = [];
async function caso(nombre, f) {
  try { const detalle = await f(); resultados.push({ nombre, estado: 'superado', detalle }); console.log('OK', nombre); }
  catch (e) { resultados.push({ nombre, estado: 'fallido', error: e.message }); console.error('FALLO', nombre, e.message); }
}
const sha = b => createHash('sha256').update(b).digest('hex');
await caso('logica aprobada intacta y capa visual autorizada', async () => {
  const m = JSON.parse(await readFile('docs/gesture/BUILD-APROBADO.json', 'utf8'));
  const capa=JSON.parse(await readFile('docs/gesture/CAPA-VISUAL.json','utf8'));
  for (const [file, hash] of Object.entries(m.files)) { if (!capa.excepciones_build_aprobado.includes(file)) assert.equal(sha(await readFile('app/gesture/experiencias/' + file)), hash, file); }
  for (const [file,hash] of Object.entries(capa.adaptacion)) assert.equal(sha(await readFile(file)),hash,file);
  assert.equal(Object.keys(m.files).length, 19); return { revision: m.source_revision, archivos_originales_intactos: 18, excepcion_autorizada:'HTML de envoltura; enlaces y CSS del sitio; JavaScript sin cambios' };
});
await caso('Apache: MIME, CSP, microfono, cache, compresion y modelos', async () => {
  const html = await fetch(base + '/gesture/'); assert.equal(html.status, 200);
  assert.equal(html.headers.get('permissions-policy'), 'camera=(self), microphone=()');
  assert(html.headers.get('content-security-policy').includes("connect-src 'self'"));
  assert.equal(html.headers.get('cache-control'), 'no-cache');
  const modelo = await fetch(base + '/gesture/experiencias/recursos/modelos/hand_landmarker.task');
  assert.equal(modelo.status, 200); assert.equal(modelo.headers.get('content-type'), 'application/octet-stream');
  assert.equal(sha(Buffer.from(await modelo.arrayBuffer())), 'fbc2a30080c3c557093b5ddfc334698132eb341044ccee322ccf8bcf3607cde1');
  const wasm = await fetch(base + '/gesture/experiencias/recursos/wasm/vision_wasm_internal.wasm', { method: 'HEAD' });
  assert.equal(wasm.headers.get('content-type'), 'application/wasm'); assert(wasm.headers.get('cache-control').includes('max-age=86400'));
  const m = JSON.parse(await readFile('docs/gesture/BUILD-APROBADO.json', 'utf8')), asset = Object.keys(m.files).find(x => /^assets\/index-.*\.js$/.test(x));
  const js = await fetch(base + '/gesture/experiencias/' + asset, { method: 'HEAD' }); assert(js.headers.get('cache-control').includes('immutable'));
  const runtime = await fetch(base + '/gesture/experiencias/'); assert.equal(runtime.headers.get('x-robots-tag'), 'noindex, follow');
  const noListado = await fetch(base + '/gesture/fuentes/'); assert.equal(noListado.status, 403);
  assert.equal((await fetch(base + '/gesture/experiencias/recursos/licencias/LEEME.txt')).status, 200);
});
await caso('rutas previas y nueva ficha del laboratorio', async () => {
  for (const r of ['/', '/laboratorio-de-apps/', '/obras/', '/curriculum/es/', '/resume/en/', '/mundo3D/']) assert.equal((await fetch(base + r)).status, 200, r);
  const lab = await (await fetch(base + '/laboratorio-de-apps/')).text(); assert(lab.includes('JV Studio Gesture')); assert(lab.includes('href="/gesture/"'));
  assert((await (await fetch(base + '/sitemap.xml')).text()).includes('<loc>https://josicovila.es/gesture/</loc>'));
});
const objetivos = p => p.evaluate(() => JSON.parse(document.getElementById('escena').dataset.objetivos));
async function ficha(p) { await expect(p.locator('#escena')).toHaveAttribute('data-colocacion', /ficha/); return p.evaluate(() => JSON.parse(document.getElementById('escena').dataset.colocacion)); }
for (const channel of ['chrome', 'msedge']) {
  let browser;
  try { browser = await chromium.launch({ channel }); }
  catch { resultados.push({ nombre: channel, estado: 'pendiente', detalle: 'Navegador no disponible en este equipo' }); continue; }
  try {
    await caso(`${channel}: enlace Gesture en todo el menu principal, escritorio y movil`, async () => {
      const p=await browser.newPage();
      for(const ruta of ['/','/obras/','/laboratorio-de-apps/','/gesture/']) for(const width of [1920,1024,900,820,768,761,760,390]) {
        await p.setViewportSize({width,height:900});await p.goto(base+ruta);
        if(width<=760)await p.locator('.nav-hamburger').click();
        await expect(p.locator('nav.site-nav a[href="/gesture/"]')).toBeVisible();
        if(width>760)assert(await p.locator('nav.site-nav').evaluate(n=>{
          const b=[...n.children].filter(e=>getComputedStyle(e).display!=='none').map(e=>e.getBoundingClientRect());
          return b.every((a,i)=>b.slice(i+1).every(b=>Math.min(a.right,b.right)-Math.max(a.left,b.left)<=1||Math.min(a.bottom,b.bottom)-Math.max(a.top,b.top)<=1));
        }),`Menu solapado: ${ruta} ${width}`);
      }
      await p.close(); return {rutas:4,tamaños:8};
    });
    await caso(`${channel}: presentacion, metadatos, movil/tablet/portatil/ultrapanoramico`, async () => {
      const p = await browser.newPage(); const errors = []; p.on('pageerror', e => errors.push(e.message));
      for (const [w, h] of [[2560,1080],[1920,1080],[1366,768],[1024,768],[768,1024],[390,844],[844,390],[320,568]]) {
        await p.setViewportSize({ width:w, height:h }); await p.goto(base + '/gesture/'); await p.evaluate(() => document.fonts.ready);
        assert((await p.evaluate(() => document.documentElement.scrollWidth)) <= w);
        await expect(p.locator('h1')).toHaveText('JV Studio Gesture'); assert.equal(await p.locator('link[rel=canonical]').getAttribute('href'), 'https://josicovila.es/gesture/');
        await expect(p.locator('#experiencia-01')).toBeVisible(); await expect(p.locator('#experiencia-02')).toBeVisible();
        assert.equal(await p.locator('iframe').count(), 0);
        if (w === 390) { await p.locator('.nav-hamburger').click(); await expect(p.locator('.nav-hamburger')).toHaveAttribute('aria-expanded','true'); await p.keyboard.press('Escape'); await expect(p.locator('.nav-hamburger')).toHaveAttribute('aria-expanded','false'); }
        if ([2560,390,1024].includes(w)) await p.screenshot({path:path.join(salida,`${channel}-gesture-${w}x${h}.png`),fullPage:true});
      }
      assert.deepEqual(errors, []); await p.close(); return { tamaños:8 };
    });
    await caso(`${channel}: consentimiento previo no carga analitica ni activa camara`, async () => {
      for (const eleccion of [null,'aceptar','rechazar']) {
        const c = await browser.newContext();
        if (eleccion) await c.addCookies([{ name:'jv_analytics_consent',value:eleccion,url:base }]);
        const p = await c.newPage(), requests = [];
        p.on('request', r => requests.push({url:r.url(),method:r.method(),body:!!r.postDataBuffer()}));
        await p.addInitScript(() => { window.llamadasCamara = 0; const md=navigator.mediaDevices, real=md.getUserMedia.bind(md); md.getUserMedia = (...a) => { window.llamadasCamara++; return real(...a); }; });
        await p.goto(base + '/gesture/', {waitUntil:'networkidle'}); await p.click('#experiencia-02'); await p.waitForTimeout(300);
        assert.equal(await p.evaluate(() => window.llamadasCamara), 0);
        assert.equal(await p.locator('script[src*="consentimiento"],script[src*="googletag"]').count(),0);
        assert(requests.every(r => r.url.startsWith(base + '/') && r.method === 'GET' && !r.body));
        await c.close();
      }
      return { elecciones:[null,'aceptar','rechazar'], solicitudes:'solo GET al propio origen, sin cuerpos' };
    });
    await caso(`${channel}: colores del sitio y regreso visible en seleccion, juego y vista limpia`, async () => {
      const p=await browser.newPage();await p.goto(base+'/gesture/experiencias/');
      assert.equal((await p.evaluate(()=>getComputedStyle(document.documentElement).getPropertyValue('--acento'))).trim(),'#d4b465');
      await p.locator('#volver-gesture-inicio').focus();await p.keyboard.press('Enter');await expect(p).toHaveURL(base+'/gesture/');
      for(const width of [1920,390,320,844]) {
        await p.setViewportSize({width,height:width===844?390:844});await p.goto(base+'/gesture/experiencias/?modo=agarrar');await p.click('#sin-camara');
        const link=p.locator('#volver-gesture');await expect(link).toBeVisible();const box=await link.boundingBox();assert(box.x>=0&&box.x+box.width<=width);
        await p.click('#abrir-opciones');await p.click('#limpia');await expect(link).toBeVisible();await expect(p.locator('#detener')).toBeVisible();
        await link.click();await expect(p).toHaveURL(base+'/gesture/');
      }
      await p.close();
    });
    await caso(`${channel}: ambas experiencias 6/6 bajo Apache sin cambiar dificultad`, async () => {
      const p = await browser.newPage(); await p.goto(base + '/gesture/'); await p.click('#experiencia-01'); await p.click('#sin-camara');
      for (const [i,c] of (await objetivos(p)).centros.entries()) { await p.mouse.move(c.x,c.y); await expect(p.locator('#cuenta')).toHaveText(`${i+1}/6`); }
      await p.click('#otra-vez'); await p.click('#abrir-opciones'); await p.selectOption('[aria-label="Experiencia durante el juego"]','agarrar');
      const cs=(await objetivos(p)).centros;
      for (const [i,c] of cs.entries()) {
        const f=(await ficha(p)).ficha; await p.mouse.move(f.x,f.y); await p.mouse.down(); await p.mouse.move(c.x,c.y,{steps:5});
        await expect(p.locator('#cuenta')).toHaveText(`${i}/6`); await p.mouse.up(); await expect(p.locator('#cuenta')).toHaveText(`${i+1}/6`);
      }
      await expect(p.locator('#final')).toBeVisible(); await p.close();
    });
    await caso(`${channel}: permiso denegado y reintento sin recargar`, async () => {
      const p=await browser.newPage(); await p.goto(base+'/gesture/experiencias/');
      for(let i=0;i<2;i++){ await p.click('#activar'); await expect(p.locator('#error-titulo')).toHaveText('No hay permiso para usar la cámara'); await expect(p.locator('#activar')).toHaveText('Reintentar'); }
      await p.close();
    });
    await caso(`${channel}: tactil y cambio de orientacion sin puntos accidentales`, async () => {
      const c=await browser.newContext({hasTouch:true,viewport:{width:390,height:844},deviceScaleFactor:2}),p=await c.newPage();
      await p.goto(base+'/gesture/experiencias/?modo=agarrar');await p.click('#sin-camara');
      const f=(await ficha(p)).ficha,target=(await objetivos(p)).centros[0],cdp=await c.newCDPSession(p);
      await cdp.send('Input.dispatchTouchEvent',{type:'touchStart',touchPoints:[f]});await cdp.send('Input.dispatchTouchEvent',{type:'touchMove',touchPoints:[target]});await cdp.send('Input.dispatchTouchEvent',{type:'touchEnd',touchPoints:[]});
      await expect(p.locator('#cuenta')).toHaveText('1/6');await p.setViewportSize({width:844,height:390});await expect(p.locator('#cuenta')).toHaveText('1/6');
      await c.close();
    });
  } finally { await browser.close(); }
}
for (const channel of ['chrome','msedge']) await caso(`${channel}: modelo y WASM reales, solo video, cambio de modo, parada y abandono`, async () => {
  const video=path.resolve(path.dirname(process.env.GESTURE_TEST_PACKAGE),'tests/generado/derecha.mjpeg');
  const b=await chromium.launch({channel,args:['--use-fake-device-for-media-stream','--use-fake-ui-for-media-stream',`--use-file-for-fake-video-capture=${video}`]});
  try {
    const c=await b.newContext(); await c.addCookies([{name:'jv_analytics_consent',value:'aceptar',url:base}]);
    const p=await c.newPage(),red=[],errors=[];let stops=0;
    p.on('request',r=>red.push({url:r.url(),method:r.method(),body:!!r.postDataBuffer()}));p.on('pageerror',e=>errors.push(e.message));p.on('console',m=>{if(m.text()==='GESTURE_TEST_STOP')stops++;});
    await p.addInitScript(()=>{
      window.pistas=[];window.pedidos=[];const md=navigator.mediaDevices,original=md.getUserMedia.bind(md);
      md.getUserMedia=async c=>{window.pedidos.push(c);const s=await original(c);window.pistas.push(...s.getTracks());return s;};
      const stop=MediaStreamTrack.prototype.stop;MediaStreamTrack.prototype.stop=function(){sessionStorage.setItem('gestureTestStops',String(Number(sessionStorage.getItem('gestureTestStops')||0)+1));console.debug('GESTURE_TEST_STOP');return stop.call(this);};
    });
    await p.goto(base+'/gesture/experiencias/');assert.equal(await p.evaluate(()=>window.pedidos.length),0);
    await p.click('#activar');await expect(p.locator('#abajo')).toBeVisible({timeout:40000});await p.waitForTimeout(3000);
    assert.equal(await p.evaluate(()=>window.pedidos.length),1);assert.equal(await p.evaluate(()=>window.pedidos[0].audio),false);
    assert.equal(await p.evaluate(()=>window.pedidos[0].video.facingMode),'user');
    const recursos=await p.evaluate(()=>performance.getEntriesByType('resource').filter(e=>/\.(?:task|wasm)/.test(e.name)).map(e=>({archivo:e.name.split('/').pop(),transferidos:e.transferSize,comprimidos:e.encodedBodySize,originales:e.decodedBodySize})));
    await p.click('#abrir-opciones');const fps=await p.locator('#rendimiento').textContent();await p.selectOption('[aria-label="Experiencia durante el juego"]','agarrar');
    assert.equal(await p.evaluate(()=>window.pistas.length),1);await p.click('#detener');assert.deepEqual(await p.evaluate(()=>window.pistas.map(t=>t.readyState)),['ended']);
    await p.click('#activar');await expect(p.locator('#abajo')).toBeVisible();await p.click('#volver-gesture');await expect(p).toHaveURL(base+'/gesture/');stops=Number(await p.evaluate(()=>sessionStorage.getItem('gestureTestStops')));assert(stops>=2,'No se detuvo la pista al navegar');
    assert.deepEqual(errors,[]);assert(red.every(r=>r.url.startsWith(base+'/')&&r.method==='GET'&&!r.body));
    return {tipo:'camara simulada con detector real; no prueba fisica',fps,recursos,solicitudes:red.length,paradas:stops,errores:errors};
  } finally { await b.close(); }
});
if(process.env.GESTURE_TEST_HTTPS_URL) await caso('HTTPS local: contexto seguro, recursos y ausencia de contenido mixto',async()=>{
  const b=await chromium.launch({channel:'chrome',args:['--use-fake-device-for-media-stream','--use-fake-ui-for-media-stream']});try{
    const p=await b.newPage({ignoreHTTPSErrors:true}),red=[];p.on('request',r=>red.push(r.url()));
    const url=process.env.GESTURE_TEST_HTTPS_URL;await p.goto(url+'/gesture/');assert(await p.evaluate(()=>isSecureContext));await p.click('#experiencia-01');await p.click('#activar');await expect(p.locator('#abajo')).toBeVisible({timeout:40000});await p.click('#detener');
    assert(red.every(r=>r.startsWith(url+'/')));
    const response=await p.request.get(url+'/gesture/experiencias/recursos/wasm/vision_wasm_internal.wasm');assert.equal(response.status(),200);assert.equal(response.headers()['content-type'],'application/wasm');
    const modelo=await p.request.get(url+'/gesture/experiencias/recursos/modelos/hand_landmarker.task');assert.equal(modelo.status(),200);
    return {certificado:'autofirmado solo en revision local; HTTPS publico pendiente del despliegue autorizado'};
  }finally{await b.close();}
});
await writeFile(path.join(salida,'Resultados-integracion.json'),JSON.stringify({fecha:new Date().toISOString(),base,resultados},null,2));
console.log(JSON.stringify({superados:resultados.filter(r=>r.estado==='superado').length,fallidos:resultados.filter(r=>r.estado==='fallido').length,pendientes:resultados.filter(r=>r.estado==='pendiente').length}));
if(resultados.some(r=>r.estado==='fallido'))process.exitCode=1;
