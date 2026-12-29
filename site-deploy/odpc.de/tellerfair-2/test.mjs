import fs from 'node:fs';import vm from 'node:vm';import assert from 'node:assert/strict';
const app=fs.readFileSync(new URL('./app.js',import.meta.url),'utf8');
const env={console,URL,document:{getElementById(id){return {value:({wage:27,fixed:4500,volume:1500,energy:.6,margin:10,uncertainty:20})[id]??0}}}};
vm.createContext(env);
vm.runInContext(app.slice(0,app.indexOf('function field('))+'\n globalThis.testing={makeDish,calculate};',env);
const {makeDish,calculate}=env.testing;
for(const name of ['Kürbis-Ingwer-Suppe','Maronensuppe','Schweineschnitzel mit Schmorzwiebeln','Zürcher Kalbsgeschnetzeltes','Semmelknödel in Champignon-Cognac-Sahnesauce','Kartoffelauflauf mit Brokkoli','Pils 0,3 l','Kaffee','Veganes Schnitzel','Putensteak','Veggie Burger','Wurstsalat']){const d=makeDish(name,18);assert.ok(d.ing.length,name);assert.ok(calculate(d)?.target>0,name);if(/Pils|Kaffee/.test(name))assert.equal(d.vat,19);else assert.equal(d.vat,7);if(/Veggie|Vegan/i.test(name))assert.ok(!d.ing.some(i=>/schwein|rind|kalb/i.test(i.name)));console.log(name,calculate(d).target.toFixed(2),d.vat)}
assert.equal(makeDish('Rinderbraten in Rotwein',20).vat,7);
console.log('PASS: 12 model recipes and beverage tax');

const searchCode=app.slice(app.indexOf('const normalizeSearch='),app.indexOf('let directoryPromise='))+app.slice(app.indexOf('function rankRestaurants('),app.indexOf('function externalGoogle('));
vm.runInContext(searchCode+'\nglobalThis.searchQA={rankRestaurants,mapsName,isGoogleLink};',env);
const q=env.searchQA;assert.equal(q.rankRestaurants([{name:'Café Tante Lenchen',city:'Lahnstein',website:'https://tante-lenchen.odpc.de/'}],'Tante Lenchen','Koblenz')[0].name,'Café Tante Lenchen');
assert.equal(q.mapsName('https://www.google.com/maps/place/Caf%C3%A9+Tante+Lenchen/@50.3,7.6,15z'),'Café Tante Lenchen');
assert.ok(q.isGoogleLink('https://maps.app.goo.gl/abc'));assert.ok(!q.isGoogleLink('https://google.com.evil.example/maps'));console.log('PASS: restaurant search and Google Maps URL parsing');
