"""Build a searchable OSM restaurant extract from Geofabrik (ODbL). No public geocoder queries."""
import json, sys, re, datetime, math
from pathlib import Path
import osmium
from urllib.parse import urlsplit
HERE=Path(__file__).parent
pbf=sys.argv[1]
class Extract(osmium.SimpleHandler):
    def __init__(self): super().__init__();self.rest=[];self.places=[]
    def read(self,o,typ):
        t=o.tags;name=t.get('name','').strip();city=t.get('addr:city','');cat=t.get('amenity','')
        if not name or (cat not in ('restaurant','cafe','fast_food','pub','biergarten','bar','food_court') and not (typ=='node' and t.get('place') in ('city','town','village','suburb','hamlet'))):return
        coords=None
        if typ=='node' and o.location.valid():coords=(o.location.lat,o.location.lon)
        if typ=='way':
            good=[(n.lat,n.lon) for n in o.nodes if n.location.valid()];coords=tuple(sum(x[i] for x in good)/len(good) for i in [0,1]) if good else None
        if name and typ=='node' and coords and t.get('place') in ('city','town','village','suburb','hamlet'):self.places.append((name,*coords,t.get('place')))
        if not name or cat not in ('restaurant','cafe','fast_food','pub','biergarten','bar','food_court'):return
        website=t.get('contact:website',t.get('website','')).split(';')[0].strip();menu=t.get('menu',t.get('website:menu','')).strip()
        def url(u):
            if not u:return ''
            if not re.match(r'^https?://',u,re.I):u='https://'+u
            try:
                x=urlsplit(u);return u if x.hostname and '.' in x.hostname and not x.username and not x.password else ''
            except ValueError:return ''
        self.rest.append({'name':name,'city':city,'postcode':t.get('addr:postcode',''),'address':' '.join(x for x in [t.get('addr:street',''),t.get('addr:housenumber','')] if x),'website':url(website),'menu':url(menu),'category':cat,'osm':f'{typ}/{o.id}','coords':coords,'source':'OpenStreetMap'})
    def node(self,o):self.read(o,'node')
    def way(self,o):self.read(o,'way')
    def relation(self,o):self.read(o,'relation')
h=Extract();h.apply_file(pbf,locations=True,idx='flex_mem')
# Assign a nearby named place where OSM has no explicit address city. Mark as approximate.
grid={}
for x in h.places:grid.setdefault((int(x[1]*10),int(x[2]*10)),[]).append(x)
for r in h.rest:
    if not r['city'] and r['coords']:
        a,b=r['coords'];i,j=int(a*10),int(b*10);near=[x for di in range(-1,2) for dj in range(-1,2) for x in grid.get((i+di,j+dj),[])];
        if near:
            x=min(near,key=lambda x:(x[1]-a)**2+((x[2]-b)*.65)**2);r['city']=x[0];r['approxCity']=True
    if r['coords']:r['coords']=[round(x,5) for x in r['coords']] 
# Verified first-party website takes precedence over missing/stale OSM links.
seed={'name':'Café Tante Lenchen','city':'Lahnstein','postcode':'','address':'','website':'https://tante-lenchen.odpc.de/','menu':'https://tante-lenchen.odpc.de/speisekarte/','category':'cafe','source':'Restaurantwebsite','coords':None}
matching=next((r for r in h.rest if 'tante lenchen' in r['name'].lower() and 'lahnstein' in r['city'].lower()),None)
if matching:seed.update({k:matching.get(k) for k in ('coords','postcode','address')})
rest=[seed]+[r for r in h.rest if not ('tante lenchen' in r['name'].lower() and 'lahnstein' in r['city'].lower())]
assert len(rest)>1000, len(rest)
(HERE/'restaurants.json').write_text(json.dumps({'region':'Rheinland-Pfalz','licence':'ODbL – © OpenStreetMap contributors; https://www.openstreetmap.org/copyright','date':str(datetime.date.today()),'places':[[x[0],round(x[1],5),round(x[2],5),x[3]] for x in h.places],'restaurants':rest},ensure_ascii=False,separators=(',',':')))
print('PASS: regional restaurant directory',len(rest),'entries with website',sum(bool(r['website']) for r in rest))
