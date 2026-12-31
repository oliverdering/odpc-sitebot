// Offline lifecycle fixture; no real browser, fetch, account or model is used.
const {test}=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const vm=require('node:vm');
const source=fs.readFileSync(process.env.ACADEMY_SOURCE||'site-deploy/ai.odpc.de/odpc-helpermonkey-v4.php','utf8');
const script=source.match(/<script id="amk-academy-dashboard">([\s\S]*?)<\/script>/)[1];
function fixture(ready,hasCard,fail=false){
 const ids=new Map(),events=[];let card=hasCard,panels=0,requests=0;
 function node(){return {textContent:'',style:{},setAttribute(){},append(){},appendChild(){},set innerHTML(s){for(const m of s.matchAll(/id="([^"]+)"/g))ids.set(m[1],node())}};}
 const document={readyState:ready,querySelector(){return card?{insertAdjacentElement(where,el){panels++;ids.set(el.id,el)}}:null},getElementById(id){return ids.get(id)||null},createElement:node,addEventListener(type,fn){assert.equal(type,'DOMContentLoaded');events.push(fn)}};
 const fetch=()=>{requests++;return fail?Promise.reject(new Error('synthetic unavailable')):Promise.resolve({ok:true,json:()=>Promise.resolve({sources:{synthetic:{status:'ok',review_status:'pending_human_review'}}})})};
 vm.runInNewContext(script,{document,fetch,console});
 return {ids,events,card(v){card=v},get panels(){return panels},get requests(){return requests}};
}
const settle=()=>new Promise(resolve=>setImmediate(resolve));
test('parser-time Academy waits for the earlier premium-card callback',async()=>{
 const f=fixture('loading',false);assert.equal(f.panels,0);assert.equal(f.events.length,1);
 f.card(true);f.events[0]();await settle();assert.equal(f.panels,1);assert.equal(f.requests,1);
 assert.equal(f.ids.get('amk-sources').textContent,'1');
});
test('loaded document inserts immediately',async()=>{const f=fixture('complete',true);await settle();assert.equal(f.panels,1);assert.equal(f.events.length,0)});
test('repeated lifecycle callbacks keep one panel and one request',async()=>{const f=fixture('loading',true);assert.equal(f.events.length,1);f.events[0]();f.events[0]();await settle();assert.equal(f.panels,1);assert.equal(f.requests,1)});
test('no premium card does not invent an Academy',()=>{const f=fixture('complete',false);assert.equal(f.panels,0);assert.equal(f.requests,0)});
test('failed source request retains honest unavailability message',async()=>{const f=fixture('complete',true,true);await settle();assert.match(f.ids.get('amk-updated').textContent,/keine Fortschrittswerte erfunden/)});
