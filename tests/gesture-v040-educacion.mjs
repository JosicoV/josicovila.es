import assert from 'node:assert/strict';
import {createRequire} from 'node:module';
import {readFile,mkdir,writeFile} from 'node:fs/promises';
import {createHash} from 'node:crypto';
import path from 'node:path';
const require=createRequire(path.resolve(process.env.GESTURE_TEST_PACKAGE));
const {chromium,expect}=require('@playwright/test');
const base=process.env.GESTURE_TEST_URL||'http://localhost:4209',out=path.resolve(process.env.GESTURE_TEST_OUTPUT||'../evidencia/Local');
await mkdir(out,{recursive:true});const resultados=[];
async function caso(nombre,f){try{resultados.push({nombre,estado:'superado',detalle:await f()});console.log('OK',nombre);}catch(e){resultados.push({nombre,estado:'fallido',error:e.message});console.error('FALLO',nombre,e.message);}}
const sha=b=>createHash('sha256').update(b).digest('hex');
await caso('43 recursos, mayúsculas, MIME y cuatro envolturas de versión',async()=>{
 const m=JSON.parse(await readFile('docs/gesture/v040/BUILD-APROBADO.json','utf8'));
 for(const [n,h]of Object.entries(m.files)){
  const r=await fetch(base+'/gesture/experiencias/'+n);assert.equal(r.status,200,n);const body=Buffer.from(await r.arrayBuffer());assert.equal(sha(body),m.adaptaciones_html[n]||h,n);
  if(n.endsWith('.html')){assert(r.headers.get('cache-control').includes('no-cache'));assert(body.toString().includes('data-jv-version="0.4.0"'));assert.equal(r.headers.get('x-robots-tag'),'noindex, follow');}
  if(n.endsWith('.wasm'))assert.equal(r.headers.get('content-type'),'application/wasm');
 }
 assert(!Object.keys(m.files).some(n=>/\.(mp3|wav|m4a|ogg|mp4|webm)$/.test(n)));return {archivos:43,audiosDisponibles:0,versionSilenciosa:true};
});
for(const channel of ['chrome','msedge']){
 await caso(channel+': cuatro tarjetas, selector, regreso y responsive',async()=>{
  const b=await chromium.launch({channel});try{const p=await b.newPage(),errors=[];p.on('pageerror',e=>errors.push(e.message));
   for(const [w,h] of [[2560,1080],[1366,768],[768,1024],[390,844],[844,390]]){
    await p.setViewportSize({width:w,height:h});await p.goto(base+'/gesture/');for(let i=1;i<=4;i++)await expect(p.locator('#experiencia-0'+i)).toBeVisible();assert.equal(await p.locator('.jv-gesture-tarjeta').count(),4);assert(await p.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1));
    for(const file of ['experiencias.html','matematicas.html','letras.html']){await p.goto(base+'/gesture/experiencias/'+file);await expect(p.locator('body')).toHaveAttribute('data-jv-version','0.4.0');assert(await p.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),file+' '+w);await p.reload();await expect(p.locator('body')).toHaveAttribute('data-jv-version','0.4.0');}
    if(w===1366||w===390)await p.screenshot({path:path.join(out,`${channel}-letras-${w}.png`),fullPage:true});
   }
   await p.goto(base+'/gesture/experiencias/experiencias.html');assert.equal(await p.locator('.tarjetas a').count(),4);await p.getByRole('link',{name:'← Volver a Gesture'}).click();await expect(p).toHaveURL(base+'/gesture/');assert.deepEqual(errors,[]);return {tamaños:5,experiencias:4,recargaNuevaVersion:true};
  }finally{await b.close();}
 });
 await caso(channel+': matemáticas, manipulación y tres operandos sin sonido',async()=>{
  const b=await chromium.launch({channel});try{const p=await b.newPage();await p.goto(base+'/gesture/experiencias/matematicas.html');await p.selectOption('#nivel','3');
   const ns=(await p.locator('#operacion').innerText()).split('=')[0].match(/\d+/g).map(Number);await p.click('#accion');if(await p.locator('#tutorial').evaluate(d=>d.open))await p.click('#tutorial-cerrar');for(let i=0;i<ns[1];i++){await p.locator('#objetos-reserva .objeto').first().focus();await p.keyboard.press('Enter');}await p.click('#accion');await p.click('#accion');await p.getByRole('button',{name:`Responder ${ns[0]+ns[1]}`,exact:true}).click();await expect(p.locator('#estrellas')).toHaveText('1 de 10 estrellas');
   await p.locator('#configuracion').evaluate(d=>d.open=true);await p.selectOption('#nivel','9');await p.selectOption('#modo','juego');const tokens=(await p.locator('#operacion').innerText()).split('=')[0].match(/\d+|[+-]/g);let result=Number(tokens[0]);for(let i=1;i<tokens.length;i+=2)result+=tokens[i]==='+'?Number(tokens[i+1]):-Number(tokens[i+1]);assert(result>=0&&result<=10);await p.click('#accion');await p.click('#accion');await p.getByRole('button',{name:`Responder ${result}`,exact:true}).click();await expect(p.locator('#estrellas')).toHaveText('1 de 10 estrellas');assert.equal(await p.locator('audio').count(),0);return {manipulacion:'teclado',tresOperandos:true,audio:false};
  }finally{await b.close();}
 });
 await caso(channel+': HOLA por alternativa accesible, reinicio y regreso',async()=>{
  const b=await chromium.launch({channel});try{const p=await b.newPage();await p.goto(base+'/gesture/experiencias/letras.html');await p.evaluate(()=>document.querySelector('#demo').checked=false);await p.click('[data-ejercicio="HOLA"]');await p.locator('#zona').focus();
   let state;for(let i=0;i<1400;i++){state=await p.locator('#juego').evaluate(e=>JSON.parse(e.dataset.estado));if(state.palabraHecha)break;await p.keyboard.press('Space');await p.waitForTimeout(15);}
   assert(state.palabraHecha,'No termina HOLA');await expect(p.locator('#instruccion')).toHaveText('¡Has escrito HOLA!');await p.click('#reiniciar');await expect.poll(()=>p.locator('#juego').evaluate(e=>JSON.parse(e.dataset.estado).letra)).toBe('H');await p.locator('header a').click();await expect(p).toHaveURL(base+'/gesture/experiencias/experiencias.html');return {HOLA:true,reinicio:true,regreso:true};
  }finally{await b.close();}
 });
 await caso(channel+': cuatro cámaras con detector real y vídeo simulado, navegación y privacidad',async()=>{
  const b=await chromium.launch({channel,args:['--use-fake-device-for-media-stream','--use-fake-ui-for-media-stream']});try{
   const c=await b.newContext();await c.addCookies([{name:'jv_analytics_consent',value:'aceptar',url:base}]);const p=await c.newPage(),red=[],errors=[];p.on('request',r=>red.push({url:r.url(),method:r.method(),cuerpo:!!r.postDataBuffer()}));p.on('pageerror',e=>errors.push(e.message));
   await p.addInitScript(()=>{window.pedidos=[];window.pistas=[];const gum=navigator.mediaDevices.getUserMedia.bind(navigator.mediaDevices);navigator.mediaDevices.getUserMedia=async c=>{window.pedidos.push(c);const s=await gum(c);window.pistas.push(...s.getTracks());return s;};const stop=MediaStreamTrack.prototype.stop;MediaStreamTrack.prototype.stop=function(){sessionStorage.setItem('v040stops',String(Number(sessionStorage.getItem('v040stops')||0)+1));return stop.call(this);};});
   for(const file of ['index.html','index.html?modo=agarrar','matematicas.html','letras.html']){
    await p.goto(base+'/gesture/experiencias/'+file);assert.equal(await p.evaluate(()=>window.pedidos.length),0);await p.click('#activar');
    if(file.startsWith('index')){await expect(p.locator('#abajo')).toBeVisible({timeout:45000});await expect(p.locator('#carga')).toBeHidden();}else await expect(p.locator('#estado-camara')).toContainText('Cámara activa',{timeout:45000});
    assert.deepEqual(await p.evaluate(()=>({n:pedidos.length,a:pedidos.every(c=>c.audio===false),v:pistas.filter(t=>t.readyState==='live').length})),{n:1,a:true,v:1});
    await p.click('#detener');assert(await p.evaluate(()=>pistas.every(t=>t.readyState==='ended')));const prev=await p.evaluate(()=>Number(sessionStorage.getItem('v040stops')));
    await p.click('#activar');if(file.startsWith('index'))await expect(p.locator('#abajo')).toBeVisible({timeout:45000});else await expect(p.locator('#estado-camara')).toContainText('Cámara activa',{timeout:45000});
    const back=file.startsWith('index')?'#volver-gesture':'header a';await p.locator(back).click();assert(await p.evaluate(()=>Number(sessionStorage.getItem('v040stops'))) > prev,'Pista no detenida al navegar');
   }
   assert.deepEqual(errors,[]);assert(red.every(r=>r.url.startsWith(base+'/')&&r.method==='GET'&&!r.cuerpo));return {cuatroExperiencias:true,camaraFisica:false,detectorReal:true,videoSimulado:true,externas:0,errores:errors};
  }finally{await b.close();}
 });
}
await writeFile(path.join(out,'Resultados-cuatro-experiencias.json'),JSON.stringify({base,fecha:new Date().toISOString(),resultados},null,2));
console.log(JSON.stringify({superados:resultados.filter(r=>r.estado==='superado').length,fallidos:resultados.filter(r=>r.estado==='fallido').length}));if(resultados.some(r=>r.estado==='fallido'))process.exitCode=1;
