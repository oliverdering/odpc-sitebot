<?php
declare(strict_types=1);
// TellerFair public menu and offer lookup; no credentials, no raw HTML, bounded HTTPS requests.
ini_set('display_errors','0');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function respond(array $data,int $status=200): never {
    http_response_code($status); header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE); exit;
}
function safeUrl(string $s): string {
    if(strlen($s)>1500 || preg_match('/[\x00-\x20\\\\]/',$s)) throw new RuntimeException('Ungültiger Link.');
    $p=parse_url($s);
    $host=strtolower($p['host']??'');
    if(!$p || ($p['scheme']??'')!=='https' || isset($p['user']) || isset($p['pass']) || isset($p['port']) ||
       !preg_match('/^(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z][a-z0-9-]{1,61}$/D',$host) ||
       preg_match('/\.(local|localhost|internal|test|invalid|example|home|lan|onion)$/i',$host) ||
       preg_match('/(^|\.)(chatgpt\.site|chatgpt-team\.site|openai\.com)$/i',$host)) throw new RuntimeException('Nur öffentliche HTTPS-Webseiten ohne Zugangsdaten sind zulässig.');
    // Only the known public restaurant routes and named menu PDFs on our own host.
    // Other ODPC endpoints stay blocked, including this inspector and WordPress admin.
    if(preg_match('/(^|\.)odpc\.de$/i',$host)){
        $path=$p['path']??'/';
        $knownRestaurant=$host==='tante-lenchen.odpc.de' && in_array($path,['/','/speisekarte','/speisekarte/'],true);
        $knownPdf=$host==='odpc.de' && preg_match('~^/wp-content/uploads/[0-9]{4}/[0-9]{2}/Tante_Lenchen_[A-Za-z0-9_-]+\.pdf$~iD',$path);
        if(isset($p['query'])||!($knownRestaurant||$knownPdf)) throw new RuntimeException('Dieser ODPC-Pfad ist für den öffentlichen Menüabruf nicht freigegeben.');
    }
    return explode('#',$s,2)[0];
}
function publicIp(string $ip): bool {
    if(!filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_IPV4|FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE)) return false;
    [$a,$b,$c,$d]=array_map('intval',explode('.',$ip));
    return $a>0 && $a<224 && $a!==127 && !($a===100&&$b>=64&&$b<=127) && !($a===192&&(($b===0&&in_array($c,[0,2],true))||($b===88&&$c===99)||$b===168)) && !($a===198&&(in_array($b,[18,19],true)||($b===51&&$c===100))) && !($a===203&&$b===0&&$c===113) && !($a===169&&$b===254);
}
function absoluteUrl(string $link,string $base): string {
    $link=trim(html_entity_decode($link,ENT_QUOTES|ENT_HTML5,'UTF-8'));
    if(str_starts_with($link,'https://')) return safeUrl($link);
    if(str_starts_with($link,'http://')) return safeUrl('https://'.substr($link,7));
    if(str_starts_with($link,'//')) return safeUrl('https:'.$link);
    if($link===''||str_starts_with($link,'#')||preg_match('/^[a-z][a-z0-9+.-]*:/i',$link)) throw new RuntimeException('Kein HTTPS-Link.');
    $p=parse_url($base); $origin='https://'.$p['host']; $path=$p['path']??'/';
    if(str_starts_with($link,'/')) return safeUrl($origin.$link);
    if(str_starts_with($link,'?')) return safeUrl($origin.$path.$link);
    return safeUrl($origin.substr($path,0,strrpos($path,'/')+1).$link);
}
function downloadPublic(string $src): array {
    $url=safeUrl($src);
    if(parse_url($url,PHP_URL_HOST)==='drive.google.com'&&preg_match('~^/file/d/([A-Za-z0-9_-]{10,100})/(?:view|preview)/?$~D',(string)parse_url($url,PHP_URL_PATH),$m))$url=safeUrl('https://drive.google.com/uc?export=download&id='.$m[1]);
    for($i=0;$i<5;$i++) {
        $host=parse_url($url,PHP_URL_HOST); $ips=gethostbynamel($host);
        if(!$ips) throw new RuntimeException('Domain konnte nicht aufgelöst werden.');
        foreach($ips as $ip) if(!publicIp($ip)) throw new RuntimeException('Domain ist nicht öffentlich IPv4-erreichbar.');
        $data=''; $location=''; $tooLarge=false; $ch=curl_init($url);
        curl_setopt_array($ch,[CURLOPT_RESOLVE=>[$host.':443:'.$ips[0]],CURLOPT_IPRESOLVE=>CURL_IPRESOLVE_V4,
            CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROXY=>'',
            CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_TIMEOUT=>14,
            CURLOPT_USERAGENT=>'TellerFair/1.0 (+https://odpc.de/impressum)',CURLOPT_HTTPHEADER=>['Accept: text/html,application/pdf,application/xhtml+xml,image/png,image/jpeg,image/webp'],
            CURLOPT_ENCODING=>'',CURLOPT_HEADERFUNCTION=>function($ch,$line) use (&$location){if(stripos($line,'Location:')===0)$location=trim(substr($line,9));return strlen($line);},
            CURLOPT_WRITEFUNCTION=>function($ch,$chunk)use(&$data,&$tooLarge){if(strlen($data)+strlen($chunk)>18000000){$tooLarge=true;return 0;}$data.=$chunk;return strlen($chunk);}]);
        $ok=curl_exec($ch); $code=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE); $type=strtolower((string)curl_getinfo($ch,CURLINFO_CONTENT_TYPE)); curl_close($ch);
        if($tooLarge) throw new RuntimeException('Datei zu groß.');
        if($ok===false) throw new RuntimeException('Anbieter nicht erreichbar.');
        if($code>=300&&$code<400){$url=absoluteUrl($location,$url);continue;}
        if($code<200||$code>=300)throw new RuntimeException('Anbieter antwortet mit HTTP '.$code.'.');
        return [$data,$type,$url];
    } throw new RuntimeException('Zu viele Weiterleitungen.');
}
// Resolve only public Google Maps share redirects, never scrape the Maps page.
function resolveMapsShare(string $src): string {
    $url=safeUrl($src);
    for($i=0;$i<4;$i++){
        $host=strtolower((string)parse_url($url,PHP_URL_HOST));
        if(preg_match('/^(?:(?:www|maps)\.)?google\.(com|de|at|ch)$/D',$host))return $url;
        if(!in_array($host,['maps.app.goo.gl','goo.gl'],true))throw new RuntimeException('Kein öffentlicher Google-Maps-Teilen-Link.');
        $ips=gethostbynamel($host);if(!$ips)throw new RuntimeException('Maps-Link nicht erreichbar.');foreach($ips as $ip)if(!publicIp($ip))throw new RuntimeException('Ungültiger Maps-Link.');
        $next='';$ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RESOLVE=>[$host.':443:'.$ips[0]],CURLOPT_IPRESOLVE=>CURL_IPRESOLVE_V4,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROXY=>'',CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_TIMEOUT=>8,CURLOPT_USERAGENT=>'TellerFair/1.0 (+https://odpc.de/impressum)',CURLOPT_HEADERFUNCTION=>function($ch,$line)use(&$next){if(stripos($line,'Location:')===0)$next=trim(substr($line,9));return strlen($line);},CURLOPT_WRITEFUNCTION=>function($ch,$chunk){return strlen($chunk);}]);curl_exec($ch);$code=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);curl_close($ch);
        if($code<300||$code>=400||$next==='')throw new RuntimeException('Maps-Link liefert keinen öffentlichen Ortsnamen. Bitte Restaurantnamen verwenden.');$url=absoluteUrl($next,$url);
    }throw new RuntimeException('Zu viele Maps-Weiterleitungen.');
}
function cleanText(string $s): string {return trim(preg_replace('/\s+/u',' ',html_entity_decode(strip_tags($s),ENT_QUOTES|ENT_HTML5,'UTF-8'))??'');}
function walkJson(mixed $v,array &$offers,array &$menu,int $depth=0): void {
    if(!is_array($v)||$depth>18)return;
    $types=(array)($v['@type']??[]); $product=in_array('Product',$types,true); $item=in_array('MenuItem',$types,true);
    if(($product||$item)&&is_string($v['name']??null)){
        $os=$v['offers']??[]; if(is_array($os)&&isset($os['price'])||is_array($os)&&isset($os['priceSpecification']))$os=[$os];
        if(is_array($os))foreach($os as $o){
            if(!is_array($o))continue; $price=$o['price']??$o['priceSpecification']['price']??null; $cur=$o['priceCurrency']??$o['priceSpecification']['priceCurrency']??'';
            if(!is_scalar($price)||$cur!=='EUR'||!preg_match('/^\d{1,6}(?:[.,]\d{1,3})?$/D',(string)$price))continue;
            $p=(float)str_replace(',','.',(string)$price); if($p<=0||$p>=100000)continue;
            $name=mb_substr(cleanText($v['name']),0,180); $valid=(string)($o['priceValidUntil']??''); $valid=preg_match('/^\d{4}-\d{2}-\d{2}/',$valid)?substr($valid,0,10):'';
            if($item&&count($menu)<200)$menu[]=$name.' '.number_format($p,2,',','').' €';
            elseif($product&&count($offers)<20)$offers[]=['name'=>$name,'price'=>$p,'currency'=>'EUR','validUntil'=>$valid];
        }
    }
    foreach(array_slice($v,0,200) as $x)if(is_array($x))walkJson($x,$offers,$menu,$depth+1);
}
// The restaurant publishes both seasonal menus on one page. Only import its active section.
function seasonalMenu(string $html,string $base): ?array {
    if(parse_url($base,PHP_URL_HOST)!=='tante-lenchen.odpc.de'||rtrim((string)parse_url($base,PHP_URL_PATH),'/')!=='/speisekarte') return null;
    $month=(int)(new DateTimeImmutable('now',new DateTimeZone('Europe/Berlin')))->format('n');
    $season=$month>=4&&$month<=10?'sommerkarte':'winterkarte';
    if(!preg_match('~<section\b[^>]*id=["\']'.$season.'["\'][^>]*>(.*?)(?=<section\b[^>]*id=["\'](?:sommerkarte|winterkarte)["\']|$)~is',$html,$panel)) return null;
    preg_match_all('~<article\b[^>]*class=["\'][^"\']*\bdish\b[^"\']*["\'][^>]*>.*?<strong\b[^>]*>(.*?)</strong>.*?<b\b[^>]*>(.*?)</b>.*?</article>~is',$panel[1],$rows,PREG_SET_ORDER);
    $lines=[];foreach($rows as $r){$name=cleanText($r[1]);$price=cleanText($r[2]);if($name!==''&&preg_match('/^\d{1,4}[,.]\d{2}\s*€/u',$price))$lines[]=$name.' '.$price;}
    if(!$lines)return null;
    $validity='';if(preg_match('~<p\b[^>]*class=["\'][^"\']*tl-menu-validity[^"\']*["\'][^>]*>(.*?)</p>~is',$panel[1],$m))$validity=cleanText($m[1]);
    return ['text'=>implode("\n",$lines),'menuNote'=>ucfirst($season).($validity?' · '.$validity:'').' (Saison nach aktuellem Datum; Originalkarte prüfen).'];
}
function extractData(string $html,string $base): array {
    $offers=[];$menu=[];$links=[];$seen=[];
    preg_match_all('~<script\b[^>]*type\s*=\s*["\']application/ld\+json["\'][^>]*>(.*?)</script>~is',$html,$ms);
    foreach($ms[1] as $str)walkJson(json_decode($str,true,64),$offers,$menu);
    $pushLink=function(string $href,string $label,string $kind='page')use(&$links,&$seen,$base){
        try{$u=absoluteUrl($href,$base);if($u!==$base&&!isset($seen[$u])&&count($links)<25){$seen[$u]=true;$links[]=['url'=>$u,'label'=>mb_substr($label?:'Mögliche Speisekarte',0,100),'kind'=>$kind];}}catch(Throwable){}
    };
    preg_match_all('~<a\b[^>]*href\s*=\s*(?:"([^"]+)"|\'([^\']+)\'|([^\s>]+))[^>]*>(.*?)</a>~is',$html,$ms,PREG_SET_ORDER);
    foreach($ms as $m){$href=$m[1]?:($m[2]?:$m[3]);$label=cleanText($m[4]);$context=$href.' '.$label;if(!preg_match('/speise.?karte|menü|menu|getränke.?karte|food.?menu|dinner|mittag|karte|\.pdf(?:$|[?#])/iu',$context)||preg_match('/impressum|datenschutz|agb|allergen|zusatzstoff|stellenangebot|bewerbung|hochzeit|eventmappe/i',$context))continue;
        $pushLink($href,$label,preg_match('/\.pdf(?:$|[?#])|drive\.google\.com\/file\/d\//i',$href)?'pdf':(preg_match('/\.(jpe?g|png|webp)(?:$|[?#])/i',$href)?'image':'page'));
    }
    preg_match_all('~<(img|iframe|embed|object)\b[^>]*>~is',$html,$media);
    foreach($media[0] as $tag){$attributes=[];preg_match_all('~([a-z][a-z0-9_-]*)\s*=\s*(?:"([^"]*)"|\'([^\']*)\')~i',$tag,$attrs,PREG_SET_ORDER);foreach($attrs as $a)$attributes[strtolower($a[1])]=$a[2]!==''?$a[2]:($a[3]??'');$href=$attributes['data-src']??$attributes['src']??$attributes['data']??'';$label=$attributes['alt']??$attributes['title']??'';if($href===''||!preg_match('/speise.?karte|menü|menu|getränke.?karte|mittag|\.pdf(?:$|[?#])/iu',$href.' '.$label))continue;if(preg_match('/allergen|logo|icon|agb|datenschutz|impressum/i',$href.' '.$label))continue;$pushLink($href,$label?:'Menü-Datei',str_starts_with($tag,'<img')?'image':'pdf');}
    $seasonal=seasonalMenu($html,$base);
    if($seasonal!==null)return $seasonal+['links'=>$links,'offers'=>$offers];
    $html=preg_replace('~<!--.*?-->|<(script|style|noscript|svg|head|footer|nav)\b[^>]*>.*?</\1>~is','',$html)??'';
    $html=preg_replace('~<h[1-6]\b[^>]*>~i',"\n@@ ",$html)??'';
    $html=preg_replace('~</(?:p|li|div|tr|h[1-6]|section|article)>|<br\s*/?>~i',"\n",$html)??'';
    $html=html_entity_decode(preg_replace('~<[^>]*>~',' ',$html)??'',ENT_QUOTES|ENT_HTML5,'UTF-8');
    $lines=[];foreach(preg_split('/\n+/',$html) as $line){$line=trim(preg_replace('/\s+/u',' ',$line)??'');if($line!=='')$lines[]=$line;}
    return ['text'=>implode("\n",$menu)."\n".mb_substr(implode("\n",$lines),0,45000),'links'=>$links,'offers'=>$offers];
}
if(defined('TELLERFAIR_UNIT_TEST'))return;
try {
    if(($_SERVER['REQUEST_METHOD']??'GET')!=='GET')respond(['error'=>'Nur GET.'],405);
    // Shared rate limit; fail closed if lock unavailable. No visitor identifiers stored.
    $f=fopen(sys_get_temp_dir().'/tellerfair-odpc-'.substr(hash('sha256',__DIR__),0,16).'.rate','c+');
    if(!$f||!flock($f,LOCK_EX))respond(['error'=>'Bitte später erneut versuchen.'],503);
    $state=json_decode(stream_get_contents($f),true);$now=time();$start=(int)($state[0]??0);$count=(int)($state[1]??0);
    if($now-$start>=60){$start=$now;$count=0;} if($count>=30){flock($f,LOCK_UN);fclose($f);respond(['error'=>'Zu viele Abrufe. Bitte kurz warten.'],429);}
    ftruncate($f,0);rewind($f);fwrite($f,json_encode([$start,$count+1]));flock($f,LOCK_UN);fclose($f);
    $src=$_GET['url']??'';if(!is_string($src)||$src==='')respond(['error'=>'Bitte öffentlichen HTTPS-Link eingeben.'],400);
    if(($_GET['kind']??'')==='maps')respond(['url'=>resolveMapsShare($src)]);
    $kind=($_GET['kind']??'')==='price'?'price':'menu';
    [$data,$type,$url]=downloadPublic($src);
    if(str_starts_with($data,'%PDF-')||str_contains($type,'application/pdf')||str_ends_with(strtolower(parse_url($url,PHP_URL_PATH)??''),'.pdf')){
        if($kind==='price')respond(['error'=>'Prospekt-PDF bitte herunterladen und als Preisbeleg prüfen.'],400);
        if(!str_starts_with($data,'%PDF-'))throw new RuntimeException('Datei ist kein gültiges PDF.');
        header('Content-Type: application/pdf');header('Content-Disposition: attachment; filename=menu.pdf');echo $data;exit;
    }
    if($kind==='menu'&&preg_match('~^image/(?:jpeg|png|webp)~',$type)){ $info=@getimagesizefromstring($data);if(!$info||!in_array($info['mime'],['image/jpeg','image/png','image/webp'],true)||$info[0]*$info[1]>30000000)throw new RuntimeException('Menübild ungültig oder zu groß.');header('Content-Type: '.$info['mime']);echo $data;exit;}
    if(!preg_match('~text/html|application/xhtml~',$type)||strlen($data)>1800000)throw new RuntimeException('Kein auswertbares HTML oder Datei zu groß.');
    $result=extractData($data,$url);
    if($kind==='price'){$result['text']='';$result['links']=[];}
    respond(['url'=>$url,'checkedAt'=>gmdate('c')]+$result);
} catch(Throwable $e){respond(['error'=>$e instanceof RuntimeException?$e->getMessage():'Abruf nicht möglich. Bitte Quelle manuell prüfen.'],400);}
