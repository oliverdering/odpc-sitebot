import {chromium} from 'playwright';
import {readFile} from 'node:fs/promises';
import assert from 'node:assert/strict';
const source=await readFile('site-deploy/ai.odpc.de/odpc-monkey-voice-interview.php','utf8');
const helpers=source.slice(source.indexOf(' function lockPagePosition(){'),source.indexOf(' function openConnector(){'));
assert(helpers.includes('function releasePagePosition()'));
const browser=await chromium.launch();
try{
 for(const [name,viewport] of [['desktop',{width:1440,height:1000}],['mobile',{width:390,height:844}]]){
  const context=await browser.newContext({viewport,isMobile:name==='mobile',hasTouch:name==='mobile'});
  const page=await context.newPage();
  for(const prior of [{value:'',priority:''},{value:'12px',priority:''},{value:'40px',priority:'important'}]){
   await page.setContent('<meta name="viewport" content="width=device-width,initial-scale=1"><style>body{margin:0;top:0!important}body.modal{position:fixed;top:var(--hm-page-y,0);width:100%}main{height:6000px}</style><main>Synthetic modal scroll regression; no visitor account</main>');
   await page.evaluate(({helpers,prior})=>{
    if(prior.value)document.body.style.setProperty('top',prior.value,prior.priority);
    window.__modalTest=Function('let pagePosition={x:0,y:0},pageInlineTop=null;'+helpers+';return {lockPagePosition,releasePagePosition,position:()=>pagePosition};')();
    scrollTo(0,1872);
   },{helpers,prior});
   await page.waitForFunction(()=>scrollY===1872);
   for(let cycle=0;cycle<2;cycle++){
    await page.evaluate(()=>{window.__modalTest.lockPagePosition();document.body.classList.add('modal')});
    assert.equal(await page.evaluate(()=>getComputedStyle(document.body).top),'-1872px',name+' must override the actual translation rule');
    assert.equal(await page.evaluate(()=>document.body.getBoundingClientRect().top),-1872);
    await page.evaluate(()=>{document.body.classList.remove('modal');window.__modalTest.releasePagePosition();scrollTo(0,window.__modalTest.position().y)});
    await page.waitForFunction(()=>scrollY===1872);
    assert.deepEqual(await page.evaluate(()=>({value:document.body.style.getPropertyValue('top'),priority:document.body.style.getPropertyPriority('top')})),prior);
   }
  }
  console.log('PASS synthetic '+name+' scroll lock overrides translation CSS and restores all prior inline values over repeated opens');
  await context.close();
 }
}finally{await browser.close()}
