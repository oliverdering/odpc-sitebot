import { chromium } from 'playwright';
const browser=await chromium.launch({headless:true});
const url='https://odpc.de/cyber-security-check/?odpc_browser_qa='+Date.now();
let failures=0;
function check(condition,label){if(!condition)throw Error(label);}
for(const viewport of [{width:390,height:844},{width:1440,height:900}]){
 const context=await browser.newContext({viewport,isMobile:viewport.width<500,hasTouch:viewport.width<500});
 const page=await context.newPage();const errors=[];page.on('pageerror',e=>errors.push(e.message));
 try{
  const response=await page.goto(url,{waitUntil:'domcontentloaded',timeout:45000});
  await page.locator('#odpc-cyber-security').waitFor();
  check(response?.status()===200,'HTTP not 200');
  const controls=page.locator('#ocs-controls select');check(await controls.count()===24,'24 controls missing');
  check(await page.locator('.ocs-faq-item').count()===51,'51 FAQ missing');
  check((await page.locator('#ocs-score').innerText()).trim()==='–','Unanswered score not withheld');
  for(const control of await controls.all())await control.selectOption('0');
  check((await page.locator('#ocs-score').innerText()).trim()==='0 %','Min score wrong');
  check(await page.locator('#ocs-recommendations li').count()===24,'Recommendations missing');
  for(const control of await controls.all())await control.selectOption('2');
  check((await page.locator('#ocs-score').innerText()).trim()==='100 %','Max score wrong');
  await page.locator('[data-ocs-weight="2"]').first().selectOption('1');
  check((await page.locator('#ocs-score').innerText()).trim()==='97 %','Weighted score wrong');
  check(await page.locator('#ocs-rating').innerText().then(s=>s.includes('Kernmaßnahmen offen')),'Critical flag missing');
  await page.locator('#ocs-reset').click();check((await page.locator('#ocs-score').innerText()).trim()==='–','Reset failed');
  check((await page.locator('#ocs-completion').innerText()).includes('0 von 24'),'Reset count failed');
  check((await page.locator('#ocs-loss').innerText()).includes('14.000'),'Cost initial failed');
  await page.locator('#ocs-people').fill('10');check((await page.locator('#ocs-loss').innerText()).includes('5.600'),'Cost update failed');
  await page.locator('#ocs-people').fill('-1');check((await page.locator('#ocs-loss').innerText()).includes('gültige'),'Invalid cost input accepted');
  await page.locator('#ocs-people').fill('25');
  await page.locator('#ocs-faq-search').fill('ransomware');check(await page.locator('.ocs-faq-item:visible').count()>0&&await page.locator('.ocs-faq-item:visible').count()<51,'FAQ filter failed');
  await page.locator('#ocs-faq-search').fill('no-such-cyber-term-xyz');check(await page.locator('#ocs-faq-empty').isVisible(),'Empty state failed');
  await page.locator('#ocs-faq-search').fill('');check(await page.locator('.ocs-faq-item:visible').count()===51,'FAQ reset failed');
  await page.locator('.ocs-faq-item summary').first().click();check(await page.locator('.ocs-faq-item').first().evaluate(e=>e.open),'FAQ expand failed');
  const stats=await page.evaluate(()=>({width:innerWidth,scroll:document.documentElement.scrollWidth,nav:!!document.querySelector('[data-odpc-cyber-security] a'),appearance:!!document.getElementById('odpc-appearance-switch'),missingAnchors:[...document.querySelectorAll('#odpc-cyber-security a[href^="#"]')].map(a=>a.getAttribute('href').slice(1)).filter(id=>!document.getElementById(id))}));
  check(stats.scroll<=stats.width+12,'Horizontal overflow');check(stats.nav&&stats.appearance,'Existing navigation or appearance missing');check(!stats.missingAnchors.length,'Broken anchor: '+stats.missingAnchors);check(!errors.length,'JS errors: '+errors);
  await page.screenshot({path:'cyber-qa/cyber-'+viewport.width+'.png',fullPage:true});
  console.log('PASS '+JSON.stringify({viewport:viewport.width,http:response.status(),controls:24,faq:51,scoreTest:'0/100/97/reset',costTest:'14000/5600/invalid',stats}));
  if(viewport.width===1440){
   const links=await page.locator('#odpc-cyber-security a[href^="http"]').evaluateAll(as=>[...new Set(as.map(a=>a.href))]);
   const checks=await Promise.all(links.map(async link=>{try{const r=await context.request.get(link,{timeout:20000,maxRedirects:8});return {link,status:r.status(),final:r.url()};}catch(e){return {link,status:null,error:String(e).split('\n')[0]};}}));
   for(const c of checks){console.log('LINK '+JSON.stringify(c));if(new URL(c.link).hostname==='odpc.de')check(c.status>=200&&c.status<400,'ODPC link failed: '+c.link);else if(c.status===404||c.status===410)check(false,'External link not found: '+c.link);}
  }
 }catch(e){console.error('FAIL '+String(e));failures++;}
 finally{await context.close();}
}
await browser.close();
if(failures)process.exitCode=1;