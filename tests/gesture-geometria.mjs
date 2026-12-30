// Compara el tablero aprobado con la integracion visual; ninguna camara fisica.
import assert from 'node:assert/strict';
import { createRequire } from 'node:module';
import { spawn } from 'node:child_process';
import { mkdir, writeFile } from 'node:fs/promises';
import path from 'node:path';
if(!process.env.GESTURE_TEST_PACKAGE)throw new Error('Indica GESTURE_TEST_PACKAGE de WEB-02.');
const paquete=path.resolve(process.env.GESTURE_TEST_PACKAGE),require=createRequire(paquete),{chromium,expect}=require('@playwright/test');
const web=path.dirname(paquete),base=process.env.GESTURE_TEST_URL||'http://localhost:4186';
const servidor=spawn(process.execPath,[path.join(web,'scripts/servir.mjs'),'--dir',path.join(web,'dist'),'--puerto','4195'],{stdio:'ignore',windowsHide:true});
let b;
try{
  for(let i=0;i<50;i++){try{if((await fetch('http://localhost:4195/')).ok)break;}catch{}await new Promise(r=>setTimeout(r,100));}
  b=await chromium.launch({channel:'chrome',args:['--use-fake-device-for-media-stream','--use-fake-ui-for-media-stream']});
  const filas=[];
  for(const modo of ['senalar','agarrar'])for(const entrada of ['puntero','camara']){
    const original=await b.newPage(),adaptada=await b.newPage();
    for(const [p,url]of [[original,'http://localhost:4195/'],[adaptada,base+'/gesture/experiencias/']]){
      await p.goto(url+'?modo='+modo);await p.click(entrada==='puntero'?'#sin-camara':'#activar');await expect(p.locator('#abajo')).toBeVisible({timeout:40000});
    }
    for(const [width,height]of [[2560,1080],[1920,1080],[1366,768],[1024,768],[768,1024],[390,844],[844,390],[320,568]]){
      for(const p of [original,adaptada])await p.setViewportSize({width,height});
      await adaptada.waitForTimeout(180);
      const leer=p=>p.evaluate(()=>JSON.parse(document.getElementById('escena').dataset.objetivos));
      const antes=await leer(original),despues=await leer(adaptada);assert.deepEqual(despues,antes,`${modo} ${entrada} ${width}x${height}`);
      filas.push({modo,entrada,width,height,objetivos:despues,identicos:true});
    }
    await original.close();await adaptada.close();
  }
  const salida=path.resolve(process.env.GESTURE_TEST_OUTPUT||'../evidencia');await mkdir(salida,{recursive:true});await writeFile(path.join(salida,'Geometria-comparada-original.json'),JSON.stringify(filas,null,2));
  console.log('32/32 tableros identicos al original: ambos modos, raton/camara simulada y ocho tamaños.');
}finally{await b?.close();servidor.kill();}
