import {chromium} from 'playwright';
import {readFile,mkdir,writeFile} from 'node:fs/promises';
import {createRequire} from 'node:module';
import assert from 'node:assert/strict';
const require=createRequire(import.meta.url),copy=require('../../site-deploy/ai.odpc.de/experience/dialog-copy.js');
const php=await readFile('site-deploy/ai.odpc.de/odpc-monkey-voice-interview.php','utf8');
const markup=php.split(' ?>')[1].split('<script>')[0];
const script=php.split('<script>')[1].split('</script>')[0];
const dict=await readFile('site-deploy/ai.odpc.de/experience/dialog-copy.js','utf8');
const core=await readFile('site-deploy/ai.odpc.de/experience/guide-core.js','utf8');
const html='<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><main><div id="hm-connector-mount"></div></main>'+markup+'<script>'+dict+'</script><script>'+core+'</script><script>'+script+'</script>';
const live=process.env.HM_TEST_LIVE==='1',origin=live?'https://ai.odpc.de':'https://helper-monkey.test';
const out='qa-helpermonkey-experience';await mkdir(out,{recursive:true});
const browser=await chromium.launch();const checks=[];
try{
 for(const [device,viewport] of [['desktop',{width:1440,height:1000}],['mobile',{width:390,height:844}]])for(const lang of ['de','en','es','fr','it','pt','pl','tr']){
  const context=await browser.newContext({viewport,isMobile:device==='mobile',hasTouch:device==='mobile'});
  await context.grantPermissions(['clipboard-read','clipboard-write'],{origin});
  const page=await context.newPage();if(!live)await page.route('https://helper-monkey.test/**',route=>route.fulfill({contentType:'text/html; charset=utf-8',body:html}));
  await page.goto(origin+(live?'/connector-einrichten/':'/')+'?agent=application',{waitUntil:'networkidle'});
  if(live)assert.equal(await page.locator('#odpc-voice').getAttribute('data-version'),php.match(/data-version="([^"]+)"/)[1]);
  await page.locator('#odpc-voice-settings summary').click();
  await page.locator('#odpc-voice-language').selectOption({label:({de:'Deutsch',en:'English',es:'Español',fr:'Français',it:'Italiano',pt:'Português',pl:'Polski',tr:'Türkçe'})[lang]});
  await page.locator('#odpc-voice-settings summary').click();await page.locator('[data-choice="ChatGPT"]').click();
  async function answer(t){await page.locator('#odpc-voice-answer').fill(t);await page.locator('#odpc-voice-send').click()}
  await answer('ALPHA-PRIVATE-42: synthetic applicant data');
  await page.locator('#hm-guide-work-copy').click();assert((await page.evaluate(()=>navigator.clipboard.readText())).includes('ALPHA-PRIVATE-42'));
  await answer(copy[lang].text.clearBriefCommand);
  assert.equal(await page.locator('#odpc-voice-back').isDisabled(),true);
  assert(!(await page.locator('#odpc-voice-log').innerText()).includes('ALPHA-PRIVATE-42'));
  assert.equal(await page.locator('#hm-guide-history-log').innerText(),'');
  assert(!(await page.evaluate(()=>sessionStorage.getItem('hm-guide-v1'))).includes('ALPHA-PRIVATE-42'));
  assert((await page.evaluate(()=>navigator.clipboard.readText())).includes('ALPHA-PRIVATE-42'),'already copied text is outside this clear operation');
  await page.reload();assert.equal(await page.locator('#odpc-voice').getAttribute('data-phase'),'work');
  assert(!(await page.locator('#hm-guide-work-prompt').inputValue()).includes('ALPHA-PRIVATE-42'));
  await page.locator('#hm-guide-work-copy').click();assert(!(await page.evaluate(()=>navigator.clipboard.readText())).includes('ALPHA-PRIVATE-42'));
  await answer('BETA-NEW-24: new synthetic details');await page.locator('#odpc-voice-back').click();
  assert(!(await page.locator('#hm-guide-work-prompt').inputValue()).includes('ALPHA-PRIVATE-42'));
  checks.push({device,lang,status:'pass'});console.log('PASS '+(live?'live':'isolated')+' clear-details',device,lang);await context.close();
 }
}finally{await writeFile(out+'/clear-details-'+(live?'live':'isolated')+'.json',JSON.stringify({checks,scope:live?'Real public ai.odpc.de, synthetic task details only; no external AI or visitor account actions.':'Local response fixture using actual component sources; not a deployed live feature.'},null,2));await browser.close()}
