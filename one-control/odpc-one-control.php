<?php
/**
 * Plugin Name: ODPC one.control
 * Description: Private infrastructure dashboard, initial HTTP monitoring.
 * Version: 0.1.0
 */
defined('ABSPATH') || exit;
function odpc_oc_targets() {
 return ['odpc.de','ai.odpc.de','drol.odpc.de','ra-justen.de','tante-lenchen.odpc.de'];
}
add_filter('cron_schedules', function($s){$s['odpc_oc_5min']=['interval'=>300,'display'=>'one.control 5 minutes'];return $s;});
add_action('init',function(){if(!wp_next_scheduled('odpc_oc_poll'))wp_schedule_event(time()+60,'odpc_oc_5min','odpc_oc_poll');});
register_deactivation_hook(__FILE__,function(){wp_clear_scheduled_hook('odpc_oc_poll');});
add_action('odpc_oc_poll',function(){
 if(get_transient('odpc_oc_lock'))return;
 set_transient('odpc_oc_lock',1,120);
 $old=get_option('odpc_oc_snapshot',[]); $rows=[];
 foreach(odpc_oc_targets() as $host){
  $start=microtime(true);
  $r=wp_safe_remote_get('https://'.$host.'/', ['timeout'=>8,'redirection'=>3,'sslverify'=>true,'limit_response_size'=>4096]);
  $ms=round((microtime(true)-$start)*1000);
  $http=is_wp_error($r)?null:wp_remote_retrieve_response_code($r);
  $bad=is_wp_error($r)||$http>=500;
  $fails=$bad?1+(int)($old[$host]['failures']??0):0;
  $status=$bad?($fails>=2?'red':'orange'):(($http>=200&&$http<300&&$ms<2000)?'green':'orange');
  $rows[$host]=['http'=>$http,'ms'=>$ms,'status'=>$status,'failures'=>$fails,'observed'=>time()];
 }
 update_option('odpc_oc_snapshot',$rows,false);
 $feeds=['GitHub'=>'https://www.githubstatus.com/api/v2/summary.json','OpenAI'=>'https://status.openai.com/api/v2/summary.json','Anthropic'=>'https://status.anthropic.com/api/v2/summary.json'];
 $signals=[];
 foreach($feeds as $name=>$url){
  $res=wp_safe_remote_get($url,['timeout'=>5,'sslverify'=>true,'limit_response_size'=>262144]);
  $data=!is_wp_error($res)&&wp_remote_retrieve_response_code($res)===200?json_decode(wp_remote_retrieve_body($res),true):null;
  $indicator=$data['status']['indicator']??'unknown';
  $signals[]=['name'=>$name,'indicator'=>$indicator,'description'=>$data['status']['description']??'Keine aktuellen Daten','observed'=>time()];
 }
 update_option('odpc_oc_signals',$signals,false);
 delete_transient('odpc_oc_lock');
});
add_action('template_redirect',function(){
 if(!is_page(3866))return;
 nocache_headers();
 if(!current_user_can('manage_options')){auth_redirect(); if(!current_user_can('manage_options'))wp_die('Zugriff verweigert', '', ['response'=>403]);}
});
add_filter('the_content',function($content){
 if(!is_page(3866)||!in_the_loop()||!is_main_query()||!current_user_can('manage_options'))return $content;
 $rows=get_option('odpc_oc_snapshot',[]);
 $out='<section class="odpc-oc"><style>.odpc-oc{background:#101923;color:#fff;padding:20px;border-radius:14px}.odpc-oc h2,.odpc-oc h3,.odpc-oc a{color:#fff}.odpc-oc details{background:#1d2937;padding:12px;margin:10px 0;border-radius:8px}.odpc-oc summary{cursor:pointer;font-weight:bold}.odpc-oc p{margin:8px 0}.odpc-oc .dot{display:inline-block;width:12px;height:12px;border-radius:50%;margin-right:8px}</style><h2>one.control</h2><p>Deine digitale Welt. Unter Kontrolle.</p><p><a href="https://allestörungen.de/" rel="noopener noreferrer">Allestörungen.de</a> · Störungsticker</p>'; $signals=get_option('odpc_oc_signals',[]); $rank=['critical'=>0,'major'=>1,'minor'=>2,'maintenance'=>3,'unknown'=>4,'none'=>5]; usort($signals,function($a,$b)use($rank){return ($rank[$a['indicator']]??4)<=>($rank[$b['indicator']]??4);}); $out.='<div style="overflow-x:auto;white-space:nowrap;padding:8px" tabindex="0">'; foreach($signals as $s){$fresh=time()-$s['observed']<900;$out.='<span style="margin-right:20px">'.esc_html($s['name'].' · '.($fresh?$s['description']:'Veraltet')).'</span>';} $out.='</div><details open><summary>Webseiten – HTTP-Erreichbarkeit</summary>';
 foreach(odpc_oc_targets() as $host){
  $r=$rows[$host]??[];$fresh=isset($r['observed'])&&time()-$r['observed']<900;
  $colors=['green'=>'#008b45','orange'=>'#f59e0b','red'=>'#dc2626'];
  $color=$fresh?($colors[$r['status']]??'#9ca3af'):'#9ca3af';
  $label=$fresh?('HTTP '.($r['http']??'Fehler').' · '.$r['ms'].' ms · '.wp_date('H:i:s',$r['observed'])):'Keine aktuellen Daten';
  $out.='<p><span class="dot" style="background:'.esc_attr($color).'"></span>'.esc_html($host).' — '.esc_html($label).'<br><small>Updates, Backup und SSL-Ablauf: noch nicht verbunden</small></p>';
 }
 $out.='</details><details open><summary>KI-Agenten</summary>';
 $out.='<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(110px,1fr));gap:12px">'; foreach(['Oxana / Codex','Oxana / Work','Claude','Claire','Lee','Monkey'] as $name){$out.='<div style="text-align:center"><div style="border:8px solid #536171;border-bottom-color:transparent;border-radius:50%;width:80px;height:80px;display:grid;place-items:center;margin:auto">— %</div><strong>'.esc_html($name).'</strong><br><small>Nicht verbunden</small></div>';} $out.='</div>';
 $out.='</details>';
 foreach(['Google Analytics & SEO','Hardware','Hosting & Cloud','Software & Sicherheit','GitHub & Automatisierung','Kosten & Lizenzen'] as $name){$out.='<details><summary>'.esc_html($name).'</summary><p>Datenquelle noch nicht verbunden.</p></details>';}
 return $out.'<small>powered by odpc.de</small></section>';
},99);
