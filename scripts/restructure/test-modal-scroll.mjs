import {chromium} from 'playwright';
import {readFile,mkdir,writeFile} from 'node:fs/promises';
import assert from 'node:assert/strict';
const php=await readFile('site-deploy/ai.odpc.de/odpc-monkey-voice-interview.php','utf8');
const markup=php.split(' ?>')[1].split('<script>')[0],script=php.split('<script>')[1].split('</script>')[0];
const dict=await readFile('site-deploy/ai.odpc.de/experience/dialog-copy.js','utf8'),core=await readFile('site-deploy/ai.odpc.de/experience/guide-core.js','utf8'),css=await readFile('site-deploy/ai.odpc.de/experience/experience.css','utf8');
const live=process.env.HM_TEST_LIVE==='1',origin=live?'https://ai.odpc.de':'https://helper-monkey.test';
const html='<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><style>'+css+'\nbody{top:0!important} main{min-height:4500px;padding-top:1100px}</style><main><div id="hm-connector-mount"></div></main>'+markup+'<script>'+dict+'</script><script>'+core+'</script><script>'+script+'</script>';
const out='qa-helpermonkey-experience';await mkdir(out,{recursive:true});const checks=[],browser=await chromium.launch();
try{
 for(const [device,viewport] of [['desktop',{width:1440,height:1000}],['mobile',{width:390,height:844}]])for(const initial of (live?[['','']]:[['',''],['0px',''],['11px','important']])){
  const context=await browser.newContext({viewport,isMobile:device==='mobile',hasTouch:device==='mobile'}),page=await context.newPage();
  if(!live)await page.route(origin+'/**',r=>r.fulfill({contentType:'text/html; charset=utf-8',body:html}));
  await page.goto(origin+'/',{waitUntil:'networkidle'});
  if(live)assert.equal(await page.locator('#odpc-voice').getAttribute('data-version'),php.match(/data-version="([^"]+)"/)[1]);
  if(!live)await page.evaluate(([v,p])=>{if(v)document.body.style.setProperty('top',v,p);else document.body.style.removeProperty('top')},initial);
  const before=await page.locator('body').evaluate(e=>({value:e.style.getPropertyValue('top'),priority:e.style.getPropertyPriority('top')}));
  for(const round of [1,2]){
   await page.evaluate(()=>window.scrollTo({top:900,behavior:'instant'}));await page.waitForFunction(()=>scrollY>850);
   const requested=await page.evaluate(()=>scrollY);
   await page.evaluate(()=>{window.__hmOpeningY=null;document.getElementById('odpc-voice-open').addEventListener('click',()=>{window.__hmOpeningY=scrollY},{capture:true,once:true})});
   if(live)await page.locator('.hm-header a[data-monkey-open]').first().click();else await page.locator('#odpc-voice-open').click();
   const saved=await page.evaluate(()=>window.__hmOpeningY);assert(Number.isFinite(saved));
   assert.equal(await page.locator('#odpc-voice').getAttribute('role'),'dialog');
   assert.equal(await page.locator('body').evaluate(e=>getComputedStyle(e).position),'fixed');
   console.log('MODAL_DIAGNOSTIC',JSON.stringify({device,round,requested,saved,...await page.evaluate(()=>({y:scrollY,top:getComputedStyle(document.body).top,inlineTop:document.body.style.top,priority:document.body.style.getPropertyPriority('top'),stored:document.body.style.getPropertyValue('--hm-page-y')}))}));
   assert(Math.abs((await page.locator('body').evaluate(e=>parseFloat(getComputedStyle(e).top)))+saved)<2);
   if(!live)await page.evaluate(()=>document.getElementById('odpc-voice-open').click()); // Reentrant event test, not a physical click claim.
   if(round===1)await page.locator('#odpc-voice-topclose').click();else await page.keyboard.press('Escape');
   await page.waitForFunction(y=>Math.abs(scrollY-y)<2,saved);
   assert.deepEqual(await page.locator('body').evaluate(e=>({value:e.style.getPropertyValue('top'),priority:e.style.getPropertyPriority('top')})),before);
   if(!live){
    await page.evaluate(()=>window.scrollTo({top:700,behavior:'instant'}));await page.waitForFunction(()=>Math.abs(scrollY-700)<2);
    await page.evaluate(()=>document.getElementById('odpc-voice-topclose').click()); // A redundant close must not reset the new page position.
    assert(Math.abs((await page.evaluate(()=>scrollY))-700)<2);
   }else assert(Math.abs((await page.evaluate(()=>scrollY))-saved)<2);
  }
  await page.screenshot({path:out+'/'+device+'-scroll-'+(live?'live':'isolated')+'-'+checks.length+'.png'});
  checks.push({device,initialTop:before,status:'pass'});console.log('PASS '+(live?'live':'isolated')+' modal position',device,JSON.stringify(before));await context.close();
 }
}finally{await writeFile(out+'/modal-scroll-'+(live?'live':'isolated')+'.json',JSON.stringify({checks,scope:live?'Real public page, synthetic browser input only.':'Isolated actual component with competing body top !important rule; programmatic reentry events explicitly simulated.'},null,2));await browser.close()}
