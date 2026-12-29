import fs from 'node:fs';import vm from 'node:vm';import assert from 'node:assert/strict';
const app=fs.readFileSync(new URL('./app.js',import.meta.url),'utf8');
const env={console,URL,document:{getElementById(id){return {value:({wage:27,fixed:4500,volume:1500,energy:.6,margin:10,uncertainty:20})[id]??0}}}};
vm.createContext(env);
vm.runInContext(app.slice(0,app.indexOf('function field('))+'\n globalThis.testing={makeDish,calculate,guestAssessment,quickPresets,quickMenus,makeQuickDish,quickRecipes,sameRestaurantWebsite,menuPrice};',env);
const {makeDish,calculate}=env.testing;
for(const name of ['Kürbis-Ingwer-Suppe','Maronensuppe','Schweineschnitzel mit Schmorzwiebeln','Zürcher Kalbsgeschnetzeltes','Semmelknödel in Champignon-Cognac-Sahnesauce','Kartoffelauflauf mit Brokkoli','Pils 0,3 l','Kaffee','Veganes Schnitzel','Putensteak','Veggie Burger','Wurstsalat']){const d=makeDish(name,18);assert.ok(d.ing.length,name);assert.ok(calculate(d)?.target>0,name);if(/Pils|Kaffee/.test(name))assert.equal(d.vat,19);else assert.equal(d.vat,7);if(/Veggie|Vegan/i.test(name))assert.ok(!d.ing.some(i=>/schwein|rind|kalb/i.test(i.name)));console.log(name,calculate(d).target.toFixed(2),d.vat)}
assert.equal(makeDish('Rinderbraten in Rotwein',20).vat,7);
console.log('PASS: 12 model recipes and beverage tax');

const searchCode=app.slice(app.indexOf('const normalizeSearch='),app.indexOf('let directoryPromise='))+app.slice(app.indexOf('function rankRestaurants('),app.indexOf('function externalGoogle('));
vm.runInContext(searchCode+'\nglobalThis.searchQA={rankRestaurants,mapsName,isGoogleLink};',env);
const q=env.searchQA;assert.equal(q.rankRestaurants([{name:'Café Tante Lenchen',city:'Lahnstein',website:'https://tante-lenchen.odpc.de/'}],'Tante Lenchen','Koblenz')[0].name,'Café Tante Lenchen');
assert.equal(q.mapsName('https://www.google.com/maps/place/Caf%C3%A9+Tante+Lenchen/@50.3,7.6,15z'),'Café Tante Lenchen');
assert.ok(q.isGoogleLink('https://maps.app.goo.gl/abc'));assert.ok(!q.isGoogleLink('https://google.com.evil.example/maps'));console.log('PASS: restaurant search and Google Maps URL parsing');

const nearbyCode=app.slice(app.indexOf('function distanceKm('),app.indexOf('function showRestaurants('));vm.runInContext(nearbyCode+'\nglobalThis.nearbyQA={placeCenter,nearbyRows,distanceKm};',env);
const n=env.nearbyQA;const data={places:[['Polch',50.3,7.3,'town']],restaurants:[{name:'A',city:'Polch',postcode:'56751',coords:[50.3,7.3]},{name:'B',coords:[50.31,7.3]},{name:'C',coords:[51,7.3]}]};assert.equal(n.placeCenter(data,'56751 Polch')[0],50.3);assert.equal(n.nearbyRows(data.restaurants,[50.3,7.3],5).length,2);assert.ok(n.distanceKm([50.3,7.3],[50.31,7.3])>1);console.log('PASS: location radius and restaurant distance');

