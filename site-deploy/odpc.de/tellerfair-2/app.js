const $=id=>document.getElementById(id);
const eur=x=>Number.isFinite(x)?x.toLocaleString('de-DE',{style:'currency',currency:'EUR'}):'–';
const num=(v,f=0)=>{const a=Number(v);return Number.isFinite(a)?a:f};
const inputNumber=v=>String(v).trim()===''?NaN:Number(v);
const validNumber=(v,min,max=Infinity)=>Number.isFinite(v)&&v>=min&&v<=max;
const esc=s=>String(typeof s==='number'&&!Number.isFinite(s)?'':s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const ingredient=(name,g,price,loss=0)=>({name,g,price,loss,source:'Modellschätzung – unbelegt',date:'',until:''});
const templates=[
 [/schnitzel/i,16,[ingredient('Schweineschnitzel',200,9.5,5),ingredient('Pommes',200,2.4),ingredient('Salat und Dressing',100,4,10),ingredient('Panade und Ei',65,3.8),ingredient('Bratöl / Gewürze',25,5)]],
 [/currywurst|bratwurst/i,10,[ingredient('Bratwurst',180,7.5),ingredient('Pommes',200,2.4),ingredient('Currysauce',100,3.5),ingredient('Öl / Gewürze',15,5)]],
 [/bolognese/i,13,[ingredient('Pasta trocken',125,2.3),ingredient('Hackfleisch',120,10.5,5),ingredient('Tomaten / Gemüse',200,2.8,8),ingredient('Parmesan / Öl',30,12)]],
 [/rumpsteak|steak/i,19,[ingredient('Rindfleisch',250,22,10),ingredient('Kartoffeln',230,1.8,15),ingredient('Gemüse',150,3.5,10),ingredient('Kräuterbutter / Öl',35,8)]],
 [/pizza.*salami/i,14,[ingredient('Pizzateig',250,1.8),ingredient('Tomatensauce',90,2.5),ingredient('Mozzarella',110,8),ingredient('Salami',65,12)]],
 [/pizza.*margherita/i,12,[ingredient('Pizzateig',250,1.8),ingredient('Tomatensauce',90,2.5),ingredient('Mozzarella',110,8),ingredient('Basilikum / Öl',15,8)]],
 [/pizza.*(?:funghi|champignon)/i,13,[ingredient('Pizzateig',250,1.8),ingredient('Tomatensauce',90,2.5),ingredient('Mozzarella',110,8),ingredient('Champignons',100,4)]],
 [/pizza/i,14,[ingredient('Teig',250,1.8),ingredient('Tomatensauce',90,2.5),ingredient('Käse',120,8),ingredient('Belag (prüfen)',80,7.5)]],
 [/burger/i,15,[ingredient('Rindfleisch-Patty',150,10,5),ingredient('Brötchen',85,4),ingredient('Salat, Sauce, Käse',100,6,5),ingredient('Pommes',180,2.4)]],
 [/salat/i,10,[ingredient('Salat und Gemüse',280,4,15),ingredient('Dressing',45,5),ingredient('Topping (prüfen)',70,8)]],
 [/pommes/i,6,[ingredient('Pommes',250,2.4),ingredient('Öl / Gewürze',20,5)]]
];
let dishes=[], mode='guest', seq=0, busy=false, quickDish=null;
function makeDish(name='',price=0){
 const n=name.toLowerCase(), I=ingredient, vegetarian=/vegan|vegetar|veggie|pflanzlich/.test(n), food=/braten|schnitzel|steak|suppe|salat|burger|pizza|pasta|nudel|geschnetzel|auflauf|knödel|wurst|kuchen|eis|filet|soße|sauce|roulade|pfann|gulasch|entenbrust|ochsenbäck|cordon|spätzle|brownie|cheesecake|himmel un|grillteller|cevap|lamm|kotelett|leber/.test(n);
 const drink=!food&&(/bier|pils|helles|weizen|kölsch|radler|wein|riesling|sekt|prosecco|wasser|cola|fanta|sprite|\bspezi\b|kaffee|cappuccino|espresso|latte|macchiato|tee|saft|schorle|limo|aperol|cocktail|longdrink|gin|vodka|whisk|rum|schnaps|likör|kakao|milch|heiß[e]? schokolade|gerolsteiner|limonade|bluna|spritz|affogato/.test(n)||/\d\s*(?:l|cl|ml)\b/.test(n));
 let ing=[],minutes=12;
 if(drink){let m=n.match(/(\d+(?:[,.]\d+)?)\s*(ml|cl|l)\b/),g=m?Number(m[1].replace(',','.'))*({ml:1,cl:10,l:1000}[m[2]]):/espresso/.test(n)?35:/kaffee|cappuccino|tee|latte/.test(n)?200:/wein|sekt/.test(n)?200:300;
 let k=/wein|riesling|sekt|prosecco/.test(n)?7:/gin|vodka|whisk|rum|schnaps|likör|aperol|cocktail/.test(n)?14:/bier|pils|helles|weizen|kölsch|radler/.test(n)?2.4:/wasser/.test(n)?0.65:2.2;
 if(/kaffee|espresso|cappuccino|latte|macchiato|tee/.test(n)){ing=[I(/tee/.test(n)?'Tee':'Kaffeebohnen',/espresso/.test(n)?9:14,/tee/.test(n)?30:18),I('Wasser / Milch (je nach Getränk)',g,0.8),I('Verbrauchsmaterial',10,4)];}else ing=[I('Getränk – Modellpreis je Liter',g,k,4)];minutes=2;
 }else if(/schnitzel/.test(n)){let protein=vegetarian?['Pflanzliches Schnitzel',8]:/kalb|wiener schnitzel/.test(n)&&!/wiener art|schwein/.test(n)?['Kalbfleisch',24]:/pute|hähnchen|geflügel/.test(n)?['Geflügelfleisch',10]:['Schweinefleisch',9.5];ing=[I(protein[0],200,protein[1],5),I('Panade und Bindemittel',65,3.8),I('Bratöl / Gewürze',25,5)];if(/pommes|bratkartoffel/.test(n)||!/ohne beilage/.test(n))ing.push(I('Kartoffelbeilage (Annahme)',200,2.4,10));if(/salat/.test(n))ing.push(I('Salat und Dressing',100,4,10));if(/champignon|zwiebel|paprika|jalape|blumenkohl/.test(n))ing.push(I('Gemüse / Sauce (Annahme)',120,4));minutes=16;
 }else if(/burger/.test(n)){ing=[I(vegetarian?'Pflanzliches Patty':/pute|hähnchen|chicken/.test(n)?'Geflügelpatty':'Rindfleischpatty',150,10,5),I('Brötchen',85,4),I('Gemüse und Sauce',100,6),I('Kartoffelbeilage (Annahme)',180,2.4)];if(/cheese|käse/.test(n)&&!vegetarian)ing.push(I('Käse',30,8));minutes=15;
 }else if(/wurstsalat/.test(n)){ing=[I('Wurst',180,8),I('Zwiebeln / Gurken',100,3),I('Dressing',40,4),I('Brot',80,3)];minutes=8;
 }else if(/suppe/.test(n)){ing=[I(/gulasch/.test(n)?'Rindfleisch':/marone/.test(n)?'Maronen':/kürbis/.test(n)?'Kürbis':/tomate/.test(n)?'Tomaten':'Gemüse (Annahme)',180,/gulasch/.test(n)?13:/marone/.test(n)?9:3,8),I('Brühe und weitere Zutaten',230,2),I('Öl / Gewürze',20,5)];minutes=8;
 }else if(/kalb|geschnetzel|schweinebraten|rinderbraten|putensteak|hähnchen|geflügel|lachs|fisch|scampi|garnelen/.test(n)&&!/salat/.test(n)){let q=/kalb/.test(n)?['Kalbfleisch',24]:/schwein/.test(n)?['Schweinefleisch',9.5]:/pute|hähnchen|geflügel/.test(n)?['Geflügelfleisch',10]:/lachs|fisch|scampi|garnelen/.test(n)?['Fisch / Meeresfrüchte',19]:['Rindfleisch',16];ing=[I(q[0],200,q[1],8),I('Beilage (Annahme)',230,2.5),I('Gemüse / Sauce',150,4)];minutes=17;
 }else if(/cordon bleu|ochsenbäck|hirschgulasch|gulasch|entenbrust|himmel un|schweinefilet|grillteller|spezialteller|hausteller|polcher teller|lamm|cevap|kotelett|leber|hacksteak/.test(n)){let protein=/cordon|schwein|himmel un|kotelett/.test(n)?['Schweinefleisch / Wurst',10.5]:/ente/.test(n)?['Entenfleisch',21]:/hirsch|wild/.test(n)?['Wildfleisch',24]:/lamm/.test(n)?['Lammfleisch',22]:/grill|teller|cevap/.test(n)?['Gemischtes Grillfleisch (Annahme)',16]:['Rindfleisch',19];ing=[I(protein[0],220,protein[1],10),I('Beilage (Annahme)',230,2.7),I('Sauce / Gemüse (Annahme)',140,4.5)];if(/cordon/.test(n))ing.push(I('Käse / Schinken / Panade',90,8));minutes=19;
 }else if(/brownie|cheesecake|kuchen|waffel|torte|dessert|eisbecher|tiramis[uù]/.test(n)){ing=[I('Dessertbasis (Annahme)',140,8),I('Eis / Sauce / Topping (Annahme)',80,7)];minutes=6;
 }else if(/carbonara/.test(n)){ing=[I('Pasta trocken',125,2.3),I('Speck',75,12),I('Ei',60,4),I('Hartkäse',40,16)];minutes=13;
 }else if(/spätzle|nudel|pasta|spaghetti|gnocchi|risotto/.test(n)&&!/bolognese/.test(n)){ing=[I('Nudel-/Reisbasis',200,3),I('Gemüse / Sauce (Annahme)',180,4.5),I('Öl / Gewürze',20,5)];minutes=12;
 }else if(/knödel|auflauf|ofenkartoffel|reibekuchen|kartoffel/.test(n)){ing=[I(/knödel/.test(n)?'Knödel':'Kartoffeln',260,2.2,10),I('Gemüse',150,3.5),I(/vegan/.test(n)?'Pflanzliche Sauce':'Sauce / Käse (Annahme)',100,5)];minutes=13;
 }else if(/(?:rumpsteak|hüftsteak|hochrippensteak|rindersteak|filetsteak|steak vom rind)/.test(n)&&!/salat.*(?:steak|streifen)/.test(n)){let m=n.match(/(\d{3})\s*g\b/),g=m?Number(m[1]):250;if(g<100||g>500)g=250;ing=[I('Rindfleisch',g,22,10),I(/pommes/.test(n)?'Pommes frites':/kroketten/.test(n)?'Kroketten':'Kartoffelbeilage (Annahme)',200,2.4,8),I('Kräuterbutter / Öl',30,8)];if(/salat/.test(n)&&!/ohne salat/.test(n))ing.push(I('Salat und Dressing',120,4.2,10));if(/gemüse/.test(n))ing.push(I('Gemüse',150,3.5,10));minutes=19;
 }else if(/pommes/.test(n)&&!/schnitzel|burger|wurst/.test(n)){ing=[I('Pommes',250,2.4),I('Öl / Gewürze',20,5)];minutes=6;
 }else if(/avocado|salat/.test(n)){ing=[I(/avocado/.test(n)?'Avocado und Gemüse':'Salat und Gemüse',250,4,12),I('Dressing',40,4)];if(/pute|hähnchen/.test(n))ing.push(I('Geflügelfleisch',130,10));else if(/garnelen|scampi/.test(n))ing.push(I('Garnelen',130,18));else if(/käse|parmesan/.test(n)&&!vegetarian)ing.push(I('Käse',80,10));minutes=10;
 }else if(vegetarian&&/pizza|pasta|nudel/.test(n)){ing=[I(/pizza/.test(n)?'Teig':'Pasta',200,2.5),I('Gemüse / Tomatensauce',200,3),I('Pflanzlicher Belag',100,7)];minutes=13;
 }else {let t=templates.find(x=>x[0].test(name));if(t&&!vegetarian){ing=t[2].map(x=>({...x}));minutes=t[1]}}
 return{id:++seq,name,price,vat:drink?19:7,minutes,ing,drink,estimated:!!ing.length,confirmed:false};
}
function base(){return{wage:Math.max(0,num($('wage').value)),fixed:Math.max(0,num($('fixed').value)),volume:Math.max(1,num($('volume').value,1)),energy:Math.max(0,num($('energy').value)),margin:Math.max(0,Math.min(.9,num($('margin').value)/100)),uncertainty:Math.max(0,Math.min(.8,num($('uncertainty').value)/100))}}
function validBase(){return [['wage',0],['fixed',0],['volume',1],['energy',0],['margin',0,90],['uncertainty',0,80]].every(([id,min,max])=>validNumber(inputNumber($(id).value),min,max));}
function todayDE(){return new Intl.DateTimeFormat('sv-SE',{timeZone:'Europe/Berlin',year:'numeric',month:'2-digit',day:'2-digit'}).format(new Date())}
function priceCurrent(i){const t=todayDE();return Boolean(i.source?.trim()&&!/muster|unbelegt|modellschätzung/i.test(i.source)&&i.date&&i.date<=t&&(i.until?i.until>=t:i.date===t))}
function calculate(d){let b=base(),valid=validBase()&&validNumber(d.minutes,0)&&[7,19].includes(d.vat)&&d.ing.length>0&&d.ing.every(i=>i.name.trim()&&validNumber(i.g,0.001)&&validNumber(i.price,0)&&validNumber(i.loss,0,99.99));if(!valid)return null;let goods=d.ing.reduce((s,i)=>s+i.g/1000*i.price/(1-i.loss/100),0),labor=Math.max(0,d.minutes)*b.wage/60,overhead=b.fixed/b.volume*(d.drink ? .35 : 1),energy=b.energy*(d.drink ? .25 : 1),cost=goods+labor+energy+overhead,vat=1+d.vat/100,target=cost/(1-b.margin)*vat,net=validNumber(d.price,0)?d.price/vat:NaN;return {goods,labor,overhead,energy:energy,cost,target,low:target*(1-b.uncertainty),high:target*(1+b.uncertainty),breakEven:cost*vat,profit:net-cost,net,margin:Number.isFinite(net)&&net>0?100*(net-cost)/net:null,factor:goods>0&&Number.isFinite(net)?net/goods:null}}
/* Regional quick-check menu snapshots. Names and gross selling prices from the
   linked public menus, checked 2026-12-29. No actual recipes or supplier costs
   are inferred. Portions below are explicit model assumptions. */
const quickGroups={
  "Klassiker & Schnitzel": [
    "Schnitzel Wiener Art mit Pommes und Salat",
    "Jägerschnitzel mit Pommes und Salat",
    "Paprikaschnitzel mit Pommes und Salat",
    "Zwiebelschnitzel mit Pommes und Salat",
    "Cordon Bleu mit Pommes und Salat",
    "Rumpsteak 250 g mit Pommes und Salat",
    "Hähnchenbrust mit Pommes und Salat",
    "Schweinefilet in Pilzrahm mit Spätzle und Salat",
    "Schweinebraten mit Semmelknödel und Rotkohl",
    "Currywurst mit Pommes"
  ],
  "Pizza & Pasta": [
    "Pizza Salami",
    "Pizza Margherita",
    "Pizza Funghi",
    "Pizza Prosciutto",
    "Pizza Hawaii",
    "Pizza Tonno",
    "Spaghetti Bolognese",
    "Spaghetti Carbonara",
    "Penne Arrabbiata",
    "Lasagne al Forno"
  ],
  "Grill & Imbiss": [
    "Cheeseburger mit Pommes",
    "Double Cheeseburger mit Pommes",
    "Drehspieß im Fladenbrot",
    "Drehspießteller mit Pommes und Salat",
    "Falafelteller mit Pommes und Salat",
    "Gyrosteller mit Pommes und Salat",
    "Ćevapčići mit Pommes und Djuvec-Reis",
    "Grillteller mit Pommes und Djuvec-Reis"
  ],
  "Regionale Küche & Vegetarisch": [
    "Himmel un Ääd",
    "Ochsenbäckchen mit Kartoffelstampf und Möhren",
    "Hirschgulasch mit Spätzle und Rotkohl",
    "Zürcher Geschnetzeltes mit Rösti und Salat",
    "Spinatknödel mit Tomatensugo",
    "Semmelknödel in Pilzrahm",
    "Kartoffelauflauf mit Brokkoli und Blumenkohl",
    "Gemischter Salat mit Hähnchenbrust",
    "Salat mit Ziegenkäse und Roter Bete"
  ],
  "Suppen & Beilagen": [
    "Tomatencremesuppe",
    "Gulaschsuppe",
    "Kartoffelsuppe",
    "Kürbis-Ingwer-Suppe",
    "Maronensuppe",
    "Pommes frites"
  ]
};
const quickPresets=Object.values(quickGroups).flat();
const quickMenus=[
  {
    "id": "leev",
    "name": "Leev Marie",
    "city": "Polch",
    "postcode": "56751",
    "address": "Am Bahnhof 5",
    "website": "https://www.leev-marie.de/",
    "source": "https://www.leev-marie.de/_files/ugd/88b6d1_62ecad4c25214a379b3daaab9f77153f.pdf",
    "kind": "Kartenpreise",
    "match": "leev marie",
    "dishes": [
      [
        "Schnitzel mit Beilagensalat und Pommes (Beilage gewählt)",
        24.9,
        "Schnitzel Wiener Art mit Pommes und Salat"
      ],
      [
        "Jägerschnitzel mit Beilagensalat und Pommes",
        28.9,
        "Jägerschnitzel mit Pommes und Salat"
      ],
      [
        "Cordon Bleu mit Beilagensalat und Pommes",
        28.9,
        "Cordon Bleu mit Pommes und Salat"
      ],
      [
        "Double Cheeseburger mit Pommes",
        21.9,
        "Double Cheeseburger mit Pommes"
      ],
      [
        "Ochsenbäckchen mit Kartoffelstampf und Möhren",
        29.9,
        "Ochsenbäckchen mit Kartoffelstampf und Möhren"
      ],
      [
        "Hirschgulasch mit Spätzle und Rotkohl",
        28.9,
        "Hirschgulasch mit Spätzle und Rotkohl"
      ],
      [
        "Himmel un Ääd",
        21.9,
        "Himmel un Ääd"
      ],
      [
        "Schweinefilet in Pilzrahm mit Spätzle und Salat",
        27.9,
        "Schweinefilet in Pilzrahm mit Spätzle und Salat"
      ],
      [
        "Salat mit Ziegenkäse und Roter Bete",
        19.9,
        "Salat mit Ziegenkäse und Roter Bete"
      ],
      [
        "Spinatknödel mit Tomatensugo",
        21.9,
        "Spinatknödel mit Tomatensugo"
      ],
      [
        "Gulaschsuppe",
        9.9,
        "Gulaschsuppe"
      ],
      [
        "Kartoffelsuppe",
        8.9,
        "Kartoffelsuppe"
      ],
      [
        "Tomatencremesuppe",
        8.9,
        "Tomatencremesuppe"
      ]
    ]
  },
  {
    "id": "eltoro",
    "name": "El Toro",
    "city": "Polch",
    "postcode": "56751",
    "address": "St. Georgenstraße 20–22",
    "website": "https://www.eltoro-polch.de/",
    "source": "https://www.eltoro-polch.de/",
    "kind": "Online-Bestellpreise",
    "match": "el toro",
    "online": true,
    "dishes": [
      [
        "Rumpsteak mit Pommes und Salat",
        19.5,
        "Rumpsteak mit Pommes und Salat"
      ],
      [
        "Rumpsteak Jäger Art (200 g) mit Pommes und Salat",
        22,
        "Rumpsteak Jäger 200 g mit Pommes und Salat"
      ],
      [
        "Pizza Salami",
        8.5,
        "Pizza Salami"
      ],
      [
        "Pizza Margherita",
        6.5,
        "Pizza Margherita"
      ],
      [
        "Pizza Funghi",
        8.5,
        "Pizza Funghi"
      ],
      [
        "Pizza Prosciutto",
        8.5,
        "Pizza Prosciutto"
      ],
      [
        "Pizza Hawaii",
        8.5,
        "Pizza Hawaii"
      ],
      [
        "Pizza Tonno",
        8.5,
        "Pizza Tonno"
      ],
      [
        "Chicken Curry mit Basmatireis",
        13.5,
        "Chicken Curry mit Reis"
      ],
      [
        "Hähnchensalat",
        9.5,
        "Hähnchensalat El Toro"
      ]
    ]
  },
  {
    "id": "dalmacija",
    "name": "Dalmacija",
    "city": "Polch",
    "postcode": "56751",
    "address": "Marktplatz 9",
    "website": "https://dalmacijapolch.wordpress.com/",
    "source": "https://drive.google.com/file/d/16TFoff2G-njttLZVGrkx-MLNNPULjWEm/view?usp=sharing",
    "kind": "Sommerkarte 2026 – historische Preisangaben",
    "match": "dalmacija",
    "historic": true,
    "dishes": [
      [
        "Ćevapčići (6 Stück) mit Pommes und Djuvec-Reis",
        19.9,
        "Ćevapčići mit Pommes und Djuvec-Reis"
      ],
      [
        "Grillteller mit Pommes und Djuvec-Reis",
        23.8,
        "Grillteller mit Pommes und Djuvec-Reis"
      ],
      [
        "Rumpsteak 220 g mit Pommes und Kräuterbutter",
        31.5,
        "Rumpsteak 220 g mit Pommes"
      ],
      [
        "Rumpsteak 320 g mit Pommes und Kräuterbutter",
        34.5,
        "Rumpsteak 320 g mit Pommes"
      ],
      [
        "Schnitzel Wiener Art mit Pommes",
        18.5,
        "Schnitzel Wiener Art mit Pommes"
      ],
      [
        "Cordon Bleu mit Pommes",
        19.9,
        "Cordon Bleu mit Pommes"
      ],
      [
        "Cheeseburger mit Pommes",
        18.2,
        "Cheeseburger mit Pommes"
      ],
      [
        "Tomatensuppe",
        6.2,
        "Tomatencremesuppe"
      ],
      [
        "Lachsfilet mit Kartoffeln",
        26.8,
        "Lachsfilet mit Kartoffeln"
      ]
    ]
  },
  {
    "id": "kebap",
    "name": "Polcher Kebap Haus",
    "city": "Polch",
    "postcode": "56751",
    "address": "Vormaystraße 24",
    "website": "https://www.polcher-kebap-haus.de/",
    "source": "https://www.polcher-kebap-haus.de/",
    "kind": "Online-Bestellpreise",
    "match": "polcher keb",
    "online": true,
    "dishes": [
      [
        "Drehspieß im Fladenbrot",
        8.5,
        "Drehspieß im Fladenbrot"
      ],
      [
        "Drehspießteller mit Pommes und Salat (Beilage gewählt)",
        13.5,
        "Drehspießteller mit Pommes und Salat"
      ],
      [
        "Falafelteller mit Pommes und Salat (Beilage gewählt)",
        12.5,
        "Falafelteller mit Pommes und Salat"
      ],
      [
        "Spaghetti Bologna",
        10.5,
        "Spaghetti Bolognese"
      ],
      [
        "Spaghetti Carbonara (Sahne, Schinken, Ei)",
        11.5,
        "Spaghetti Carbonara mit Sahne und Schinken"
      ],
      [
        "Schnitzel Wiener Art mit Pommes und Salat",
        13,
        "Schnitzel Wiener Art mit Pommes und Salat"
      ],
      [
        "Jägerschnitzel mit Pommes und Salat",
        14.5,
        "Jägerschnitzel mit Pommes und Salat"
      ],
      [
        "Pommes frites",
        3.5,
        "Pommes frites"
      ]
    ]
  },
  {
    "id": "piazza",
    "name": "La Piazza",
    "city": "Mayen",
    "postcode": "56727",
    "address": "Am Brückentor 21",
    "website": "https://lapiazza-mayen.de/",
    "source": "https://lapiazza-mayen.de/wp-content/uploads/2026/02/Ristorante-La-Piazza_Speisekarte-A5.pdf",
    "kind": "Veröffentlichte Speisekarte (PDF)",
    "match": "la piazza",
    "dishes": [
      [
        "Schnitzel Wiener Art mit Pommes und Salat",
        17,
        "Schnitzel Wiener Art mit Pommes und Salat"
      ],
      [
        "Jägerschnitzel mit Pommes und Salat",
        19.5,
        "Jägerschnitzel mit Pommes und Salat"
      ],
      [
        "Pizza Salami",
        11,
        "Pizza Salami"
      ],
      [
        "Pizza Margherita",
        9,
        "Pizza Margherita"
      ],
      [
        "Pizza Hawaii",
        13,
        "Pizza Hawaii"
      ],
      [
        "Spaghetti Bolognese",
        14,
        "Spaghetti Bolognese"
      ],
      [
        "Spaghetti Carbonara",
        15,
        "Spaghetti Carbonara"
      ],
      [
        "Penne Arrabbiata",
        13,
        "Penne Arrabbiata"
      ],
      [
        "Lasagne al Forno",
        13,
        "Lasagne al Forno mit Schinken"
      ],
      [
        "Hähnchenbrust mit Pommes und Salat",
        19,
        "Hähnchenbrust mit Pommes und Salat"
      ],
      [
        "Bistecca Griglia mit Rosmarinkartoffeln und Gemüse",
        29,
        "Rumpsteak mit Rosmarinkartoffeln und Gemüse"
      ],
      [
        "Tomatensuppe",
        6.5,
        "Tomatencremesuppe"
      ]
    ]
  },
  {
    "id": "lenchen",
    "name": "Café Tante Lenchen",
    "city": "Lahnstein",
    "postcode": "56112",
    "address": "Auf Ahl 2",
    "website": "https://tante-lenchen.odpc.de/",
    "source": "https://tante-lenchen.odpc.de/speisekarte/",
    "kind": "Winterkarte ab 1.11.2026",
    "match": "tante lenchen",
    "dishes": [
      [
        "Schweineschnitzel Wiener Art mit Pommes und Salat",
        18.5,
        "Schnitzel Wiener Art mit Pommes und Salat"
      ],
      [
        "Schweineschnitzel mit Schmorzwiebeln und Pommes, Salat",
        18.5,
        "Zwiebelschnitzel mit Pommes und Salat"
      ],
      [
        "Schweineschnitzel mit Jalapeño, Paprika, Pommes und Salat",
        18.5,
        "Paprikaschnitzel mit Pommes und Salat"
      ],
      [
        "Schweineschnitzel mit Champignons, Pommes und Salat",
        19.5,
        "Jägerschnitzel mit Pommes und Salat"
      ],
      [
        "Zürcher Kalbsgeschnetzeltes mit Rösti und Salat",
        21.5,
        "Zürcher Geschnetzeltes mit Rösti und Salat"
      ],
      [
        "Schweinebraten mit Semmelknödel und Rotkohl",
        18.5,
        "Schweinebraten mit Semmelknödel und Rotkohl"
      ],
      [
        "Semmelknödel in Champignon-Cognac-Sahnesauce",
        14.5,
        "Semmelknödel in Pilzrahm"
      ],
      [
        "Kartoffelauflauf mit Brokkoli und Blumenkohl",
        16.5,
        "Kartoffelauflauf mit Brokkoli und Blumenkohl"
      ],
      [
        "Kürbis-Ingwer-Suppe",
        9.5,
        "Kürbis-Ingwer-Suppe"
      ],
      [
        "Gulaschsuppe",
        10.5,
        "Gulaschsuppe"
      ],
      [
        "Maronensuppe",
        9.5,
        "Maronensuppe"
      ]
    ]
  }
];
const Q=(name,g,price,loss=0)=>ingredient(name,g,price,loss);
const fries=()=>Q('Pommes frites',200,2.4,5), sideSalad=()=>Q('Beilagensalat mit Dressing',120,4.2,10),
 oil=()=>Q('Öl und Gewürze',20,5), rice=()=>Q('Djuvec-Reis, gekocht',170,2.5);
const schnitzel=(salad=true,extra=[])=>[Q('Schweineschnitzel',200,9.5,5),Q('Panade und Ei',65,3.8),oil(),fries(),...(salad?[sideSalad()]:[]),...extra];
const steak=(g,salad=true,veg=false,extra=[])=>[Q('Rumpsteak',g,22,10),veg?Q('Rosmarinkartoffeln',230,2.5,10):fries(),...(veg?[Q('Gemüse',150,3.5,10)]:salad?[sideSalad()]:[]),Q('Kräuterbutter',30,8),oil(),...extra];
const pizza=(extra=[])=>[Q('Pizzateig',250,1.8),Q('Tomatensauce',90,2.5),Q('Käse',110,8),...extra];
const burger=(g=150)=>[Q('Rindfleischpatty',g,10,5),Q('Briochebrötchen',85,4),Q('Käse',g>200?60:30,8),Q('Salat, Zwiebeln, Sauce, Gurken',100,6),fries()];
const kebap=(plate=false,veggie=false)=>[Q(veggie?'Falafel':'Drehspießfleisch (Annahme)',plate?180:140,veggie?6:9,8),Q('Salat, Gemüse, Sauce',120,4.5),plate?fries():Q('Fladenbrot',100,3),oil()];
const quickRecipes={
 'Schnitzel Wiener Art mit Pommes und Salat':[16,schnitzel()],
 'Schnitzel Wiener Art mit Pommes':[16,schnitzel(false)],
 'Jägerschnitzel mit Pommes und Salat':[18,schnitzel(true,[Q('Champignons und Rahmsauce',150,5,8)])],
 'Paprikaschnitzel mit Pommes und Salat':[18,schnitzel(true,[Q('Paprika-Tomatensauce',140,4,8)])],
 'Zwiebelschnitzel mit Pommes und Salat':[18,schnitzel(true,[Q('Röstzwiebeln und Sauce',100,4,10)])],
 'Cordon Bleu mit Pommes und Salat':[19,schnitzel(true,[Q('Schinken und Käse',85,9)])],
 'Cordon Bleu mit Pommes':[19,schnitzel(false,[Q('Schinken und Käse',85,9)])],
 'Rumpsteak 250 g mit Pommes und Salat':[19,steak(250)],
 'Rumpsteak mit Pommes und Salat':[19,steak(200)],
 'Rumpsteak Jäger 200 g mit Pommes und Salat':[20,steak(200,true,false,[Q('Champignons und Zwiebeln',120,4.5,8)])],
 'Rumpsteak 220 g mit Pommes':[19,steak(220,false)],
 'Rumpsteak 320 g mit Pommes':[21,steak(320,false)],
 'Rumpsteak mit Rosmarinkartoffeln und Gemüse':[20,steak(250,false,true)],
 'Hähnchenbrust mit Pommes und Salat':[16,[Q('Hähnchenbrust',210,10,8),fries(),sideSalad(),oil()]],
 'Schweinefilet in Pilzrahm mit Spätzle und Salat':[20,[Q('Schweinefilet',220,13,8),Q('Spätzle, gekocht',200,2.5),Q('Pilzrahmsauce',150,5,8),sideSalad(),oil()]],
 'Schweinebraten mit Semmelknödel und Rotkohl':[18,[Q('Schweinebraten',220,10,12),Q('Semmelknödel',200,3),Q('Rotkohl',180,2.5),Q('Bratensauce',100,4)]],
 'Currywurst mit Pommes':[10,[Q('Bratwurst',180,7.5,5),fries(),Q('Currysauce',100,3.5),oil()]],
 'Pizza Salami':[14,pizza([Q('Salami',65,12)])],
 'Pizza Margherita':[12,pizza([Q('Basilikum und Öl',15,8)])],
 'Pizza Funghi':[13,pizza([Q('Champignons',100,4,5)])],
 'Pizza Prosciutto':[13,pizza([Q('Kochschinken',80,8)])],
 'Pizza Hawaii':[13,pizza([Q('Kochschinken',80,8),Q('Ananas',100,3)])],
 'Pizza Tonno':[14,pizza([Q('Thunfisch',90,12),Q('Zwiebeln',50,2)])],
 'Spaghetti Bolognese':[13,[Q('Pasta trocken',125,2.3),Q('Hackfleisch',120,10.5,5),Q('Tomaten und Gemüse',200,2.8,8),Q('Parmesan und Öl',30,12)]],
 'Spaghetti Carbonara':[13,[Q('Pasta trocken',125,2.3),Q('Speck',75,12),Q('Ei',60,4),Q('Hartkäse',40,16)]],
 'Spaghetti Carbonara mit Sahne und Schinken':[13,[Q('Pasta trocken',125,2.3),Q('Kochschinken',90,8),Q('Ei',60,4),Q('Sahne',100,4.5)]],
 'Penne Arrabbiata':[11,[Q('Penne trocken',125,2.3),Q('Tomatensauce',200,2.5),Q('Knoblauch, Chili und Olivenöl',30,7)]],
 'Lasagne al Forno':[16,[Q('Nudelplatten',120,3),Q('Hackfleisch',130,10.5,5),Q('Tomatensauce',150,2.5),Q('Béchamelsauce',110,4),Q('Käse',65,8)]],
 'Lasagne al Forno mit Schinken':[16,[Q('Nudelplatten',120,3),Q('Hackfleisch',110,10.5,5),Q('Tomatensauce',150,2.5),Q('Béchamelsauce',110,4),Q('Kochschinken',40,8),Q('Käse',65,8)]],
 'Cheeseburger mit Pommes':[15,burger()],
 'Double Cheeseburger mit Pommes':[17,burger(300)],
 'Drehspieß im Fladenbrot':[8,kebap()],
 'Drehspießteller mit Pommes und Salat':[12,kebap(true)],
 'Falafelteller mit Pommes und Salat':[12,kebap(true,true)],
 'Gyrosteller mit Pommes und Salat':[15,[Q('Gyrosfleisch',220,10,8),fries(),sideSalad(),Q('Tzatziki',100,4),oil()]],
 'Ćevapčići mit Pommes und Djuvec-Reis':[16,[Q('Ćevapčići aus gemischtem Hackfleisch',210,10,8),fries(),rice(),Q('Zwiebeln und Ajvar',60,4),oil()]],
 'Grillteller mit Pommes und Djuvec-Reis':[20,[Q('Gemischtes Grillfleisch (Annahme)',320,14,10),fries(),rice(),Q('Zwiebeln und Ajvar',60,4),oil()]],
 'Himmel un Ääd':[16,[Q('Blutwurst',180,9,5),Q('Kartoffelstampf',250,2.5),Q('Apfel',160,2.6,10),Q('Zwiebeln',100,2.5),oil()]],
 'Ochsenbäckchen mit Kartoffelstampf und Möhren':[22,[Q('Ochsenbäckchen',250,18,15),Q('Kartoffelstampf',230,2.5),Q('Möhren',140,2,10),Q('Rotweinjus',120,6)]],
 'Hirschgulasch mit Spätzle und Rotkohl':[22,[Q('Hirschfleisch',230,24,10),Q('Spätzle, gekocht',200,2.5),Q('Rotkohl',160,2.5),Q('Waldpilzsauce',140,5)]],
 'Zürcher Geschnetzeltes mit Rösti und Salat':[19,[Q('Kalbfleisch',200,24,8),Q('Rösti',220,3),Q('Pilze und Rahmsauce',160,5),sideSalad()]],
 'Spinatknödel mit Tomatensugo':[16,[Q('Spinatknödel',270,4.5),Q('Tomatensugo',150,3),Q('Parmesan',30,16)]],
 'Semmelknödel in Pilzrahm':[15,[Q('Semmelknödel',260,3),Q('Champignons',160,4,8),Q('Sahne und Gewürze',120,5),oil()]],
 'Kartoffelauflauf mit Brokkoli und Blumenkohl':[16,[Q('Kartoffeln',260,2,10),Q('Brokkoli und Blumenkohl',200,3.5,10),Q('Sahne',120,4),Q('Käse',70,8)]],
 'Gemischter Salat mit Hähnchenbrust':[12,[Q('Gemischter Salat',250,4,12),Q('Hähnchenbrust',150,10,8),Q('Dressing',45,5),Q('Brot',70,3)]],
 'Hähnchensalat El Toro':[12,[Q('Gemischter Salat',250,4,12),Q('Hähnchenbrust',140,10,8),Q('Käse, Oliven und Ananas',90,6),Q('Dressing',45,5)]],
 'Salat mit Ziegenkäse und Roter Bete':[12,[Q('Blattsalat',200,4,12),Q('Ziegenkäse',100,13),Q('Rote Bete',120,2.5),Q('Dressing',45,5)]],
 'Tomatencremesuppe':[8,[Q('Tomaten',230,2.5,8),Q('Brühe und Sahne',170,3),oil()]],
 'Gulaschsuppe':[9,[Q('Rindfleisch',130,16,8),Q('Paprika, Zwiebeln und Kartoffeln',180,3,10),Q('Brühe und Gewürze',180,2.5)]],
 'Kartoffelsuppe':[8,[Q('Kartoffeln',220,2,10),Q('Suppengemüse, Brühe und Sahne',200,3.5),oil()]],
 'Kürbis-Ingwer-Suppe':[8,[Q('Kürbis',240,3,10),Q('Ingwer, Brühe und Sahne',180,4),oil()]],
 'Maronensuppe':[8,[Q('Maronen',140,9,5),Q('Brühe und Sahne',230,3.5),oil()]],
 'Pommes frites':[6,[Q('Pommes frites',250,2.4,5),oil()]],
 'Chicken Curry mit Reis':[15,[Q('Hähnchenbrust',210,10,8),Q('Basmatireis, gekocht',220,2.5),Q('Currysauce',170,4.5),oil()]],
 'Lachsfilet mit Kartoffeln':[18,[Q('Lachsfilet',200,22,8),Q('Kartoffeln',240,2,10),Q('Butter und Gewürze',25,8)]]
};
function makeQuickDish(model,name=model,price=NaN){
 const rec=quickRecipes[model];
 if(!rec)return makeDish(name,price);
 return{id:++seq,name,price,vat:7,minutes:rec[0],ing:rec[1].map(x=>({...x})),drink:false,estimated:true,confirmed:false};
}
function guestAssessment(d,c){if(!c||!validNumber(d.price,.01))return {key:'gray',label:'Noch nicht bewertbar'};if(d.price<c.low)return {key:'green',label:'Günstig'};if(d.price>c.high)return {key:'red',label:'Eher teuer'};return {key:'orange',label:'Fairer Preis'}}
function guestOverview(d,c){let a=guestAssessment(d,c);return '<div class="guest-numbers">'+metric('Kartenpreis',validNumber(d.price,.01)?eur(d.price):'–')+metric('Fair geschätzt',c?eur(c.target):'–','target')+'</div><div class="guest-grade '+a.key+'"><span aria-hidden="true">●</span> '+a.label+'</div>'+(!c?'<p class="muted guest-hint">Für dieses Gericht fehlt eine passende Rezeptvorlage.</p>':!validNumber(d.price,.01)?'<p class="muted guest-hint">Kartenpreis eingeben, um die Ampel zu sehen.</p>':'')}
function guestExplanation(d,c){if(!c)return '<p>Eine verlässliche Schätzung ist ohne Rezeptannahme nicht möglich. Im Gastronomiemodus können Zutaten ergänzt werden.</p>';let vat=c.target*d.vat/(100+d.vat),profit=c.target-vat-c.cost;return '<p>Geschätzte Zusammensetzung des fairen Preises pro Portion:</p><dl class="guest-costs">'+[['Zutaten',c.goods],['Personal',c.labor],['Energie & Wasser',c.energy],['Miete & sonstige Kosten',c.overhead],['Gewinnreserve',profit],['Umsatzsteuer',vat]].map(([k,v])=>'<div><dt>'+k+'</dt><dd>'+eur(v)+'</dd></div>').join('')+'</dl><p>Faire Orientierungs-Spanne: <b>'+eur(c.low)+' – '+eur(c.high)+'</b>. Modellwerte, keine geprüften Einkaufspreise oder tatsächlichen Kosten dieses Betriebs.</p>'}

let quickContext=null,quickRows=[],quickSelectedRow=null,quickMap=null,quickLayer=null,quickMapRows=[],quickLiveRows=[],quickMapCenter=null,quickMapToken=0,quickLeafletPromise=null,quickLiveBusy=false,quickLiveLast=0,quickLiveCache=new Map(),quickPopupOpen=false;
function restaurantHost(url){try{return new URL(url).hostname.toLowerCase().replace(/^www\./,'')}catch{return ''}}
function sameRestaurantWebsite(r,url){const host=restaurantHost(url);if(!host||!r)return false;const exact=x=>{try{let a=new URL(x),b=new URL(url);a.hash=b.hash='';return a.href===b.href}catch{return false}};if(exact(r.menu)||exact(r.website))return true;if(/(^|\.)(facebook\.com|instagram\.com|google\.com|drive\.google\.com|speisekarte\.de|lieferando\.de|wixsite\.com)$/.test(host))return false;return restaurantHost(r.website)===host}
function menuPrice(raw){const v=String(raw).trim();return /^\d{1,4}(?:[,.]\d{1,2})?$/.test(v)&&Number(v.replace(',','.'))>0?Number(v.replace(',','.')):NaN}
const quickKey=r=>[normalizeSearch(r.name),normalizeSearch(r.city),r.osm||r.address||r.website||''].join('|');
function quickSnapshotMenu(r){
 return quickMenus.find(m=>normalizeSearch(r.name).includes(normalizeSearch(m.match))&&normalizeSearch(r.city)===normalizeSearch(m.city));
}
function quickRowsFromMenu(m){
 return m.dishes.map(([name,price,model],i)=>({id:'m'+i,name,price,model,source:m.source,kind:m.kind,historic:!!m.historic,online:!!m.online,checked:'29.12.2026'}));
}
function quickClearPrice(){quickDish=null;quickSelectedRow=null;$('quickFallback').hidden=true;$('quickFallbackDish').value='';const p=$('quickPrice'),n=$('quickPriceNote');p.value='';p.placeholder='Preis eingeben';n.textContent='';n.hidden=true;updateQuick()}
function updateQuick(){
 const out=$('quickOverview'),breakdown=$('quickBreakdown');
 if(!quickDish){$('quickFallback').hidden=true;out.innerHTML='<div class="guest-numbers">'+metric('Kartenpreis','–')+metric('Fair geschätzt','–','target')+'</div><p class="muted">Wähle ein Gericht aus.</p>';breakdown.innerHTML='';return}
 let raw=$('quickPrice').value.trim();quickDish.price=menuPrice(raw);let c=calculate(quickDish);
 out.innerHTML=guestOverview(quickDish,c);if(raw&&!Number.isFinite(quickDish.price))out.innerHTML+='<p class="muted guest-hint">Bitte einen gültigen Preis eingeben, z. B. 19,90.</p>';if(quickDish.comparisonModel)out.innerHTML+='<p class="muted guest-hint">Vergleichsgericht: '+esc(quickDish.comparisonModel)+' (Rezeptannahme).</p>';
 if(quickSelectedRow?.historic&&validNumber(quickDish.price,.01))out.innerHTML+='<p class="muted guest-hint">Vergleich mit historischem Kartenpreis; kein aktueller Restaurantpreis bestätigt.</p>';
 $('quickFallback').hidden=!!quickDish.ing.length&&!quickDish.comparisonModel;breakdown.innerHTML=guestExplanation(quickDish,c)+(quickDish.ing.length?'<p class="muted"><b>Angenommene Portion:</b> '+quickDish.ing.map(i=>esc(i.name)+' '+Math.round(i.g)+' g').join(' · ')+'</p>':'');
}
function quickShowRows(preserve=false){
 const select=$('quickDish'),old=preserve?select.value:'';
 let options='<option value="">Gericht auswählen</option>';
 if(!quickContext){options+=Object.entries(quickGroups).map(([group,names])=>'<optgroup label="'+esc(group)+'">'+names.map(n=>'<option>'+esc(n)+'</option>').join('')+'</optgroup>').join('');}
 else{for(const [prefix,group] of [['m','Geprüfte Kartenauswahl'],['i','Automatisch erkannte Kartenpositionen']]){let rows=quickRows.filter(r=>r.id.startsWith(prefix));if(rows.length)options+='<optgroup label="'+group+'">'+rows.map(r=>'<option value="'+esc(r.id)+'">'+esc(r.name)+' · '+eur(r.price)+(r.historic?' (ältere Karte)':'')+'</option>').join('')+'</optgroup>'}}
 select.innerHTML=options;select.disabled=!!quickContext&&!quickRows.length;
 if(old&&Array.from(select.options).some(o=>o.value===old))select.value=old;
 else{select.value='';quickClearPrice()}
}
function quickShowSource(row){
 const note=$('quickPriceNote');note.hidden=!row;note.replaceChildren();
 if(!row)return;
 const msg=row.historic?'Veröffentlichter älterer Kartenpreis: '+eur(row.price)+' · heutige Gültigkeit nicht bestätigt.':row.online?'Online-Bestellpreis: '+eur(row.price)+' · Preis vor Ort kann abweichen.':row.imported?'Automatisch erkannt: '+eur(row.price)+' · bitte auf der Originalkarte prüfen.':'Veröffentlichter Kartenpreis: '+eur(row.price)+' · Gültigkeit vor Ort prüfen.';
 note.append(document.createTextNode(msg+' '));
 if(row.source){const a=document.createElement('a');a.href=row.source;a.target='_blank';a.rel='noopener';a.textContent='Originalkarte ↗';note.append(a)}
}
function quickChooseDish(){
 const value=$('quickDish').value;quickClearPrice();if(!value)return;
 const row=quickContext?quickRows.find(x=>x.id===value):null;
 if(quickContext&&!row)return;
 if(row?.dish){quickDish={...row.dish,id:++seq,ing:row.dish.ing.map(x=>({...x})),price:row.price}}
 else quickDish=makeQuickDish(row?.model||value,row?.name||value);
 quickSelectedRow=row||null;
 if(row){$('quickPrice').value=row.price.toFixed(2).replace('.',',');quickShowSource(row)}
 updateQuick();
}
function quickOwnPrice(){
 quickContext=null;quickRows=[];quickSelectedRow=null;$('quickActiveRestaurant').textContent='Eigener Preis (ohne Restaurant)';$('quickMenuInfo').hidden=true;$('quickMenuInfo').replaceChildren();$('quickFullMenu').hidden=true;$('quickMenu').value='';$('quickImportInfo').textContent='';quickShowRows();
}
function quickBeginRestaurant(r){
 const snap=quickSnapshotMenu(r);quickContext={restaurant:r,snapshot:snap};quickRows=snap?quickRowsFromMenu(snap):[];quickClearPrice();
 $('quickActiveRestaurant').textContent=r.name+(r.city?' · '+r.city:'');
 const info=$('quickMenuInfo');info.hidden=false;info.replaceChildren();
 if(snap){info.append(document.createTextNode(snap.kind+' · geprüft 29.12.2026 · '));const a=document.createElement('a');a.target='_blank';a.rel='noopener';a.href=snap.source;a.textContent='Originalspeisekarte öffnen ↗';info.append(a)}
 else info.textContent='Speisekarte für das ausgewählte Restaurant wird gesucht.';
 $('quickImportInfo').textContent=quickRows.length?quickRows.length+' belegte Kartenpositionen sofort verfügbar. Vollständige Karte wird gesucht.':'Warte auf lesbare Preispositionen. Bei Bedarf Website oder Menüdatei angeben.';
 $('quickFullMenu').hidden=!(r.menu||r.website);quickShowRows();
 quickMapOptions(quickMapRows);
}
function quickIngestMenu(found,source,note='',partial=false){
 if(!found.length)return;
 if(!quickContext){const name=source?new URL(source).hostname:'Eigene Speisekarte';quickContext={restaurant:{name},snapshot:null};$('quickActiveRestaurant').textContent=name;quickMapOptions(quickMapRows)}
 const snap=quickContext.snapshot,historic=!!(snap?.historic&&source===snap.source)||/Sommerkarte|Sommer 2026|Gültigkeit.*nicht bestätigt|historisch/i.test(note);
 const original=quickRows.filter(x=>x.id.startsWith('m')),seen=new Set(original.map(r=>normalizeSearch(r.name)+'|'+r.price));let incoming=[];
 for(const d of found){if(!validNumber(d.price,.01))continue;let key=normalizeSearch(d.name)+'|'+d.price;if(seen.has(key))continue;seen.add(key);incoming.push({id:'i'+incoming.length,name:d.name,price:d.price,dish:d,source,kind:'Automatisch erkannte Karte',historic,online:!!(snap?.online&&source===snap.source),imported:true})}
 const previous=quickSelectedRow;
 quickRows=[...original,...incoming];
 const keep=!!previous&&quickRows.some(r=>r.id===previous.id&&r.name===previous.name&&r.price===previous.price);
 if(!snap){const info=$('quickMenuInfo');info.hidden=false;info.replaceChildren();if(source){info.append(document.createTextNode('Originalkarte automatisch gelesen · '+todayDE()+' · '));const a=document.createElement('a');a.href=source;a.target='_blank';a.rel='noopener';a.textContent='Quelle öffnen ↗';info.append(a)}else info.textContent='Eigene Speisekarte gelesen.';if(historic)info.append(document.createTextNode(' · Gültigkeit nicht bestätigt.'))}
 $('quickImportInfo').textContent=quickRows.length+' auswählbare Preispositionen'+(partial?' (teilweise erkannt)':'')+'. Automatisch erkannte Positionen mit der Originalkarte vergleichen.';
 quickShowRows(keep);
}
function quickLocalMenu(found,partial=false){
 quickContext=null;quickRows=[];quickSelectedRow=null;quickClearPrice();$('quickFullMenu').hidden=true;quickIngestMenu(found,null,'',partial);
}
function quickProgressMenu(found,options){
 if(!found.length||!options.online||!options.source||!options.quickContext||quickContext!==options.quickContext)return false;
 quickIngestMenu(found,options.source,options.note||'',true);
 $('quickImportInfo').textContent=quickRows.length+' Preispositionen bereits verfügbar – weitere Seiten werden gelesen. Du kannst jetzt schon ein Gericht auswählen.';
 return true;
}
function quickRestoreSourceFailure(message){if(!quickContext)return;$('quickImportInfo').textContent=(quickRows.length?quickRows.length+' belegte Kartenpositionen verfügbar. ':'')+message}
function quickCoords(url){try{let u=new URL(url),p=decodeURIComponent(u.href),a=p.match(/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/)||p.match(/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/);if(!a)return null;let y=Number(a[1]),x=Number(a[2]);return Math.abs(y)<=90&&Math.abs(x)<=180?[y,x]:null}catch{return null}}
function quickMapOptions(rows){
 quickMapRows=rows.slice(0,120);const select=$('quickMenu'),current=quickContext?.restaurant;
 select.innerHTML='<option value="">Eigenen Preis prüfen (ohne Restaurant)</option>'+quickMapRows.map((r,i)=>'<option value="'+i+'">'+esc(r.name+(r.city?' · '+r.city:'')+(r.approxCity?' (Ort, Pin ungefähr)':''))+'</option>').join('');
 let i=current?quickMapRows.findIndex(r=>quickKey(r)===quickKey(current)):-1;
 if(i>=0)select.value=String(i);else if(current){const o=document.createElement('option');o.value='selected';o.textContent=current.name+' (ausgewählt)';select.append(o);select.value='selected'}else select.value='';
 $('quickMapCount').textContent=rows.length+' Gastronomiebetriebe'+(rows.length>120?' · 120 nächste angezeigt':'')+' · '+quickMapRows.filter(r=>Array.isArray(r.coords)&&!r.approxCity).length+' genaue Restaurantstandorte (nahe Orte gruppiert). Ungefähre Standorte nur in der Liste.';
}
function quickLoadLeaflet(){
 if(window.L)return Promise.resolve(window.L);
 if(!quickLeafletPromise)quickLeafletPromise=new Promise((resolve,reject)=>{
  const css=document.createElement('link'),js=document.createElement('script');css.rel='stylesheet';css.href='https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';css.integrity='sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=';css.crossOrigin='anonymous';js.src='https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';js.integrity='sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=';js.crossOrigin='anonymous';
  let loaded=0;const done=()=>{if(++loaded===2)resolve(window.L)};css.onload=done;js.onload=done;css.onerror=js.onerror=()=>reject(Error('Karte konnte nicht geladen werden. Die dynamische Restaurantliste bleibt verfügbar.'));document.head.append(css,js);
 }).catch(e=>{quickLeafletPromise=null;throw e});return quickLeafletPromise;
}
function quickChooseRestaurant(r){if(!r)return;if(menuBusy||busy){$('quickImportInfo').textContent='Eine Speisekarte wird gerade gelesen. Bitte kurz warten.';return}selectRestaurant(r,true)}
function quickClusterRows(rows,project){
 const points=rows.filter(r=>Array.isArray(r.coords)&&!r.approxCity).map(r=>({r,p:project(r.coords)}));
 const parents=points.map((_,i)=>i);
 const root=i=>{while(parents[i]!==i){parents[i]=parents[parents[i]];i=parents[i]}return i};
 for(let i=0;i<points.length;i++)for(let j=i+1;j<points.length;j++)if(Math.hypot(points[i].p.x-points[j].p.x,points[i].p.y-points[j].p.y)<38){parents[root(i)]=root(j)}
 const groups=new Map();points.forEach((v,i)=>{const k=root(i);if(!groups.has(k))groups.set(k,[]);groups.get(k).push(v.r)});
 return [...groups.values()];
}
function quickRenderPins(center,rows){
 quickMapOptions(rows);
 if(!quickMap||!quickLayer)return;
 quickLayer.clearLayers();
 const groups=quickClusterRows(quickMapRows,coords=>quickMap.latLngToLayerPoint(coords));
 for(const list of groups){
  const count=list.length,lat=list.reduce((n,r)=>n+r.coords[0],0)/count,lon=list.reduce((n,r)=>n+r.coords[1],0)/count;
  const title=count===1?list[0].name:'Restaurants: '+list.map(r=>r.name).join(' · ');
  const pin=window.L.marker([lat,lon],{icon:window.L.divIcon({className:'tf-map-pin'+(count>1?' tf-map-cluster':''),html:'<span>'+(count>1?String(count):'🍴')+'</span>',iconSize:[30,30],iconAnchor:[15,15]}),title,alt:title,keyboard:true}).addTo(quickLayer);pin.getElement()?.setAttribute('aria-label',title);
  pin.on('click',()=>{let box=document.createElement('div');box.className='tf-map-options';
   if(count>1){let headline=document.createElement('strong');headline.textContent=count+' Restaurants an nahen Standorten';box.append(headline)}
   for(const r of list){let row=document.createElement('div'),strong=document.createElement('strong'),p=document.createElement('p'),b=document.createElement('button');strong.textContent=r.name;p.textContent=[r.address,r.city].filter(Boolean).join(' · ');b.type='button';b.textContent=r.name+' auswählen';b.className='tf-map-select';b.onclick=()=>{quickMap.closePopup();quickChooseRestaurant(r)};row.append(strong,p,b);box.append(row)}
   pin.bindPopup(box,{maxHeight:280,minWidth:190}).openPopup();
  });
 }
}
async function quickRefreshMap(center,includeLive=true){
 const token=++quickMapToken,rad=Number($('quickRadius').value)||5;
 try{const data=await directory();if(token!==quickMapToken)return;let rows=nearbyRows(data.restaurants,center,rad);if(includeLive&&quickLiveRows.length){const ext=nearbyRows(quickLiveRows,center,rad);for(const r of ext){let match=rows.findIndex(x=>normalizeSearch(x.name)===normalizeSearch(r.name)&&distanceKm(x.coords,r.coords)<1);if(match>=0&&rows[match].approxCity){rows[match]={...rows[match],coords:r.coords,distance:distanceKm(center,r.coords),approxCity:false,source:rows[match].source+' · genaue OSM-Lage'}}else if(match<0)rows.push(r)}rows.sort((a,b)=>a.distance-b.distance)}quickRenderPins(center,rows);if(!rows.length)$('quickMapCount').textContent='Keine Treffer im vorhandenen Verzeichnis. Karte verschieben oder zusätzliche OSM-Suche nutzen.'}catch(e){if(token===quickMapToken)$('quickMapCount').textContent='Verzeichnis derzeit nicht lesbar: '+e.message}
}
async function quickOpenMap(center,label){
 quickMapCenter=center;
 if(label)$('quickLocation').value=label;
 $('quickMapCount').textContent='Restaurants in der Umgebung werden geladen …';
 // The local list is available even if the map tile/library provider fails.
 await quickRefreshMap(center);
 $('quickMap').hidden=false;
 try{const L=await quickLoadLeaflet();if(!quickMap){quickMap=L.map('quickMap',{scrollWheelZoom:false,tap:true}).setView(center,13);L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap-Mitwirkende</a>'}).addTo(quickMap);quickLayer=L.layerGroup().addTo(quickMap);quickMap.on('popupopen',()=>{quickPopupOpen=true});quickMap.on('popupclose',()=>{quickPopupOpen=false});quickMap.on('moveend',()=>{if(quickPopupOpen)return;const p=quickMap.getCenter();quickMapCenter=[p.lat,p.lng];quickRefreshMap(quickMapCenter)});}
 else quickMap.setView(center,13);
 quickMap.invalidateSize();await quickRefreshMap(center);
 $('quickMapExtra').hidden=false;
 }catch(e){$('quickMap').hidden=true;$('quickMapCount').textContent+=' '+e.message}
}
let quickDEPromise=null;
function quickDECenter(rows,loc){
 const parts=normalizeSearch(loc).split(' '),zip=parts.find(x=>/^\d{5}$/.test(x))||'',city=parts.filter(x=>!/^\d{5}$/.test(x)).join(' ');
 if(!zip&&!city)return null;
 let found=rows.filter(r=>(!zip||r[0]===zip)&&(!city||normalizeSearch(r[1])===city));
 if(!found.length)return null;
 const ys=found.map(r=>r[3]).sort((a,b)=>a-b),xs=found.map(r=>r[4]).sort((a,b)=>a-b);
 const center=[ys[Math.floor(ys.length/2)],xs[Math.floor(xs.length/2)]];
 if(!zip&&found.some(r=>distanceKm(center,[r[3],r[4]])>50))return null;
 return center;
}
async function quickPlaceDE(loc){
 if(!quickDEPromise)quickDEPromise=fetch('locations-de.json.gz?v=20261229-16').then(async r=>{if(!r.ok)throw Error('Deutschland-Ortsverzeichnis nicht verfügbar');let bytes=new Uint8Array(await r.arrayBuffer());if(bytes[0]===31&&bytes[1]===139){if(typeof DecompressionStream==='undefined')throw Error('Dieser Browser unterstützt das komprimierte Ortsverzeichnis nicht');bytes=new Uint8Array(await new Response(new Blob([bytes]).stream().pipeThrough(new DecompressionStream('gzip'))).arrayBuffer())}return JSON.parse(new TextDecoder().decode(bytes)).rows}).catch(e=>{quickDEPromise=null;throw e});
 return quickDECenter(await quickDEPromise,loc);
}
async function quickFindLocation(){
 let loc=$('quickLocation').value.trim();if(!loc){$('quickMapCount').textContent='Ort oder PLZ eingeben.';return}
 $('quickFindMap').disabled=true;
 try{const data=await directory();let center=placeCenter(data,loc);if(!center)center=await quickPlaceDE(loc);if(!center){$('quickMapCount').textContent='Ort nicht eindeutig gefunden. Bitte PLZ verwenden oder Google-Maps-Teilen-Link einfügen.';return}
 await quickOpenMap(center,loc);if(!quickMapRows.length&&quickMap)await quickMoreOSM();
 }catch(e){$('quickMapCount').textContent='Standortsuche nicht möglich: '+e.message+'. Google Maps oder direkten Website-Link verwenden.'}finally{$('quickFindMap').disabled=false}
}
function quickGeo(){if(!navigator.geolocation){$('quickMapCount').textContent='Standort nicht verfügbar. Ort eingeben.';return}if(!window.confirm('Standort für die Kartenansicht verwenden? Beim Laden von Kartenkacheln wird der Kartenausschnitt an OpenStreetMap übermittelt.'))return;navigator.geolocation.getCurrentPosition(p=>quickOpenMap([Math.round(p.coords.latitude*1000)/1000,Math.round(p.coords.longitude*1000)/1000],'Mein Standort'),()=>{$('quickMapCount').textContent='Standort nicht freigegeben. Ort eingeben.'},{timeout:12000,enableHighAccuracy:false,maximumAge:60000})}
async function quickMoreOSM(){
 if(quickLiveBusy||!quickMapCenter)return;
 const c=quickMapCenter.map(v=>Math.round(v*100)/100),key=c.join(',');
 if(quickLiveCache.has(key)){quickLiveRows=quickLiveCache.get(key);return quickRefreshMap(quickMapCenter)}
 if(Date.now()-quickLiveLast<15000){$('quickMapCount').textContent='Bitte 15 Sekunden bis zur nächsten öffentlichen Kartenabfrage warten.';return}
 quickLiveBusy=true;quickLiveLast=Date.now();$('quickMapExtra').disabled=true;$('quickMapCount').textContent='Zusätzliche öffentliche OSM-Einträge im Umkreis von 3 km werden geladen …';
 try{const q='[out:json][timeout:12];nwr["amenity"~"^(restaurant|cafe|fast_food|pub|biergarten)$"]["name"](around:3000,'+c.join(',')+');out center 120;';
  const res=await fetch('https://overpass-api.de/api/interpreter?data='+encodeURIComponent(q),{signal:AbortSignal.timeout(20000)});if(!res.ok)throw Error('HTTP '+res.status);const data=await res.json();quickLiveRows=(data.elements||[]).flatMap(e=>{let t=e.tags||{},lat=e.lat??e.center?.lat,lon=e.lon??e.center?.lon;if(!t.name||!Number.isFinite(lat)||!Number.isFinite(lon))return [];return [{name:t.name,city:t['addr:city']||'',postcode:t['addr:postcode']||'',address:[t['addr:street'],t['addr:housenumber']].filter(Boolean).join(' '),website:asWebURL(t.website||t['contact:website'])||'',menu:asWebURL(t['website:menu']||t['menu:website'])||'',coords:[lat,lon],osm:e.type+'/'+e.id,category:t.amenity,source:'OpenStreetMap – öffentliche Live-Abfrage'}]});quickLiveCache.set(key,quickLiveRows);await quickRefreshMap(quickMapCenter)
 }catch(e){$('quickMapCount').textContent='Öffentliche OSM-Abfrage derzeit nicht verfügbar ('+e.message+'). Vorhandene Karte, Google Maps und Website-Link können weiter genutzt werden.'}finally{quickLiveBusy=false;$('quickMapExtra').disabled=false}
}
async function quickFindLink(){
 const raw=$('quickMapLink').value.trim();if(!raw){$('quickMapCount').textContent='Restaurantname, Google-Maps-Teilen-Link oder Website eingeben.';return}
 if(menuBusy||busy){$('quickImportInfo').textContent='Bitte laufende Menüanalyse abwarten.';return}
 const url=asWebURL(raw);$('quickFindLink').disabled=true;
 try{
  if(url&&!isGoogleLink(url)){let r=quickContext?.restaurant;if(!sameRestaurantWebsite(r,url)){r={name:new URL(url).hostname,city:'',website:url};quickBeginRestaurant(r);dishes=[];resetGuestFilter();render();$('menuLinks').replaceChildren()}selectedRestaurant=r;$('restaurantName').value=r.name;$('selectedRestaurant').hidden=false;$('selectedRestaurant').textContent='Ausgewählt: '+r.name;$('menuURL').value=url;await loadMenu(url,true,true);return}
  let name=raw,center=null;if(url){let resolved=url;name=mapsName(resolved);center=quickCoords(resolved);if(!name){let response=await fetch('inspect.php?kind=maps&url='+encodeURIComponent(url),{cache:'no-store'}),data=await response.json();if(!response.ok||data.error)throw Error(data.error||'Maps-Link nicht auflösbar');resolved=data.url;name=mapsName(resolved);center=quickCoords(resolved)}if(!name)throw Error('Der Maps-Link enthält keinen eindeutig lesbaren Restaurantnamen. Bitte Website oder Namen eingeben.')}
  const data=await directory();let matches=rankRestaurants(data.restaurants,name,$('quickLocation').value);if(center){matches=matches.filter(r=>Array.isArray(r.coords)&&distanceKm(r.coords,center)<4).sort((a,b)=>distanceKm(a.coords,center)-distanceKm(b.coords,center))}
  const exact=matches.filter(r=>normalizeSearch(r.name)===normalizeSearch(name)||normalizeSearch(name).includes(normalizeSearch(r.name)));
  if(url&&exact.length===1){const r=exact[0];if(Array.isArray(r.coords))await quickOpenMap(r.coords);quickChooseRestaurant(r);return}
  if(matches.length){if(center||matches[0]?.coords)await quickOpenMap(center||matches[0].coords);quickMapOptions(matches);$('quickMapCount').textContent=matches.length+' Namens-Treffer – passendes Restaurant wählen.';return}
  if(url){if(center)await quickOpenMap(center);selectedRestaurant={name,coords:center};quickBeginRestaurant(selectedRestaurant);$('quickImportInfo').textContent='Restaurant aus Maps übernommen. Keine öffentliche Website im Verzeichnis: Website oder Menüdatei angeben.';return}
  $('quickMapCount').textContent='Kein eindeutiger Namens-Treffer. Google Maps öffnen, Restaurant teilen oder Website einfügen.';
 }catch(e){$('quickMapCount').textContent=e.message}finally{$('quickFindLink').disabled=false}
}
function initQuick(){
 $('quickMenu').innerHTML='<option value="">Eigenen Preis prüfen (ohne Restaurant)</option>';
 $('quickMenu').onchange=()=>{const v=$('quickMenu').value;if(v==='')quickOwnPrice();else if(v!=='selected')quickChooseRestaurant(quickMapRows[Number(v)])};
 $('quickDish').onchange=quickChooseDish;
 $('quickFallbackDish').innerHTML='<option value="">Ähnliches Gericht auswählen</option>'+quickPresets.map(n=>'<option>'+esc(n)+'</option>').join('');
 $('quickFallbackDish').onchange=()=>{if(!quickDish)return;let model=$('quickFallbackDish').value;if(!model){let price=$('quickPrice').value;quickChooseDish();$('quickPrice').value=price;updateQuick();return}let price=menuPrice($('quickPrice').value),name=quickDish.name;quickDish=makeQuickDish(model,name,price);quickDish.comparisonModel=model;updateQuick()};
 $('quickPrice').oninput=()=>{if(quickSelectedRow){quickSelectedRow={...quickSelectedRow,historic:false};$('quickPriceNote').hidden=false;$('quickPriceNote').textContent='Eigene Preiseingabe · ursprüngliche Angaben siehe Originalkarte.'}updateQuick()};
 $('quickForm').onsubmit=e=>{e.preventDefault();updateQuick();$('quickOverview').focus()};
 $('quickFindMap').onclick=quickFindLocation;$('quickGeoMap').onclick=quickGeo;$('quickMapExtra').onclick=quickMoreOSM;
 $('quickRadius').onchange=()=>{if(quickMapCenter)quickRefreshMap(quickMapCenter)};
 $('quickLocation').onkeydown=e=>{if(e.key==='Enter'){e.preventDefault();quickFindLocation()}};
 $('quickFindLink').onclick=quickFindLink;
 $('quickMapLink').onkeydown=e=>{if(e.key==='Enter'){e.preventDefault();quickFindLink()}};
 $('quickOpenGoogle').onclick=()=>window.open('https://www.google.com/maps/search/?api=1&query='+encodeURIComponent('Restaurants '+$('quickLocation').value),'_blank','noopener');
 $('quickFullMenu').onclick=()=>{const r=quickContext?.restaurant;if(r&&(r.menu||r.website))loadMenu(r.menu||r.website,true,true)};
 quickOwnPrice();
}
function field(label,key,v,type='number',extra=''){return '<label>'+label+'<input data-field="'+key+'" type="'+type+'" value="'+esc(v)+'" '+extra+'></label>'}
function ingredientHTML(i,index){return '<div class="ingredient" data-index="'+index+'">'+field('Zutat','name',i.name,'text')+field('Gramm netto','g',i.g,'number','min="0" step="1"')+field('€/kg netto','price',i.price,'number','min="0" step=".01"')+field('Verlust %','loss',i.loss,'number','min="0" max="99" step="1"')+'<label class="widesource">Preisquelle / Beleg<input data-field="source" placeholder="Angebot / Rechnung" value="'+esc(i.source)+'"></label><label>Preisdatum<input data-field="date" type="date" value="'+esc(i.date)+'"></label><label>Gültig bis (optional)<input data-field="until" type="date" value="'+esc(i.until)+'"></label><button class="remove" data-action="removeIng" title="Zutat löschen">×</button><span class="ingredient-cost" aria-label="Zutatenkosten pro Portion"></span><div class="price-actions"><span class="source-badge"></span><a class="price-search" target="_blank" rel="noopener">Aktuelle Angebote suchen</a><button class="secondary" data-action="pricePanel">Produktlink prüfen</button></div><div class="price-check" hidden><label>Öffentlicher Produktlink<input class="price-url-input" type="url" placeholder="https://…"></label><button class="secondary" data-action="checkPrice">Preis jetzt abrufen</button><div class="price-result" role="status"></div></div></div>'}
function dishHTML(d){return '<article class="dish" data-id="'+d.id+'"><div class="dish-title"><h3>'+esc(d.name||'Neues Gericht')+'</h3><button data-business data-action="delete" title="Gericht löschen">×</button></div><div data-guest class="guest-card"><div class="guest-overview"></div><details class="guest-explanation"><summary>Wie setzt sich der Preis zusammen?</summary><div class="guest-breakdown"></div></details><details class="guest-correction"><summary>Kartenpreis korrigieren</summary>'+field('Kartenpreis €','price',d.price,'number','min="0.01" step=".01"')+'</details></div><div data-business class="metrics"></div><div data-business class="costbar"></div><div data-business class="calc-status"></div><details data-business class="business-details"><summary>Rezeptur, Preisquellen & Annahmen bearbeiten</summary><div class="fields">'+field('Gericht','name',d.name,'text')+field('Kartenpreis brutto €','price',d.price,'number','min="0" step=".01"')+field('Personalminuten','minutes',d.minutes,'number','min="0" step=".5"')+'<label>MwSt.<select data-field="vat"><option value="7" '+(d.vat===7?'selected':'')+'>7 %</option><option value="19" '+(d.vat===19?'selected':'')+'>19 %</option></select></label></div><p class="muted">Gramm verzehrfertiger Anteil; Preis netto pro kg. Für Stückware den Kilopreis umrechnen. Jede Rezeptur vor Verwendung prüfen.</p><div class="ingredients">'+d.ing.map(ingredientHTML).join('')+'</div><button class="secondary" data-action="addIng" style="margin-top:12px">+ Zutat</button><label style="margin-top:12px"><input type="checkbox" data-field="confirmed" '+(d.confirmed?'checked':'')+' style="width:auto;margin-right:6px"> Rezeptur und Mengen selbst geprüft</label></details></article>'}
function metric(label,value,cls='',small=''){return '<div class="'+cls+'"><span>'+label+'</span><strong>'+value+'</strong>'+(small?'<small>'+small+'</small>':'')+'</div>'}
function renderStats(d){let el=$('dishes').querySelector('[data-id="'+d.id+'"]');if(!el)return;let c=calculate(d);el.querySelector('.guest-overview').innerHTML=guestOverview(d,c);el.querySelector('.guest-breakdown').innerHTML=guestExplanation(d,c);el.dataset.grade=guestAssessment(d,c).key;el.querySelectorAll('[data-field=price]').forEach(x=>{if(x!==document.activeElement)x.value=Number.isFinite(d.price)?d.price:''});let verified=d.ing.filter(priceCurrent).length,strict=$('strictFresh')?.checked;el.querySelectorAll('.ingredient').forEach((row,index)=>{let i=d.ing[index],badge=row.querySelector('.source-badge'),link=row.querySelector('.price-search');if(badge){badge.textContent=priceCurrent(i)?'Aktueller datierter Beleg':'Fehlend / nicht aktuell';badge.classList.toggle('fresh',priceCurrent(i))}if(link)link.href='https://www.google.com/search?q='+encodeURIComponent((i.name||'Lebensmittel')+' Großhandel Preis Angebot '+$('location').value)});el.querySelector('h3').textContent=d.name||'Neues Gericht';let m=el.querySelector('.metrics'),bar=el.querySelector('.costbar'),status=el.querySelector('.calc-status');if(c&&strict&&verified!==d.ing.length){m.innerHTML=metric('Kartenpreis brutto',eur(d.price))+metric('Zielpreis','–','target','Aktuelle Einkaufspreise erforderlich')+metric('Szenario','–');bar.innerHTML='';status.textContent=verified+'/'+d.ing.length+' aktuelle Preisbelege. Rezeptur öffnen und Produktlinks oder belegte Preise erfassen.';return}if(!c){m.innerHTML=metric('Kartenpreis',eur(d.price))+metric('Zielpreis','–','target')+metric('Szenario','–');bar.innerHTML='';status.textContent=validBase()?'● Nicht bewertbar – keine vollständige Rezeptur: gültige Zutaten, Mengen, Einkaufspreise und Personalminuten ergänzen.':'Rechenbasis ungültig. Bitte markierte Werte korrigieren.';return}
el.querySelectorAll('.ingredient').forEach((row,index)=>{let i=d.ing[index],sub=row.querySelector('.ingredient-cost');if(sub)sub.textContent=i&&validNumber(i.g,0.001)&&validNumber(i.price,0)&&validNumber(i.loss,0,99.99)?eur(i.g/1000*i.price/(1-i.loss/100)):'–'});let evidence=verified;let state=evidence===d.ing.length&&d.confirmed?'Eigene Rezeptur bestätigt · Quellen vom Nutzer erfasst (nicht extern geprüft)':'Schätzung · '+evidence+'/'+d.ing.length+' Zutaten mit aktuellem datiertem Beleg';m.innerHTML=metric('Kartenpreis brutto',eur(d.price))+metric('Zielpreis brutto*',eur(c.target),'target','Bei '+Math.round(base().margin*100)+' % Zielmarge')+metric('Szenario-Spanne*',eur(c.low)+' – '+eur(c.high));let parts=[['Ware',c.goods,'#4e8d70'],['Personal',c.labor,'#8eb59c'],['Energie',c.energy,'#d7a262'],['Gemeinkosten',c.overhead,'#a6b0bd']];bar.innerHTML='<div class="bar">'+parts.map(([n,v,col])=>'<i style="width:'+(c.cost?100*v/c.cost:0)+'%;background:'+col+'"></i>').join('')+'</div><div class="legend">'+parts.map(([n,v,col])=>'<span><i style="background:'+col+'"></i>'+n+' '+eur(v)+'</span>').join('')+'</div><p class="muted" style="margin:10px 0 0">Vollkosten netto: <b>'+eur(c.cost)+'</b> · Kostendeckender Bruttopreis: <b>'+eur(c.breakEven)+'</b>'+(mode==='business'?' · Kalk. Ergebnis vor Ertragsteuern: <b>'+eur(c.profit)+'</b> · Marge: '+(c.margin===null?'–':c.margin.toFixed(1)+' %')+' · Faktor: '+(c.factor===null?'–':c.factor.toFixed(2)):' · '+(!validNumber(d.price,0)?'Kartenpreis fehlt.':d.price>c.high?'Kartenpreis liegt über der angenommenen Spanne.':d.price<c.low?'Kartenpreis liegt unter der angenommenen Spanne.':'Kartenpreis liegt innerhalb der angenommenen Spanne.'))+'</p>';let flag=!Number.isFinite(d.price)||d.price<=0?['#6b7280','Nicht bewertbar']:d.price<c.low?['#16834f','Unter Modellspanne']:d.price>c.high?['#b51d36','Über Modellspanne']:['#b26a12','Innerhalb Modellspanne'];status.innerHTML='<strong style="color:'+flag[0]+'">● '+flag[1]+'</strong> · '+esc(state)+' · Betriebskosten: Planwerte; kein Nachweis tatsächlicher Gewinne. '+(d.drink?'Getränk: reduzierte Energie- und Gemeinkosten als Modellannahme.':'')}
function resetGuestFilter(){$('dishSearch').value='';$('dishFilter').value=''}
function filterGuest(){let query=$('dishSearch').value.trim().toLocaleLowerCase('de'),grade=$('dishFilter').value;let shown=0;document.querySelectorAll('#dishes .dish').forEach(el=>{let match=mode==='business'||((!query||el.querySelector('h3').textContent.toLocaleLowerCase('de').includes(query))&&(!grade||el.dataset.grade===grade));el.hidden=!match;if(match)shown++});$('noMatches').hidden=!dishes.length||shown>0;$('guestFilters').hidden=!dishes.length}
function updateSummary(){filterGuest();let valid=dishes.filter(d=>!$('strictFresh')?.checked||d.ing.every(priceCurrent)).map(calculate).filter(Boolean);let all=dishes.flatMap(d=>d.ing),fresh=all.filter(priceCurrent).length;$('freshStatus').textContent=all.length?fresh+' von '+all.length+' Zutaten mit aktuellem datierten Beleg. '+(fresh<all.length?'Fehlende oder abgelaufene Quellen aktualisieren.':'Alle erfassten Belege sind nach Datum aktuell; Lieferkonditionen bleiben zu prüfen.'):'Noch keine Preisnachweise erfasst.';$('empty').hidden=dishes.length>0;$('summary').hidden=!dishes.length;$('count').textContent=dishes.length;$('average').textContent=eur(dishes.filter(d=>validNumber(d.price,0)).reduce((s,d)=>s+d.price,0)/dishes.filter(d=>validNumber(d.price,0)).length);$('targetAverage').textContent=valid.length?eur(valid.reduce((s,c)=>s+c.target,0)/valid.length):'–';$('resultNote').textContent=dishes.length?mode==='guest'?dishes.length+' Positionen · Kartenpreise im Vergleich zum geschätzten fairen Preis.': '* '+valid.length+' von '+dishes.length+' Gerichten kalkuliert. Zielpreise basieren auf den eingegebenen Annahmen.':'Wähle ein Beispiel oder erfasse ein Gericht.'}
function update(){['wage','fixed','volume','energy','margin','uncertainty'].forEach(id=>{const el=$(id);el.classList.toggle('invalid',el.value===''||!el.checkValidity())});dishes.forEach(renderStats);updateSummary();updateQuick()}
function render(){let opened=new Set([...document.querySelectorAll('.dish details[open]')].map(x=>x.closest('.dish').dataset.id+'|'+x.className));$('dishes').innerHTML=dishes.map(dishHTML).join('');document.querySelectorAll('.dish details').forEach(el=>{if(opened.has(el.closest('.dish').dataset.id+'|'+el.className))el.open=true});update()}
$('dishes').addEventListener('input',e=>{let f=e.target.dataset.field;if(!f)return;let el=e.target.closest('.dish'),d=dishes.find(v=>v.id===Number(el.dataset.id)),row=e.target.closest('.ingredient'),obj=row?d.ing[Number(row.dataset.index)]:d;obj[f]=e.target.type==='checkbox'?e.target.checked:(e.target.type==='number'||e.target.tagName==='SELECT')?inputNumber(e.target.value):e.target.value;renderStats(d);updateSummary()});
$('dishes').addEventListener('click',e=>{let action=e.target.dataset.action;if(!action)return;let el=e.target.closest('.dish'),d=dishes.find(v=>v.id===Number(el.dataset.id));if(['pricePanel','checkPrice','applyPrice'].includes(action)){priceAction(action,e.target,d);return}if(action==='delete')dishes=dishes.filter(v=>v!==d);if(action==='addIng')d.ing.push(ingredient('',100,NaN));if(action==='removeIng')d.ing.splice(Number(e.target.closest('.ingredient').dataset.index),1);render();if(action==='addIng')$('dishes').querySelector('[data-id="'+d.id+'"] .business-details').open=true});
['wage','fixed','volume','energy','margin','uncertainty','strictFresh'].forEach(id=>$(id).addEventListener('input',update));
let businessStrict=false;
function setMode(next){if(mode==='business'&&next==='guest')businessStrict=$('strictFresh').checked;mode=next;document.body.dataset.perspective=mode;document.querySelectorAll('[data-mode]').forEach(x=>{x.classList.toggle('active',x.dataset.mode===mode);x.setAttribute('aria-pressed',String(x.dataset.mode===mode))});$('resultsTitle').textContent=mode==='guest'?'Dein Preischeck':'Gerichte & Kalkulation';$('modeDesc').textContent=mode==='guest'?'Restaurants in deiner Nähe entdecken und Speisekartenpreise einordnen.':'Eigene Rezepturen, Einkaufspreise und Betriebskosten kalkulieren.';$('locationDesc').textContent=mode==='guest'?'Finde Restaurants, Cafés und Gaststätten rund um diesen Ort.':'Standort für regionale Lieferantenangebote. Modellkosten ändern sich erst durch geprüfte Preise.';$('assumptionsTitle').textContent=mode==='guest'?'Wie wird der faire Preis geschätzt?':'Betriebliche Rechenbasis bearbeiten';$('assumptions').open=mode==='business';$('strictFresh').checked=mode==='business'&&businessStrict;update()}
function modeFromURL(url){return new URL(url).searchParams.get('mode')==='business'?'business':'guest'}
function chooseMode(next){setMode(next);const url=new URL(window.location.href);url.searchParams.set('mode',next);window.history.replaceState(null,'',url);if(next==='guest'&&quickMap&&!$('quickMap').hidden)requestAnimationFrame(()=>quickMap.invalidateSize({pan:false}))}
document.querySelectorAll('[data-mode]').forEach(b=>b.onclick=()=>chooseMode(b.dataset.mode));
$('quickBusinessLink').onclick=()=>chooseMode('business');
$('location').oninput=()=>{let loc=$('location').value.trim();$('regionalLink').href='https://www.google.com/search?q='+encodeURIComponent('Gastronomie Großhandel Angebote '+loc);$('localSource').href='https://www.google.com/search?q='+encodeURIComponent('Lebensmittel Angebote '+loc);if(geoLocation&&loc!==geoLocation.label)geoLocation=null;update()};
function parseText(text,strict=false){
 const out=[],seen=new Set();let previous='',heading='';
 const token=String.raw`(?:\d{1,3}(?:\.\d{3})+|\d{1,3})(?:[,.](?:\d{2}|[-–]))?`;
 const single=new RegExp('^(?:€\\s*)?('+token+')\\s*(?:€|EUR)?$','i');
 const ending=new RegExp('^(.*?)\\s+(?:€\\s*)?('+token+')\\s*(?:€|EUR)?$','i');
 const multi=new RegExp('^(.*?)\\s+('+token+')\\s*(?:€|EUR)?\\s*/\\s*('+token+')\\s*(?:€|EUR)?$','i');
 const clean=v=>v.replace(/^@@\s*/,'').replace(/^.*?\b\d{1,3}\s*\|\s*(?=[A-ZÄÖÜ])/u,'').replace(/^\d{1,3}(?:[.)]|\s)\s*(?=[A-ZÄÖÜ])/,'').replace(/[.·\s-]+$/g,'').trim();
 const plausible=n=>n.length>=3&&n.length<140&&/[A-Za-zÄÖÜäöüß]/.test(n)&&!/^\+|^(inkl\.?|auf wunsch|wahlweise|je |ab |mit |dazu |order |speisekarte|preise |pfand|gültig |stand:|tel\.?|telefon|adresse|öffnungszeiten|impressum|datenschutz|reservier|copyright|seite |schmeckt mir|merken|allergene|informationen|montag|dienstag|mittwoch|donnerstag|freitag|samstag|sonntag)/i.test(n);
 const lines=text.split(/\r?\n/).flatMap(line=>{let s=line.replace(/\u00a0/g,' ').trim();return s.split(/(?<=\d[,.]\d{2}\s*€?)\s{2,}(?=[A-Za-zÄÖÜ])/)});
 function allowed(p,line){return !strict||/[,.]/.test(p)||/€|\bEUR\b/i.test(line)}
 function add(n,p,line){n=clean(n);if(!plausible(n)||!allowed(p,line))return;let v=p.replace(/[-–]$/,'00');if(v.includes(','))v=v.replace(/\./g,'').replace(',','.');else if(/^\d{1,3}(?:\.\d{3})+$/.test(v))v=v.replace(/\./g,'');let price=Number(v),key=n.toLowerCase()+'|'+price;if(!Number.isFinite(price)||price<=0||price>500||seen.has(key))return;seen.add(key);out.push(makeDish(n,price))}
 for(let i=0;i<lines.length;i++){let line=lines[i].trim();if(!line)continue;let isHeading=line.startsWith('@@ ');line=line.replace(/^@@\s*/,'').replace(/(\d+[,.]\d)l\b/gi,'$1 l').replace(/\.{3,}/g,' ');let m=line.match(multi);if(m&&plausible(clean(m[1]))){add(m[1]+' (Variante 1)',m[2],line);add(m[1]+' (Variante 2)',m[3],line);previous=heading='';continue}m=line.match(single);if(m&&allowed(m[1],line)){if(previous||heading)add(heading||previous,m[1],line);previous=heading='';continue}m=line.match(ending);if(m&&allowed(m[2],line)&&plausible(clean(m[1]))&&!/\d[,.]\d$/.test(m[1])){let n=m[1];if(/\b(?:mit|und|auf|vom|von)$/i.test(n)){for(let j=i+1;j<Math.min(lines.length,i+3);j++){let next=lines[j].trim();if(!next||next.length>55||ending.test(next)||single.test(next)||/^(knackig|frisch|serviert|dazu|mit |vom |in |auf )/i.test(next))break;n+=' '+next;i=j}}else if(/burger|bacon|bbq/i.test(n)&&/^cheeseburger$/i.test(lines[i+1]?.trim()||'')){n+=' '+lines[++i].trim()}add(n,m[2],line);previous=heading='';continue}if(isHeading&&plausible(clean(line)))heading=line;if(plausible(clean(line)))previous=line;if(out.length>=200)break}
 return out
}
function pdfTextRows(items){let rows=[];for(const it of items){if(!it.str?.trim()||!it.transform)continue;const x=it.transform[4],y=it.transform[5];let row=rows.find(r=>Math.abs(r.y-y)<=3);if(!row){row={y,parts:[]};rows.push(row)}row.parts.push({x,w:it.width||0,text:it.str})}return rows.sort((a,b)=>b.y-a.y).flatMap(r=>{let groups=[],part='',end=0;for(let i of r.parts.sort((a,b)=>a.x-b.x)){if(part&&i.x-end>20&&/\d{1,3}[,.]\d{2}\s*€?$/.test(part)){groups.push(part);part=''}part+=(part?' ':'')+i.text;end=i.x+i.w}if(part)groups.push(part);return groups}).join('\n')}
function pdfColumnText(items){const priced=items.filter(i=>i.transform&&/\d{1,3}[,.]\d{2}\s*€\s*$/.test(i.str||'')).map(i=>i.transform[4]+(i.width||0)).sort((a,b)=>a-b);let clusters=[];for(let x of priced){let c=clusters.find(v=>Math.abs(v.mean-x)<22);if(c){c.values.push(x);c.mean=c.values.reduce((a,b)=>a+b,0)/c.values.length}else clusters.push({mean:x,values:[x]})}clusters=clusters.filter(c=>c.values.length>=3).sort((a,b)=>a.mean-b.mean);if(clusters.length<2||clusters.length>4||clusters.some((c,i)=>i&&c.mean-clusters[i-1].mean<75))return '';const boundaries=clusters.slice(0,-1).map(c=>c.mean+12),parts=Array.from({length:clusters.length},()=>[]);for(let item of items){if(!item.transform)continue;let x=item.transform[4],i=boundaries.findIndex(b=>x<b);parts[i<0?parts.length-1:i].push(item)}return parts.map(pdfTextRows).join('\n')}
function pdfFlowText(items){let row='',lines=[];for(const it of items){if(it.str?.trim())row+=(row?' ':'')+it.str;if(it.hasEOL&&row){lines.push(row);row=''}}if(row)lines.push(row);return lines.join('\n')}
function clearLocalRestaurant(){selectedRestaurant=null;$('restaurantName').value='';$('selectedRestaurant').hidden=true;$('menuURL').value='';$('menuLinks').replaceChildren();$('restaurantResults').replaceChildren();$('webStatus').textContent='Eigene Speisekarte – keine Restaurantzuordnung.'}
function parse(){let found=parseText($('menuText').value);if(found.length){$('strictFresh').checked=false;dishes=found;resetGuestFilter();render();clearLocalRestaurant();quickLocalMenu(found);$('scanStatus').textContent=found.length+' Gerichte übernommen. Preise und Rezepturen bitte prüfen.'}else{$('scanStatus').textContent='Keine eindeutigen Zeilen mit Preis erkannt. Text korrigieren oder Gerichte manuell anlegen.';$('textDetails').open=true}}
$('parse').onclick=parse;
$('add').onclick=()=>{let d=makeDish('',NaN);dishes.push(d);render();let el=$('dishes').querySelector('[data-id="'+d.id+'"]');el.querySelector('.business-details').open=true;el.querySelector('[data-field=name]').focus()};
$('demo').onclick=()=>{$('strictFresh').checked=false;dishes=[makeDish('Schnitzel mit Pommes und Salat',19.9),makeDish('Spaghetti Bolognese',13.9),makeDish('Pizza Salami',12.9),makeDish('Rumpsteak mit Gemüse',34.9)];render();$('analyse').scrollIntoView();$('scanStatus').textContent='Vier Beispielgerichte geladen – alle Einkaufs- und Betriebskosten sind Musterwerte.'};
async function scan(file,options={}){
 if(!file||busy||(menuBusy&&!options.online))return {found:[],error:'Eine andere Datei wird gerade verarbeitet.'};busy=true;
 const online=!!options.online,strict=online||file.type!=='text/plain',pages=[],foundByPage=new Map();let worker=null,doc=null,stage='',errors=[],limitNote='';
 const progress=message=>{$('scanStatus').textContent=message;if(online)$('webStatus').textContent=message};
 function publish(){const dedup=new Map();for(let list of foundByPage.values())for(let d of list)dedup.set(d.name.toLowerCase()+'|'+d.price,d);const found=[...dedup.values()].slice(0,200);$('menuText').value=pages.filter(Boolean).join('\n');if(found.length){$('strictFresh').checked=false;dishes=found;resetGuestFilter();render();if(online){$('resultNote').textContent=found.length+' Positionen bisher erkannt – Analyse läuft.';quickProgressMenu(found,options)}}return found}
 async function ocr(image){if(!worker){let root=new URL('vendor/ocr/',location.href).href;worker=await Tesseract.createWorker('deu+eng',1,{workerPath:root+'worker.min.js',corePath:root+'tesseract-core-lstm.js',workerBlobURL:false,langPath:root,cacheMethod:'none',logger:m=>{if(m.status==='recognizing text'){progress(stage+' · OCR '+Math.round(m.progress*100)+' % · '+dishes.length+' Positionen bisher')}else progress(stage+' · Texterkennung wird vorbereitet …')}})}return (await worker.recognize(image)).data.text}
 progress('Datei wird gelesen: '+file.name);$('progress').hidden=false;$('progress').value=0;
 try{if(file.size>35*1024*1024)throw Error('Datei ist größer als 35 MB. Bitte verkleinern.');
 if(file.type==='application/pdf'||/\.pdf$/i.test(file.name)){
  const pdfjs=await import('./vendor/pdf/pdf.min.mjs');pdfjs.GlobalWorkerOptions.workerSrc=new URL('./vendor/pdf/pdf.worker.min.mjs',import.meta.url).href;doc=await pdfjs.getDocument({data:await file.arrayBuffer(),cMapUrl:new URL('./vendor/pdf/cmaps/',import.meta.url).href,cMapPacked:true,standardFontDataUrl:new URL('./vendor/pdf/standard_fonts/',import.meta.url).href,wasmUrl:new URL('./vendor/pdf/wasm/',import.meta.url).href}).promise;let count=Math.min(doc.numPages,15),ocrPages=[];if(doc.numPages>15)limitNote=' Nur die ersten 15 Seiten verarbeitet.';
  // Read every text layer before starting slow optical recognition. Results are immediately visible.
  for(let p=1;p<=count;p++){stage='PDF-Text Seite '+p+'/'+count;progress(stage);try{let page=await doc.getPage(p),t=await page.getTextContent(),a=pdfTextRows(t.items),b=pdfFlowText(t.items),pa=parseText(a,true),pb=parseText(b,true);let text=pb.length>pa.length?b:a,found=pb.length>pa.length?pb:pa;let columns=pdfColumnText(t.items);if(columns){let pc=parseText(columns,true);if(pc.length>=Math.max(3,found.length*.8)){text=columns;found=pc}}pages[p-1]=text;foundByPage.set(p,found);if(!found.length&&text.trim().length<80)ocrPages.push(p);publish();$('progress').value=.5*p/count}catch(e){ocrPages.push(p)}}
  // OCR only pages with little/no embedded text. A text introduction without prices is not a menu.
  for(let k=0;k<ocrPages.length;k++){let p=ocrPages[k];stage='Bildseite '+p+'/'+count;progress(stage);try{let page=await doc.getPage(p),base=page.getViewport({scale:1}),scale=Math.min(2,1800/Math.max(base.width,base.height)),v=page.getViewport({scale}),canvas=document.createElement('canvas');canvas.width=Math.ceil(v.width);canvas.height=Math.ceil(v.height);await page.render({canvasContext:canvas.getContext('2d'),viewport:v}).promise;let txt=await ocr(canvas),parsed=parseText(txt,true);if(parsed.length||!pages[p-1]){pages[p-1]=txt;foundByPage.set(p,parsed)}canvas.width=canvas.height=1;publish()}catch(e){errors.push('Seite '+p+': '+e.message)}$('progress').value=.5+.5*(k+1)/ocrPages.length}
 }else if(file.type.startsWith('image/')||/\.(jpe?g|png|webp|bmp)$/i.test(file.name)){stage='Menübild';pages[0]=await ocr(file);foundByPage.set(1,parseText(pages[0],true))}else if(file.type==='text/plain'||/\.txt$/i.test(file.name)){pages[0]=await file.text();foundByPage.set(1,parseText(pages[0],strict))}else throw Error('Bitte Bild, PDF oder TXT auswählen.');
 let found=publish();$('progress').value=1;$('textDetails').open=!found.length;let msg=found.length?found.length+' Positionen erkannt. Originalkarte prüfen.': 'Keine eindeutigen Gerichte mit Preis erkannt. Text prüfen oder anderes Menü wählen.';if(errors.length)msg+=' '+errors.length+' Seiten konnten nicht vollständig gelesen werden.';msg+=limitNote;progress(msg);updateSummary();if(!online&&found.length){clearLocalRestaurant();quickLocalMenu(found,!!errors.length||!!limitNote)};return {found,text:pages.filter(Boolean).join('\n'),error:errors.join('; '),partial:!!errors.length||!!limitNote,limitNote};
 }catch(err){console.error(err);let found=publish();progress('Datei nicht vollständig verarbeitet: '+err.message+(found.length?' · '+found.length+' Positionen bereits erkannt.':''));$('textDetails').open=true;return {found,text:pages.filter(Boolean).join('\n'),error:err.message,partial:true}}finally{if(worker)try{await worker.terminate()}catch{}if(doc)try{await doc.destroy()}catch{}busy=false;$('progress').hidden=true;$('file').value='';$('camera').value=''}
}
['file','camera'].forEach(id=>$(id).onchange=e=>scan(e.target.files[0]));let drop=$('drop');['dragenter','dragover'].forEach(x=>drop.addEventListener(x,e=>{e.preventDefault();drop.classList.add('drag')}));['dragleave','drop'].forEach(x=>drop.addEventListener(x,e=>{e.preventDefault();drop.classList.remove('drag')}));drop.addEventListener('drop',e=>scan(e.dataTransfer.files[0]));
$('download').onclick=()=>{let rows=[['Standort','Gericht','Preisbasis','Kartenpreis brutto','Wareneinsatz netto','Personal netto','Energie netto','Gemeinkosten netto','Vollkosten netto','Zielpreis brutto','Szenario min','Szenario max','MwSt %','Zutaten / Quellen']];for(let d of dishes){let c=$('strictFresh').checked&&!d.ing.every(priceCurrent)?null:calculate(d);rows.push([$('location').value,d.name,(d.ing.length&&d.ing.every(priceCurrent)?'Aktuelle datierte Belege; Mengen und Betriebskosten prüfen':'Schätzung; fehlende oder alte Belege'),d.price,c?.goods,c?.labor,c?.energy,c?.overhead,c?.cost,c?.target,c?.low,c?.high,d.vat,d.ing.map(i=>i.name+' '+i.g+'g, '+i.price+' €/kg, '+i.source+' '+i.date+' gültig bis '+(i.until||'nicht angegeben')).join(' | ')])}let csv='\ufeff'+rows.map(r=>r.map(v=>{let s=typeof v==='number'?(Number.isFinite(v)?v.toFixed(2).replace('.',','):''):String(v??'');if(/^[=+@-]/.test(s))s="'"+s;return '"'+s.replaceAll('"','""')+'"'}).join(';')).join('\r\n'),a=document.createElement('a');let url=URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8'}));a.href=url;a.download='TellerFair-Kalkulation.csv';a.click();setTimeout(()=>URL.revokeObjectURL(url),2000)};
render();
async function inspect(url,kind='menu'){let u=new URL(url);if(u.protocol==='http:')u.protocol='https:';if(u.protocol!=='https:')throw Error('Bitte eine öffentliche HTTPS-Adresse verwenden.');let res=await fetch('inspect.php?kind='+kind+'&url='+encodeURIComponent(u.href),{cache:'no-store',signal:AbortSignal.timeout(45000)});const type=res.headers.get('content-type')||'';if(res.ok&&type.includes('application/pdf'))return{file:new File([await res.blob()],'Online-Speisekarte.pdf',{type:'application/pdf'}),url:u.href};if(res.ok&&/^image\/(jpeg|png|webp)/.test(type))return{file:new File([await res.blob()],'Online-Speisekarte.'+(type.includes('jpeg')?'jpg':type.includes('png')?'png':'webp'),{type:type.split(';')[0]}),url:u.href};let data=await res.json();if(!res.ok||data.error)throw Error(data.error||'Abruf nicht möglich.');return data}
function asWebURL(value){let s=String(value||'').trim();if(!s)return null;if(!/^https?:\/\//i.test(s)){if(!/^(?:www\.)?[a-z0-9-]+(?:\.[a-z0-9-]+)+(?::\d+)?(?:[/?#].*)?$/i.test(s))return null;s='https://'+s}try{let u=new URL(s);return u.protocol==='https:'||u.protocol==='http:'?u.href:null}catch{return null}}
const normalizeSearch=s=>String(s||'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/ß/g,'ss').replace(/[^a-z0-9]+/g,' ').trim();
function isGoogleLink(url){try{let h=new URL(url).hostname;return /^(?:(?:www|maps)\.)?google\.(?:com|de|at|ch)$|^maps\.app\.goo\.gl$|^goo\.gl$/i.test(h)}catch{return false}}
function mapsName(url){try{let u=new URL(url),p=u.pathname.match(/\/maps\/place\/([^/]+)/);let q=p?decodeURIComponent(p[1].replace(/\+/g,' ')):u.searchParams.get('query')||u.searchParams.get('q');return q&&!/^[-\d.,\s]+$/.test(q)?q.trim():''}catch{return ''}}
let directoryPromise=null,searchCounter=0,selectedRestaurant=null,geoLocation=null,menuBusy=false;
async function directory(){if(!directoryPromise)directoryPromise=fetch('restaurants.json?v=20261229-5').then(r=>{if(!r.ok)throw Error('Restaurantverzeichnis nicht erreichbar');return r.json()}).then(data=>{for(const r of quickMenus){let found=data.restaurants.find(x=>normalizeSearch(x.city)===normalizeSearch(r.city)&&normalizeSearch(x.name).includes(normalizeSearch(r.match)));if(found){Object.assign(found,{website:r.website,menu:r.online?r.website:r.source,address:r.address,postcode:r.postcode,city:r.city,source:'Originalspeisekarte (geprüft 29.12.2026)'});}else{let center=placeCenter(data,r.postcode+' '+r.city);data.restaurants.push({name:r.name,city:r.city,postcode:r.postcode,address:r.address,website:r.website,menu:r.online?r.website:r.source,category:'restaurant',source:'Originalspeisekarte (geprüft 29.12.2026)',...(center?{coords:center,approxCity:true}:{})})}}return data}).catch(e=>{directoryPromise=null;throw e});return directoryPromise}
function rankRestaurants(rows,query,location){const q=normalizeSearch(query),loc=normalizeSearch(location),words=q.split(' ').filter(x=>x.length>1&&!['restaurant','cafe','gaststatte','in'].includes(x));return rows.map(r=>{let n=normalizeSearch(r.name),a=normalizeSearch([r.city,r.postcode,r.address].join(' ')),all=n+' '+a;let score=n===q?100:n.includes(q)||q.startsWith(n+' ')?75:words.length&&words.every(w=>all.includes(w))&&words.some(w=>n.includes(w))?45:0;if(!score&&(!words.length||['restaurants','cafes','gastronomie'].includes(q))&&loc&&a.includes(loc))score=30;if(!score)return null;score+=loc&&a.includes(loc)?20:0;score+=r.website||r.menu?5:0;return {r,score}}).filter(Boolean).sort((a,b)=>b.score-a.score).slice(0,15).map(x=>x.r)}
function externalGoogle(q){return 'https://www.google.com/search?q='+encodeURIComponent(q+' Speisekarte')}
function distanceKm(a,b){const rad=Math.PI/180,dy=(b[0]-a[0])*rad,dx=(b[1]-a[1])*rad,h=Math.sin(dy/2)**2+Math.cos(a[0]*rad)*Math.cos(b[0]*rad)*Math.sin(dx/2)**2;return 6371*2*Math.asin(Math.min(1,Math.sqrt(h)))}
function placeCenter(data,location){const parts=normalizeSearch(location).split(' '),zip=parts.find(x=>/^\d{5}$/.test(x))||'',city=parts.filter(x=>!/^\d{5}$/.test(x)).join(' ');const exact=data.restaurants.filter(r=>Array.isArray(r.coords)&&((zip&&r.postcode===zip&&(!city||normalizeSearch(r.city)===city))||(!zip&&city&&normalizeSearch(r.city)===city&&!r.approxCity)));if(zip&&exact.length){let ys=exact.map(x=>x.coords[0]).sort((a,b)=>a-b),xs=exact.map(x=>x.coords[1]).sort((a,b)=>a-b);return [ys[Math.floor(ys.length/2)],xs[Math.floor(xs.length/2)]]}const places=(data.places||[]).filter(r=>city&&normalizeSearch(r[0])===city);if(places.length===1)return [places[0][1],places[0][2]];if(exact.length){let ys=exact.map(x=>x.coords[0]).sort((a,b)=>a-b),xs=exact.map(x=>x.coords[1]).sort((a,b)=>a-b);return [ys[Math.floor(ys.length/2)],xs[Math.floor(xs.length/2)]]}return null}
function nearbyRows(rows,center,radius){const seen=new Set();return rows.filter(r=>Array.isArray(r.coords)&&r.coords.length===2).map(r=>({...r,distance:distanceKm(center,r.coords)})).filter(r=>r.distance<=radius).sort((a,b)=>a.distance-b.distance).filter(r=>{let key=normalizeSearch(r.name)+'|'+r.coords.map(x=>x.toFixed(3)).join(',');if(seen.has(key))return false;seen.add(key);return true})}
function showRestaurants(results,query,nearby=false,limit=20){let box=$('restaurantResults');box.replaceChildren();$('directorySource').hidden=false;if(nearby){let title=document.createElement('h3');title.textContent='Restaurants in deiner Nähe ('+results.length+')';box.append(title)}for(let r of results.slice(0,limit)){let row=document.createElement('div');row.className='restaurant-result';let info=document.createElement('div'),name=document.createElement('strong');name.textContent=r.name;let addr=document.createElement('p');addr.className='muted';addr.textContent=[r.address,[r.postcode,r.city].filter(Boolean).join(' ')+(r.approxCity?' (Umgebung)':'')].filter(Boolean).join(' · ')||'Adresse nicht hinterlegt';let source=document.createElement('p');source.className='muted';source.textContent=({restaurant:'Restaurant',cafe:'Café',fast_food:'Imbiss',pub:'Gaststätte',biergarten:'Biergarten',bar:'Bar',food_court:'Gastronomie'}[r.category]||'Gastronomie')+' · '+(r.menu?'Menü-Link vorhanden':r.website?'Website vorhanden':'Keine Website hinterlegt');info.append(name,addr,source);if(Number.isFinite(r.distance)){let dist=document.createElement('p');dist.className='distance';dist.textContent=r.distance<1?(Math.round(r.distance*1000)+' m'):(r.distance.toLocaleString('de-DE',{maximumFractionDigits:1})+' km')+' Luftlinie';info.append(dist)}let b=document.createElement('button');b.className='primary';b.type='button';b.textContent=r.menu||r.website?'Auswählen & analysieren':'Restaurant übernehmen';b.onclick=()=>selectRestaurant(r);row.append(info,b);box.append(row)}if(results.length>limit){let more=document.createElement('button');more.className='secondary result-more';more.textContent='Weitere Restaurants anzeigen ('+(results.length-limit)+')';more.onclick=()=>showRestaurants(results,query,nearby,limit+20);box.append(more)}let fallback=document.createElement('a');fallback.href=externalGoogle([query,$('location').value].filter(Boolean).join(' '));fallback.target='_blank';fallback.rel='noopener';fallback.textContent='Nicht dabei? Bei Google nach Website suchen';box.append(fallback)}
async function discoverNearby(){let loc=$('location').value.trim();if(!loc){$('geoStatus').textContent='Bitte Ort oder Postleitzahl eingeben.';$('location').focus();return}let token=++searchCounter,b=$('nearbyRestaurants');b.disabled=true;$('webStatus').textContent='Restaurants in der Umgebung werden gesucht …';$('restaurantResults').replaceChildren();try{let data=await directory();if(token!==searchCounter)return;let center=geoLocation&&geoLocation.label===loc?geoLocation.coords:placeCenter(data,loc);if(!center){$('webStatus').textContent='Dieser Ort ist im regionalen Verzeichnis nicht eindeutig enthalten. Bitte PLZ und Ort eingeben oder Google Maps verwenden.';showRestaurants([], 'Restaurants',true);return}let radius=Number($('radius').value)||10,found=nearbyRows(data.restaurants,center,radius);showRestaurants(found,'Restaurants',true);$('webStatus').textContent=found.length+' gastronomische Betriebe im Umkreis von '+radius+' km · '+(geoLocation&&geoLocation.label===loc?'Standort':'ungefähre Ortsmitte')+' · Luftlinie, keine Preisrangliste.';$('geoStatus').textContent=found.length+' Betriebe gefunden.';$('restaurantFinder').scrollIntoView({behavior:'smooth',block:'start'})}catch(e){if(token===searchCounter)$('webStatus').textContent='Umgebungssuche nicht möglich: '+e.message}finally{b.disabled=false}}
function selectRestaurant(r,fromQuick=false){if(menuBusy||busy){$('webStatus').textContent='Eine Analyse läuft bereits. Bitte warten.';return}if(!selectedRestaurant||quickKey(selectedRestaurant)!==quickKey(r)){dishes=[];resetGuestFilter();render();$('menuLinks').replaceChildren();$('menuText').value='';$('scanStatus').textContent='Noch keine Datei verarbeitet.'}selectedRestaurant=r;quickBeginRestaurant(r);$('restaurantName').value=r.name;if(mode==='business'&&r.city){$('location').value=[r.postcode,r.city].filter(Boolean).join(' ');$('location').dispatchEvent(new Event('input',{bubbles:true}))}let label=$('selectedRestaurant');label.hidden=false;label.textContent='Ausgewählt: '+r.name+(r.city?' · '+r.city:'');$('restaurantResults').replaceChildren();$('directorySource').hidden=true;$('menuURL').value=r.menu||r.website||'';$('webStatus').textContent=r.name+' ausgewählt.';if(r.menu||r.website)return loadMenu(r.menu||r.website,true,fromQuick);$('webStatus').textContent=r.name+' übernommen. Keine Website im Verzeichnis – Google öffnen oder Speisekarte hochladen.';quickRestoreSourceFailure('Keine Website im Verzeichnis. Website-Link oder Menüdatei angeben.');if(!fromQuick)$('menuURL').focus()}
async function searchRestaurant(raw=$('restaurantName').value.trim()){const url=asWebURL(raw);if(url&&!isGoogleLink(url)){$('menuURL').value=url;return directMenu(url)}let token=++searchCounter;let q=raw;if(!q){$('webStatus').textContent='Bitte Restaurantnamen eingeben.';$('restaurantName').focus();return}let b=$('googleRestaurant');b.disabled=true;$('findMenu').disabled=true;$('webStatus').textContent='Restaurant wird gesucht …';$('restaurantResults').replaceChildren();try{if(url){q=mapsName(url);if(!q){let response=await fetch('inspect.php?kind=maps&url='+encodeURIComponent(url),{cache:'no-store'}),data=await response.json();if(!response.ok||data.error)throw Error(data.error||'Maps-Link nicht auflösbar');q=mapsName(data.url)}if(!q)throw Error('Aus diesem Maps-Link ist kein Restaurantname ablesbar. Bitte den Namen eingeben.');$('restaurantName').value=q;$('menuURL').value=''}let data=await directory();if(token!==searchCounter)return;let results=rankRestaurants(data.restaurants,q,$('location').value);showRestaurants(results,q);$('webStatus').textContent=results.length?results.length+' Treffer – bitte das passende Restaurant auswählen.':'Kein eindeutiger Treffer im regionalen Verzeichnis. Website-Link oder Speisekarte einfügen.'}catch(e){if(token===searchCounter)$('webStatus').textContent='Restaurantsuche: '+e.message+'. Website oder Speisekarte direkt eingeben.'}finally{if(token===searchCounter){b.disabled=false;$('findMenu').disabled=false}}}
$('googleRestaurant').onclick=()=>searchRestaurant();
$('nearbyRestaurants').onclick=discoverNearby;$('radius').onchange=()=>{if(mode==='guest')discoverNearby()};$('location').addEventListener('keydown',e=>{if(e.key==='Enter'&&mode==='guest'){e.preventDefault();discoverNearby()}});
$('restaurantName').addEventListener('input',()=>{selectedRestaurant=null;$('selectedRestaurant').hidden=true;$('menuURL').value='';$('restaurantResults').replaceChildren();$('directorySource').hidden=true});
$('geo').onclick=()=>{if(!navigator.geolocation){$('geoStatus').textContent='Standortermittlung nicht verfügbar. Ort bitte eingeben.';return}if(!window.confirm('Standort verwenden? Die Browser-Koordinaten werden zur Ortsbestimmung an BigDataCloud übermittelt. Alternativ kannst du PLZ/Ort manuell eingeben.'))return;$('geoStatus').textContent='Standort wird ermittelt …';navigator.geolocation.getCurrentPosition(async pos=>{try{const p=pos.coords,query=new URLSearchParams({latitude:String(p.latitude),longitude:String(p.longitude),localityLanguage:'de'});const r=await fetch('https://api.bigdatacloud.net/data/reverse-geocode-client?'+query);if(!r.ok)throw Error();const v=await r.json();let n=[v.postcode,v.city||v.locality].filter(Boolean).join(' ');if(!n)throw Error();$('location').value=n;geoLocation={label:n,coords:[p.latitude,p.longitude]};$('location').dispatchEvent(new Event('input',{bubbles:true}));$('geoStatus').textContent='Ort ermittelt: '+n;if(mode==='guest')discoverNearby()}catch{$('geoStatus').textContent='Ortsbestimmung fehlgeschlagen. PLZ/Ort manuell eingeben.'}},()=>{$('geoStatus').textContent='Standort nicht freigegeben oder nicht verfügbar. Ort manuell eingeben.'},{enableHighAccuracy:false,timeout:12000,maximumAge:60000})};
function linkScore(l){let v=(l.url+' '+l.label).toLowerCase();if(/allergen|zusatzstoff|datenschutz|impressum|agb|hochzeit|eventmappe|gutschein/.test(v))return -100;let score=/speise.?karte|menü|food.?menu|dinner/.test(v)?35:/menu|karte/.test(v)?20:0;if(l.kind==='pdf'||/\.pdf(?:$|[?#])/.test(v))score+=20;if(l.kind==='image')score+=5;if(/getränke|drinks|frühstück|fruehstueck|mittag|spezial|weihnacht|silvester/.test(v))score-=10;return score}
function webLinks(links){let box=$('menuLinks');box.replaceChildren();for(const link of links){const row=document.createElement('div');row.className='web-link-row';const a=document.createElement('a');a.href=link.url;a.target='_blank';a.rel='noopener';a.textContent=link.label||'Original-Speisekarte öffnen';const b=document.createElement('button');b.className='secondary';b.textContent='Analysieren';b.onclick=()=>loadMenu(link.url,false);row.append(a,b);box.append(row)}}
async function loadMenu(url,follow=true,fromQuick=false){const contextAtStart=quickContext;let status=$('webStatus');if(!url){status.textContent='Bitte Restaurantnamen oder Website eingeben.';return}if(menuBusy||busy){status.textContent='Analyse läuft bereits – bitte warten.';return}menuBusy=true;let controls=['findMenu','googleRestaurant','nearbyRestaurants','restaurantName','menuURL','file','camera'];controls.forEach(id=>$(id).disabled=true);$('scanStatus').textContent='Online-Analyse gestartet.';let links=new Map(),visited=new Set(),queue=[{url,label:'Restaurantwebsite',depth:0}],best=null,errors=[];const addLink=l=>{if(!links.has(l.url))links.set(l.url,l)};
 function result(found,source,text,note='',partial=false){if(source.includes('16TFoff2G-njttLZVGrkx-MLNNPULjWEm'))note='Veröffentlichte Datei: Sommer 2026; Gültigkeit im Dezember nicht bestätigt. '+note;if(/speisekarte\.de$/.test(new URL(source).hostname))note='Drittanbieter-Speisekarte; Gültigkeit nicht bestätigt. '+note;$('menuText').value=text||'';$('strictFresh').checked=false;dishes=found;resetGuestFilter();render();$('textDetails').open=false;status.textContent=found.length+' Positionen erkannt · Quelle: '+new URL(source).hostname+' · Abruf '+todayDE()+'. '+(note?note+' ':'')+(partial?'Teilweise gelesen. ':'')+'Preise und Aktualität mit der Originalkarte vergleichen.';$('scanStatus').textContent=found.length+' Positionen übernommen.';addLink({url:source,label:'Original-Speisekarte öffnen'});webLinks([...links.values()]);$('resultNote').textContent=found.length+' Positionen erkannt · '+new URL(source).hostname+' · Kartenpreise aus Quelle, Zielpreise aus Modell.';if(quickContext===contextAtStart)quickIngestMenu(found,source,note,partial);if(!fromQuick)document.querySelector('.result-head')?.scrollIntoView({behavior:'smooth',block:'start'})}
 try{if(follow&&selectedRestaurant?.fallbackMenu)queue.push({url:selectedRestaurant.fallbackMenu,label:'Alternative öffentliche Speisekarte',depth:3});while(queue.length&&visited.size<6){let entry=queue.shift(),u=entry.url;if(visited.has(u))continue;visited.add(u);status.textContent='Speisekarte suchen · Quelle '+visited.size+'/6: '+new URL(u).hostname+' …';try{let data=await inspect(u);if(data.file){addLink({url:u,label:'Original-Speisekarte öffnen'});webLinks([...links.values()]);status.textContent='Menüdatei gefunden – Texterkennung startet.';let scanned=await scan(data.file,{online:true,source:u,quickContext:contextAtStart,note:u.includes('16TFoff2G-njttLZVGrkx-MLNNPULjWEm')?'Sommer 2026; Gültigkeit nicht bestätigt.':data.menuNote||''});if(scanned.found.length){result(scanned.found,u,scanned.text,scanned.limitNote||'',scanned.partial);return}errors.push('Menüdatei ohne lesbare Preispositionen: '+(scanned.error||new URL(u).hostname));continue}
 let next=(data.links||[]).filter(l=>linkScore(l)>=15).sort((a,b)=>linkScore(b)-linkScore(a));next.forEach(addLink);webLinks([...links.values()]);let found=parseText(data.text||'',true);if(found.length&&(!best||found.length>best.found.length))best={found,source:data.url,text:data.text,note:data.menuNote||''};if(data.menuNote&&found.length){result(found,data.url,data.text,data.menuNote);return}let isMenu=/speise.?karte|menu|menü|karte/i.test(new URL(data.url).pathname);if(found.length>=3&&(isMenu||!next.length||!follow)){result(found,data.url,data.text);return}if(follow&&entry.depth<3){const candidates=next.filter(l=>!visited.has(l.url));queue=[...candidates.map(l=>({...l,depth:entry.depth+1})),...queue].filter((x,i,a)=>a.findIndex(z=>z.url===x.url)===i).slice(0,12)}else if(found.length&&isMenu){result(found,data.url,data.text);return}
 }catch(e){errors.push(new URL(u).hostname+': '+e.message)} }
 if(best&&best.found.length>=2){result(best.found,best.source,best.text,'Mögliche Preispositionen; Zuordnung prüfen.');return}
 // Verified alternative menu is only offered if the official website did not provide readable prices.
 if(selectedRestaurant?.fallbackMenu){addLink({url:selectedRestaurant.fallbackMenu,label:'Alternative öffentliche Speisekarte (Drittanbieter; Aktualität unbestätigt)'})}
 webLinks([...links.values()]);$('scanStatus').textContent='Keine bestätigte Menüdatei verarbeitet.';status.textContent='Keine eindeutig lesbare Speisekarte gefunden. '+(errors.length?errors[0]+' ':'')+'Wähle einen gefundenen Menü-Link oder lade ein Foto/PDF hoch. Es werden keine Preise erfunden.';if(quickContext===contextAtStart)quickRestoreSourceFailure('Vollständige Karte nicht lesbar. Website oder Menüdatei verwenden.');$('textDetails').open=true;
 }catch(e){status.textContent='Online-Abruf fehlgeschlagen: '+e.message+'. Bitte Originalkarte hochladen.';if(quickContext===contextAtStart)quickRestoreSourceFailure('Online-Abruf fehlgeschlagen. Originalkarte hochladen.')}finally{menuBusy=false;controls.forEach(id=>$(id).disabled=false)}}
function directMenu(url){
 if(menuBusy||busy)return loadMenu(url);
 if(!sameRestaurantWebsite(selectedRestaurant,url)){selectedRestaurant={name:new URL(url).hostname,website:url};quickBeginRestaurant(selectedRestaurant);dishes=[];resetGuestFilter();render();$('restaurantName').value=selectedRestaurant.name;$('selectedRestaurant').hidden=false;$('selectedRestaurant').textContent='Ausgewählt: '+selectedRestaurant.name;$('menuLinks').replaceChildren()}
 return loadMenu(url);
}
function startMenuSearch(){let raw=$('menuURL').value.trim(),name=$('restaurantName').value.trim(),url=asWebURL(raw)||asWebURL(name);if(url){if(isGoogleLink(url))return searchRestaurant(url);$('menuURL').value=url;return directMenu(url)}if(raw){$('webStatus').textContent='Bitte eine gültige Website-Adresse (https://…) eingeben.';$('menuURL').focus();return}if(name)return searchRestaurant();$('webStatus').textContent='Bitte Restaurantname oder Website eingeben.';$('restaurantName').focus()}
$('findMenu').onclick=startMenuSearch;
for(const id of ['restaurantName','menuURL'])$(id).addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();startMenuSearch()}});
async function priceAction(action,button,d){const row=button.closest('.ingredient'),i=d.ing[Number(row.dataset.index)],panel=row.querySelector('.price-check'),out=row.querySelector('.price-result');if(action==='pricePanel'){panel.hidden=!panel.hidden;return}if(action==='checkPrice'){let url=panel.querySelector('.price-url-input').value.trim();out.textContent='Öffentlichen Preis abrufen …';button.disabled=true;try{const x=await inspect(url,'price');if(!x.offers?.length){out.textContent='Kein eindeutiger öffentlich strukturierter EUR-Produktpreis gefunden. Angebot bei Händler öffnen und belegten Preis manuell eingeben.';return}out.replaceChildren();const desc=document.createElement('p');desc.className='muted';desc.textContent='Abruf am '+todayDE()+'. Händler, richtige Packung, Netto-/Bruttoangabe und Gültigkeit vor Übernahme prüfen.';out.append(desc);for(const offer of x.offers){const b=document.createElement('button');b.type='button';b.className='secondary';b.textContent=offer.name+' · '+eur(offer.price)+(offer.validUntil?' · gültig bis '+offer.validUntil:' · ohne Gültigkeitsangabe');b.onclick=()=>{let box=document.createElement('div');box.className='price-check-choice';box.innerHTML='<p><b>'+esc(offer.name)+' · '+eur(offer.price)+'</b></p><div class="fields"><label>Gebindegewicht in g<input class="pkg" type="number" min="1" placeholder="z. B. 1000"></label><label>Preisart<select class="tax"><option value="">Bitte wählen</option><option value="0">Netto</option><option value="7">Brutto, 7 % MwSt.</option><option value="19">Brutto, 19 % MwSt.</option></select></label><label>Gültig bis (optional)<input class="until" type="date" value="'+esc(offer.validUntil)+'"></label></div><label><input class="confirm-offer" type="checkbox" style="width:auto"> Produkt, Gebinde, Preis und Verfügbarkeit im gewählten Markt geprüft</label><button class="primary" type="button">€/kg übernehmen</button><p class="muted feedback"></p>';box.querySelector('button').onclick=()=>{let g=Number(box.querySelector('.pkg').value),tax=box.querySelector('.tax').value,until=box.querySelector('.until').value;if(!(g>0)||tax===''||!box.querySelector('.confirm-offer').checked){box.querySelector('.feedback').textContent='Gebinde, Preisart und Prüfung bestätigen.';return}i.price=offer.price/(1+Number(tax)/100)/(g/1000);i.source=x.url;i.date=todayDE();i.until=until;render();$('dishes').querySelector('[data-id="'+d.id+'"] .business-details').open=true};out.querySelector('.price-check-choice')?.remove();out.append(box)};out.append(b)}}catch(e){out.textContent='Preisabruf fehlgeschlagen: '+e.message+' – bitte Angebot manuell prüfen.'}finally{button.disabled=false}}}
$('mapsRestaurant').onclick=()=>{ $('webStatus').textContent='Google Maps ist extern. In Maps „Teilen“ wählen, Link kopieren und hier in das Website-Feld einfügen – dann Speisekarte suchen.';let q=[$('restaurantName').value.trim()||'Restaurants',$('location').value.trim()].filter(Boolean).join(' ');window.open('https://www.google.com/maps/search/?api=1&query='+encodeURIComponent(q),'_blank','noopener')};
$('printReport').onclick=()=>window.print();
$('dishSearch').oninput=filterGuest;$('dishFilter').onchange=filterGuest;initQuick();setMode(modeFromURL(window.location.href));window.addEventListener('focus',update);setInterval(update,60000);


