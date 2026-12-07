import {chromium} from 'playwright';
import {mkdir,writeFile} from 'node:fs/promises';
import assert from 'node:assert/strict';
const out='qa-helpermonkey-experience';await mkdir(out,{recursive:true});
const browser=await chromium.launch();const results=[];
function pass(name){results.push({name,status:'pass'});console.log('PASS independent',name)}
try{
for(const [name,viewport] of [['desktop',{width:1440,height:1000}],['mobile',{width:390,height:844}]]){
 const context=await browser.newContext({viewport,isMobile:name==='mobile',hasTouch:name==='mobile'});
 await context.grantPermissions(['clipboard-read','clipboard-write'],{origin:'https://ai.odpc.de'});
 const page=await context.newPage();
 try{
 await page.goto('https://ai.odpc.de/start/',{waitUntil:'networkidle'});
 const agentLinks=await page.locator('.hm-agent a').evaluateAll(nodes=>nodes.map(a=>({name:a.getAttribute('aria-label'),url:a.href})));
 assert.equal(agentLinks.filter(a=>new URL(a.url).searchParams.has('agent')).length,9);
 async function answer(t){await page.locator('#odpc-voice-answer').fill(t);await page.locator('#odpc-voice-send').click()}
 const examples={application:'Ich heiße Oliver und brauche ein Anschreiben für eine IT-Stelle. Tatsächlich fünf Jahre Support, maximal 120 Wörter.',mail:'Beispieldaten: Nachricht vom Musterbetrieb vom 20. Oktober, Betreff Rückfrage, Antwort bis Freitag. Nur Antwortentwurf.',documents:'Erstelle aus diesen Beispieldaten eine Besprechungsnotiz: Projekt Alpha, zwei offene Fragen, Verantwortliche noch unbekannt.',web:'Beispielseite https://example.org: Bereite einen sachlichen Startseitentext mit maximal 100 Wörtern als Entwurf vor.',marketing:'Schreibe einen Beitrag über WhatsApp für unser Beispielcafé. Zielgruppe Nachbarn, keine erfundenen Preise.',interview:'Übe mit mir für eine IT-Support-Stelle. Drei Jahre tatsächliche Supporterfahrung. Eine Frage je Runde.',report:'Ausbildung Fachinformatik, Tagesbericht 20. Oktober: zwei Stunden Netzwerktechnik und vier Stunden Support. Keine weiteren Stunden ergänzen.',car:'Beispielfahrzeug Baujahr 2012, Diesel. Leerlauf unruhig, keine Fehlercodes. Bitte für die Werkstatt ordnen.',legal:'Anonymisiertes Beispiel: Partei A erhielt am 20. Oktober ein Schreiben von Partei B. Erstelle eine Chronologie; Rechtsfragen bleiben offen.'};
 for(const a of agentLinks.filter(a=>new URL(a.url).searchParams.has('agent'))){
  const id=new URL(a.url).searchParams.get('agent');await page.goto(a.url,{waitUntil:'networkidle'});
  if(await page.locator('#odpc-voice').getAttribute('data-phase')==='platform')await page.locator('[data-choice="ChatGPT"]').click();
  assert.equal(await page.locator('#odpc-voice').getAttribute('data-phase'),'work',id);
  assert.equal(await page.locator('#hm-guide-work-prompt').count(),1,id);
  assert.match(await page.locator('#hm-guide-work-prompt').inputValue(),/tatsächlich zur Verfügung/);
  assert.equal(await page.locator('#hm-guide-test').count(),0,id+' must not require a connection test for a draft');
  assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),true);
  const detail=examples[id];await answer(detail);
  const prompt=await page.locator('#hm-guide-work-prompt').inputValue();assert(prompt.includes(detail),id+' retains examples');
  assert.equal(await page.evaluate(()=>JSON.parse(sessionStorage.getItem('hm-guide-v1')).task),id,id+' keeps selected Monkey');
  await answer('Hilfe');assert.equal(await page.locator('#hm-guide-work-prompt').inputValue(),prompt,id+' help keeps work');
  const help=new URL(await page.locator('#hm-guide-help').getAttribute('href')),helpText=help.searchParams.get('text');assert.equal(help.hostname,'wa.me');assert(!helpText.includes(detail));assert(helpText.includes(await page.locator('#odpc-voice-title').innerText()),id+' help names selected Monkey');assert(helpText.includes('ChatGPT'),id+' help names selected platform');
  await page.locator('#hm-guide-work-copy').click();assert.equal(await page.evaluate(()=>navigator.clipboard.readText()),prompt,id+' clipboard');await page.locator('#hm-guide-work-handoff').waitFor({state:'visible'});assert.match(await page.locator('#hm-guide-work-handoff').innerText(),/ChatGPT|Gemini|Claude/,id+' names target account');
  await page.reload({waitUntil:'networkidle'});assert.equal(await page.locator('#hm-guide-work-prompt').inputValue(),prompt,id+' reload');
  pass(name+' '+id+' synthetic brief, help privacy, exact clipboard and reload');
 }
 pass(name+' all nine full task workflows retain examples, keep context during help, identify Monkey and platform, copy exact prompts and resume after reload');

 await page.screenshot({path:out+'/'+name+'-independent-nine-monkeys.png',fullPage:true});
 }catch(error){results.push({name:name+' independent workflows',status:'fail',error:String(error?.stack||error)});console.error(error)}
 finally{await context.close()}
}
assert.equal(results.filter(r=>r.status==='fail').length,0);
}finally{await writeFile(out+'/task-scenarios.json',JSON.stringify({results,limitations:['Synthetic briefs only. No external AI answer, account authorization, message delivery or physical audio test.']},null,2));await browser.close()}