const parseCode=app.slice(app.indexOf('function parseText('),app.indexOf('function parse(){'));vm.runInContext(parseCode+'\nglobalThis.parseQA={parseText,pdfTextRows};',env);const p=env.parseQA;const parsed=p.parseText('Adresse 56751\nTelefon 02654\nCordon Bleu 28,90\nGroßer bunter Salat mit 19,90\ngebratenem Ziegenkäse\nund Roter Bete\nSchnitzel 12,-\nPils 0,3 l 3,50\nKuchen € 4,50',true);assert.equal(parsed.length,5);assert.ok(parsed.some(d=>d.name==='Großer bunter Salat mit gebratenem Ziegenkäse und Roter Bete'));assert.ok(parsed.every(d=>calculate(d)?.target>0));assert.equal(p.parseText('Adresse 123\nÖffnungszeiten 20',true).length,0);console.log('PASS: strict menu OCR parsing, wrapped dish names and extended recipes');

assert.equal(p.parseText('paniert, mit Paprikasauce 31 | HAMBURGER 17,90€',true)[0].name,'HAMBURGER');assert.equal(p.parseText('90 HÜFTSTEAK 220G 24,50€',true)[0].name,'HÜFTSTEAK 220G');console.log('PASS: numbered multi-column menu titles');

