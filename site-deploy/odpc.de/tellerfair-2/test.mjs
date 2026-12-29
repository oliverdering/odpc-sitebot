import fs from 'node:fs';import vm from 'node:vm';import assert from 'node:assert/strict';
const app=fs.readFileSync(new URL('./app.js',import.meta.url),'utf8');
const env={console,URL,document:{getElementById(id){return {value:({wage:27,fixed:4500,volume:1500,energy:.6,margin:10,uncertainty:20})[id]??0}}}};
vm.createContext(env);
vm.runInContext(app.slice(0,app.indexOf('function field('))+'\n globalThis.testing={makeDish,calculate,guestAssessment,quickPresets};',env);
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

const {guestAssessment,quickPresets}=env.testing;
for(const name of quickPresets){let d=makeDish(name,NaN),c=calculate(d);assert.ok(c?.target>0,name);assert.equal(guestAssessment(d,c).key,'gray');d.price=c.low-.01;assert.equal(guestAssessment(d,c).key,'green');d.price=c.target;assert.equal(guestAssessment(d,c).key,'orange');d.price=c.high+.01;assert.equal(guestAssessment(d,c).key,'red');console.log('QUICK',name,c.target.toFixed(2))}
assert.ok(makeDish('Pizza Salami',12).ing.some(i=>i.name==='Salami'));assert.ok(!makeDish('Pizza Margherita',12).ing.some(i=>i.name==='Salami'));console.log('PASS: all 16 quick dishes and price traffic-light boundaries');


// Regression: a price belongs to the selected dish, not the next dish.
// Persist mock controls so the actual event handlers and rendered verdict are exercised.
const controls=new Map();
const realLookup=env.document.getElementById;
env.document.getElementById=id=>{
  if(!id.startsWith('quick'))return realLookup(id);
  if(!controls.has(id))controls.set(id,{value:id==='quickDish'?'Schnitzel mit Pommes und Salat':'',hidden:true,innerHTML:'',focus(){}});
  return controls.get(id);
};
vm.runInContext(app.slice(app.indexOf('function metric('),app.indexOf('function renderStats('))+'\ninitQuick()',env);
const ctrl=id=>controls.get(id);
const expectBlank=()=>{
  assert.equal(ctrl('quickPrice').value,'');
  assert.equal(ctrl('quickExampleNote').hidden,true);
  assert.match(ctrl('quickOverview').innerHTML,/Noch nicht bewertbar/);
  assert.match(ctrl('quickOverview').innerHTML,/guest-grade gray/);
};
expectBlank();
ctrl('quickExample').onclick();
assert.equal(ctrl('quickPrice').value,'19,90');
assert.equal(ctrl('quickExampleNote').hidden,false);
ctrl('quickDish').value='Pizza Salami';
ctrl('quickDish').onchange();
expectBlank();
assert.match(ctrl('quickOverview').innerHTML,/14,55/);
ctrl('quickPrice').value='12,90';
ctrl('quickPrice').oninput();
assert.doesNotMatch(ctrl('quickOverview').innerHTML,/Noch nicht bewertbar/);
assert.equal(ctrl('quickExampleNote').hidden,true);
ctrl('quickDish').value='Spaghetti Bolognese';
ctrl('quickDish').onchange();
expectBlank();
console.log('PASS: example and manually entered prices reset on dish change');
