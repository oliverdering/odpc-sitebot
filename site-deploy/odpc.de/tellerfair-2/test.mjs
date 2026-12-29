import fs from 'node:fs';import vm from 'node:vm';import assert from 'node:assert/strict';
const app=fs.readFileSync(new URL('./app.js',import.meta.url),'utf8');
const env={console,URL,document:{getElementById(id){return {value:({wage:27,fixed:4500,volume:1500,energy:.6,margin:10,uncertainty:20})[id]??0}}}};
vm.createContext(env);
vm.runInContext(app.slice(0,app.indexOf('function field('))+'\n globalThis.testing={makeDish,calculate,guestAssessment,quickPresets,quickMenus,makeQuickDish,quickRecipes};',env);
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

// Regression: price belongs only to selected dish/restaurant, not the next dish.
// Persist mock controls to exercise actual event handlers and rendered verdict.
const controls=new Map(),realLookup=env.document.getElementById;
env.document.getElementById=id=>{
  if(!id.startsWith('quick'))return realLookup(id);
  if(!controls.has(id))controls.set(id,{value:'',placeholder:'',hidden:true,innerHTML:'',textContent:'',focus(){}});
  return controls.get(id);
};
vm.runInContext(app.slice(app.indexOf('function metric('),app.indexOf('function renderStats('))+'\ninitQuick()',env);
const ctrl=id=>controls.get(id);
const selectRestaurantQuick=id=>{ctrl('quickMenu').value=id;ctrl('quickMenu').onchange()};
const selectDish=name=>{ctrl('quickDish').value=name;ctrl('quickDish').onchange()};
const expectEmpty=()=>{assert.equal(ctrl('quickPrice').value,'');assert.equal(ctrl('quickPrice').placeholder,'Preis eingeben');assert.doesNotMatch(ctrl('quickOverview').innerHTML,/guest-grade (orange|green|red)/)};
expectEmpty();selectDish('Schnitzel Wiener Art mit Pommes und Salat');expectEmpty();ctrl('quickPrice').value='19,90';ctrl('quickPrice').oninput();assert.doesNotMatch(ctrl('quickOverview').innerHTML,/Noch nicht bewertbar/);
selectDish('Pizza Salami');expectEmpty();assert.match(ctrl('quickOverview').innerHTML,/guest-grade gray/);assert.doesNotMatch(ctrl('quickOverview').innerHTML,/19,90/);
selectRestaurantQuick('eltoro');expectEmpty();assert.match(ctrl('quickMenuInfo').innerHTML,/eltoro-polch.de/);selectDish('Pizza Salami');assert.equal(ctrl('quickPrice').value,'8,50');assert.match(ctrl('quickPriceNote').textContent,/Online-Bestellpreis/);
selectDish('Rumpsteak Jäger Art (200 g) mit Pommes und Salat');assert.equal(ctrl('quickPrice').value,'22,00');assert.match(ctrl('quickBreakdown').innerHTML,/Rumpsteak 200 g/);assert.match(ctrl('quickBreakdown').innerHTML,/Beilagensalat/);
selectRestaurantQuick('piazza');expectEmpty();selectDish('Pizza Salami');assert.equal(ctrl('quickPrice').value,'11,00');ctrl('quickPrice').value='12,50';ctrl('quickPrice').oninput();assert.match(ctrl('quickPriceNote').textContent,/Eigene Preiseingabe/);selectDish('Schnitzel Wiener Art mit Pommes und Salat');assert.equal(ctrl('quickPrice').value,'17,00');
selectRestaurantQuick('dalmacija');expectEmpty();selectDish('Ćevapčići (6 Stück) mit Pommes und Djuvec-Reis');expectEmpty();assert.match(ctrl('quickPriceNote').textContent,/Sommerpreis: 19,90/);
selectRestaurantQuick('');expectEmpty();selectDish('Pizza Salami');expectEmpty();assert.equal(ctrl('quickPriceNote').hidden,true);
console.log('PASS: independent manual and sourced prices, restaurant switching, historical reference and source handling');

let mockData={places:[['Polch',50.3,7.3,'town']],restaurants:[{name:'Hotel - Restaurant Dalmacija',city:'Polch',coords:[50.29849,7.3134]}]};
env.fetch=async()=>({ok:true,json:async()=>mockData});
vm.runInContext(app.slice(app.indexOf('let directoryPromise='),app.indexOf('function rankRestaurants('))+'\nglobalThis.directoryQA=directory;',env);
let verified=await env.directoryQA();assert.ok(verified.restaurants.some(r=>r.name==='El Toro'&&r.website==='https://www.eltoro-polch.de/'&&r.approxCity));assert.equal(verified.restaurants.filter(r=>r.name.includes('Dalmacija')).length,1);assert.equal(verified.restaurants.find(r=>r.name.includes('Dalmacija')).coords[0],50.29849);console.log('PASS: curated restaurants integrated without overwriting existing coordinates');