const {guestAssessment,quickPresets,quickMenus,makeQuickDish,quickRecipes}=env.testing;
for(const name of quickPresets){
 assert.ok(quickRecipes[name],name+' missing explicit model');
 let d=makeQuickDish(name),c=calculate(d);
 assert.ok(c?.target>0,name);assert.equal(d.vat,7,name);
 assert.equal(guestAssessment(d,c).key,'gray');d.price=c.low-.01;assert.equal(guestAssessment(d,c).key,'green');d.price=c.target;assert.equal(guestAssessment(d,c).key,'orange');d.price=c.high+.01;assert.equal(guestAssessment(d,c).key,'red');
}
assert.ok(!quickPresets.includes('Cappuccino'));
assert.ok(makeQuickDish('Pizza Salami').ing.some(i=>i.name==='Salami'));assert.ok(!makeQuickDish('Pizza Margherita').ing.some(i=>i.name==='Salami'));
let steak=makeQuickDish('Rumpsteak 250 g mit Pommes und Salat');assert.ok(steak.ing.some(i=>i.name==='Rumpsteak'&&i.g===250));assert.ok(steak.ing.some(i=>/Pommes/.test(i.name)));assert.ok(steak.ing.some(i=>/salat/i.test(i.name)));assert.ok(makeDish('Rumpsteak 220 g mit Pommes und Salat').ing.some(i=>i.name==='Rindfleisch'&&i.g===220));
for(const m of quickMenus){assert.match(m.source,/^https:\/\//);assert.equal(new Set(m.dishes.map(d=>d[0])).size,m.dishes.length,m.name);for(const [name,price,model] of m.dishes){assert.ok(price>0);assert.ok(quickRecipes[model],m.name+' '+name+' lacks explicit recipe');const d=makeQuickDish(model,name,price);assert.ok(calculate(d)?.target>0);assert.equal(d.vat,7);assert.ok(d.ing.every(i=>i.source.includes('Modellschätzung')));}}
console.log('PASS:',quickPresets.length,'standard dishes,',quickMenus.reduce((n,r)=>n+r.dishes.length,0),'regional menu entries, steak sides, model tax, traffic-light boundaries');


// UI state model: no hard-coded restaurant choices; select dynamically, transfer
// each published price including an explicitly labelled old menu. A new search
// or dish cannot inherit another restaurant's price.
const controls=new Map(),realLookup=env.document.getElementById;
const elem=()=>({value:'',placeholder:'',hidden:true,disabled:false,innerHTML:'',textContent:'',children:[],focus(){},replaceChildren(...args){this.children=args;this.textContent=''},append(...args){this.children.push(...args);this.textContent+=args.map(x=>typeof x==='string'?x:x.textContent||'').join('')},get options(){return Array.from(this.innerHTML.matchAll(/<option(?: value="([^"]*)")?>([^<]*)<\/option>/g)).map(m=>({value:m[1]??m[2]}))}});
env.document.createElement=()=>elem();env.document.createTextNode=t=>String(t);
env.document.getElementById=id=>{
 if(!id.startsWith('quick'))return realLookup(id);
 if(!controls.has(id))controls.set(id,elem());
 return controls.get(id);
};
vm.runInContext(app.slice(app.indexOf('function metric('),app.indexOf('function renderStats('))+'\ninitQuick();globalThis.quickQA={quickBeginRestaurant,quickIngestMenu,quickOwnPrice,quickCoords,quickMapOptions,quickSnapshotMenu,quickDECenter,quickClusterRows,quickLocalMenu,quickProgressMenu,context:()=>quickContext};',env);
const ctrl=id=>controls.get(id), flow=env.quickQA;
const expectEmpty=()=>{assert.equal(ctrl('quickPrice').value,'');assert.equal(ctrl('quickPrice').placeholder,'Preis eingeben');assert.doesNotMatch(ctrl('quickOverview').innerHTML,/guest-grade (orange|green|red)/)};
const choose=value=>{ctrl('quickDish').value=value;ctrl('quickDish').onchange()};
assert.doesNotMatch(ctrl('quickMenu').innerHTML,/El Toro|Dalmacija/);
choose('Schnitzel Wiener Art mit Pommes und Salat');ctrl('quickPrice').value='19,90';ctrl('quickPrice').oninput();choose('Pizza Salami');expectEmpty();assert.doesNotMatch(ctrl('quickOverview').innerHTML,/19,90/);
const dynamic=[{name:'El Toro',city:'Polch',coords:[50.3,7.3]},{name:'Dalmacija',city:'Polch',coords:[50.3,7.31]},{name:'Testrestaurant',city:'Mayen',coords:[50.32,7.22]}];flow.quickMapOptions(dynamic);assert.match(ctrl('quickMenu').innerHTML,/El Toro/);assert.match(ctrl('quickMenu').innerHTML,/Testrestaurant/);assert.doesNotMatch(ctrl('quickMenu').innerHTML,/Leev Marie/);assert.match(ctrl('quickMapCount').textContent,/3 genaue Restaurantstandorte/);
flow.quickBeginRestaurant(dynamic[0]);expectEmpty();choose('m2');assert.equal(ctrl('quickPrice').value,'8,50');choose('m1');assert.equal(ctrl('quickPrice').value,'22,00');assert.match(ctrl('quickBreakdown').innerHTML,/Rumpsteak 200 g/);
flow.quickBeginRestaurant(dynamic[1]);expectEmpty();choose('m3');assert.equal(ctrl('quickPrice').value,'34,50');assert.match(ctrl('quickPriceNote').textContent,/heutige Gültigkeit nicht bestätigt/);assert.match(ctrl('quickOverview').innerHTML,/historischem Kartenpreis/);assert.match(ctrl('quickBreakdown').innerHTML,/Rumpsteak 320 g/);
ctrl('quickPrice').value='36,00';ctrl('quickPrice').oninput();assert.doesNotMatch(ctrl('quickOverview').innerHTML,/historischem Kartenpreis/);
flow.quickBeginRestaurant(dynamic[2]);expectEmpty();assert.equal(ctrl('quickDish').disabled,true);
flow.quickIngestMenu([makeDish('Pizza Salami',11),makeDish('Schnitzel mit Pommes und Salat',18.5)],'https://example.test/menu');
assert.equal(ctrl('quickDish').disabled,false);choose('i0');assert.equal(ctrl('quickPrice').value,'11,00');choose('i1');assert.equal(ctrl('quickPrice').value,'18,50');
flow.quickIngestMenu([makeDish('Pizza Salami',11),makeDish('Schnitzel mit Pommes und Salat',18.5),makeDish('Currywurst mit Pommes',9.5)],'https://example.test/menu');assert.equal(ctrl('quickPrice').value,'18,50');
assert.deepEqual(Array.from(flow.quickCoords('https://www.google.com/maps/place/X/@50.298,7.31,15z')), [50.298,7.31]);
assert.deepEqual(Array.from(flow.quickCoords('https://www.google.com/maps/place/X/data=!3d50.3!4d7.32')), [50.3,7.32]);
assert.equal(flow.quickCoords('https://www.google.com/maps/place/X'),null);
let cluster=flow.quickClusterRows([{name:'A',coords:[0,0]},{name:'B',coords:[0,20]},{name:'C',coords:[0,100]},{name:'Approx',coords:[0,0],approxCity:true}],p=>({x:p[1],y:p[0]}));assert.equal(cluster.length,2);assert.equal(cluster[0].length,2);assert.ok(cluster[0].some(r=>r.name==='A')&&cluster[0].some(r=>r.name==='B'));assert.ok(!cluster.flat().some(r=>r.name==='Approx'));
assert.deepEqual(Array.from(flow.quickDECenter([['10115','Berlin','Land Berlin',52.5323,13.3846]],'10115 Berlin')),[52.5323,13.3846]);assert.equal(flow.quickDECenter([['12345','Neustadt','A',50,7],['23456','Neustadt','B',53,11]],'Neustadt'),null);
flow.quickOwnPrice();expectEmpty();choose('Pizza Salami');expectEmpty();
console.log('PASS: dynamic restaurant choices, actual price transfers, historical price comparison, parsed menus, Google Maps coordinates, no stale prices');
let mockData={places:[['Polch',50.3,7.3,'town']],restaurants:[{name:'Hotel - Restaurant Dalmacija',city:'Polch',coords:[50.29849,7.3134]}]};
env.fetch=async()=>({ok:true,json:async()=>mockData});
vm.runInContext(app.slice(app.indexOf('let directoryPromise='),app.indexOf('function rankRestaurants('))+'\nglobalThis.directoryQA=directory;',env);
let verified=await env.directoryQA();assert.ok(verified.restaurants.some(r=>r.name==='El Toro'&&r.website==='https://www.eltoro-polch.de/'&&r.approxCity));assert.equal(verified.restaurants.filter(r=>r.name.includes('Dalmacija')).length,1);assert.equal(verified.restaurants.find(r=>r.name.includes('Dalmacija')).coords[0],50.29849);console.log('PASS: curated records supplement dynamic database');

// Role selector must precede the map and the business workspace, even on mobile.
const html=fs.readFileSync(new URL('./index.html',import.meta.url),'utf8');
assert.ok(html.indexOf('id="perspectives"')<html.indexOf('id="quickCheck"'));
assert.ok(html.indexOf('id="perspectives"')<html.indexOf('id="analyse"'));
assert.equal([...html.matchAll(/data-mode="guest"/g)].length,1);assert.equal([...html.matchAll(/data-mode="business"/g)].length,1);
assert.match(html,/body\[data-perspective="guest"\] \[data-business\],body\[data-perspective="business"\] \[data-guest\]/);
assert.match(html,/id="quickCheck" data-guest/);assert.match(app,/data-business class="business-details"/);

const roleEls=new Map(),modeButtons=['guest','business'].map(mode=>({dataset:{mode},classList:{toggle(_,value){this.active=value}},setAttribute(k,v){this[k]=v}}));
const oldDoc=env.document;const roleDocument={body:{dataset:{}},getElementById(id){if(!roleEls.has(id))roleEls.set(id,{textContent:'',checked:false,open:false});return roleEls.get(id)},querySelectorAll(){return modeButtons}};
env.document=roleDocument;env.window={location:{href:'https://odpc.de/tellerfair/?v=20261229-16'},history:{replaceState(_,__,url){env.window.location.href=String(url)}}};env.update=()=>{};
vm.runInContext(app.slice(app.indexOf('let businessStrict=false;'),app.indexOf("$('location').oninput="))+'\nglobalThis.roleQA={setMode,chooseMode,modeFromURL};',env);
const role=env.roleQA;role.setMode('guest');assert.equal(roleDocument.body.dataset.perspective,'guest');assert.equal(modeButtons[0]['aria-pressed'],'true');role.chooseMode('business');assert.equal(roleDocument.body.dataset.perspective,'business');assert.equal(roleEls.get('assumptions').open,true);assert.equal(modeButtons[1]['aria-pressed'],'true');assert.equal(role.modeFromURL(env.window.location.href),'business');roleEls.get('strictFresh').checked=true;role.chooseMode('guest');assert.equal(roleDocument.body.dataset.perspective,'guest');assert.equal(roleEls.get('strictFresh').checked,false);role.chooseMode('business');assert.equal(roleEls.get('strictFresh').checked,true);assert.equal(role.modeFromURL('https://odpc.de/tellerfair/'),'guest');assert.match(env.window.location.href,/v=20261229-16/);env.document=oldDoc;
console.log('PASS: prominent role selector, separate guest/business views, direct URL, switched strict-mode state');


const {sameRestaurantWebsite,menuPrice}=env.testing;
assert.equal(sameRestaurantWebsite({website:'https://www.restaurant-a.de/'},'https://restaurant-a.de/menue'),true);
assert.equal(sameRestaurantWebsite({website:'https://restaurant-a.de/'},'https://restaurant-b.de/menue'),false);
assert.equal(sameRestaurantWebsite({website:'https://facebook.com/restaurant-a'},'https://facebook.com/restaurant-b'),false);
assert.equal(makeDish('Unbekannte Spezialität',20).ing.length,0);
for(const v of ['19,90','19.90','19'])assert.ok(menuPrice(v)>0);
for(const v of ['','-1','1e3','0x20','0','19,999','Infinity'])assert.ok(Number.isNaN(menuPrice(v)),v);
flow.quickBeginRestaurant(dynamic[1]);flow.quickLocalMenu([makeDish('Pizza Salami',12.5)]);assert.equal(ctrl('quickActiveRestaurant').textContent,'Eigene Speisekarte');expectEmpty();choose('i0');assert.equal(ctrl('quickPrice').value,'12,50');assert.doesNotMatch(ctrl('quickOverview').innerHTML,/historischem Kartenpreis/);
flow.quickLocalMenu([makeDish('Unbekannte Spezialität',20)]);choose('i0');assert.equal(ctrl('quickFallback').hidden,false);ctrl('quickFallbackDish').value='Pizza Salami';ctrl('quickFallbackDish').onchange();assert.equal(ctrl('quickPrice').value,'20,00');assert.match(ctrl('quickOverview').innerHTML,/Vergleichsgericht: Pizza Salami/);
console.log('PASS: independent menu identity, safe price input, explicit comparison for unknown dishes');

flow.quickBeginRestaurant(dynamic[2]);let ctx=flow.context();
assert.equal(flow.quickProgressMenu([makeDish('Pizza Salami',12)],{online:true,source:'https://example.test/menu.pdf',quickContext:ctx}),true);choose('i0');assert.equal(ctrl('quickPrice').value,'12,00');assert.match(ctrl('quickImportInfo').textContent,/bereits verfügbar/);
flow.quickProgressMenu([makeDish('Pizza Salami',12),makeDish('Schnitzel mit Pommes',19)],{online:true,source:'https://example.test/menu.pdf',quickContext:ctx});assert.equal(ctrl('quickPrice').value,'12,00');
flow.quickOwnPrice();assert.equal(flow.quickProgressMenu([makeDish('Pizza Salami',12)],{online:true,source:'https://example.test/menu.pdf',quickContext:ctx}),false);expectEmpty();
console.log('PASS: early PDF results, retained selected dish, ignored stale async menu');
