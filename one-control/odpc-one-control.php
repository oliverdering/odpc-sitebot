<?php
/**
 * Plugin Name: ODPC one.control
 * Description: Public product demonstration dashboard, initial HTTP monitoring.
 * Version: 0.4.6
 */
namespace ODPC\OneControl\Release;
defined('ABSPATH') || exit;
const ODPC_OC_VERSION = '0.4.6';
function odpc_oc_targets() {
 return ['odpc.de','ai.odpc.de','drol.odpc.de','ra-justen.de','tante-lenchen.odpc.de'];
}
add_filter('cron_schedules', function($s){$s['odpc_oc_5min']=['interval'=>300,'display'=>'one.control 5 minutes'];return $s;});
add_action('init',function(){if(!wp_next_scheduled('odpc_oc_poll'))wp_schedule_event(time()+60,'odpc_oc_5min','odpc_oc_poll');});

add_action('odpc_oc_poll',function(){
 if (function_exists('\\odpc_oc_targets')) return;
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
// Authenticated ingestion of explicitly approved public Claude quota aggregates.
add_action('rest_api_init',function(){
 register_rest_route('one-control/v1','/claude-quota',[
  'methods'=>'POST',
  'permission_callback'=>function(){return current_user_can('manage_options');},
  'callback'=>function($request){
   $p=$request->get_json_params();
   if(!is_array($p)||($p['publish']??false)!==true||($p['provider']??'')!=='Anthropic'||($p['product']??'')!=='Claude Code – Sitzung (5 h)'||($p['status']??'')!=='ok')
    return new \WP_Error('invalid_quota','Approved Claude session observation required',['status'=>400]);
   $v=$p['remaining_percent']??null;
   $stamp=$p['captured_at']??null; $reset=$p['reset_at']??null;
   $t=is_string($stamp)?strtotime($stamp):false; $r=is_string($reset)?strtotime($reset):false;
   if(!is_numeric($v)||!is_finite((float)$v)||$v<0||$v>100||!$t||$t>time()+60||time()-$t>900||!$r||$r<=time())
    return new \WP_Error('invalid_quota','Invalid or stale observation',['status'=>400]);
   $old=get_option('odpc_oc_claude_quota',[]);
   if(($old['observed']??0)>$t)return new \WP_Error('old_quota','Older observation',['status'=>409]);
   update_option('odpc_oc_claude_quota',['remaining'=>(float)$v,'observed'=>$t,'reset'=>$r],false);
   return rest_ensure_response(['accepted'=>true]);
  }
 ]);
});
function odpc_oc_claude_display(){
 $q=get_option('odpc_oc_claude_quota',[]);
 $now=time();
 if(!isset($q['remaining'],$q['observed'],$q['reset'])||$q['observed']>$now||$now-$q['observed']>900||$q['reset']<=$now)return null;
 return [number_format_i18n($q['remaining'],1).' %','Claude Code · 5 h · Reset '.wp_date('d.m. H:i',$q['reset'])];
}
/* Logo paths from github.com/lobehub/lobe-icons.
 * MIT License
 *
 * Copyright (c) 2023 LobeHub
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in all
 * copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 */
function odpc_oc_brand_logo($brand){
 $logos=[
  'openai' => '<svg class="oc-brand-icon" viewBox="0 0 24 24" width="32" height="32" aria-hidden="true" focusable="false" fill="currentColor">
   <path d="M9.205 8.658v-2.26c0-.19.072-.333.238-.428l4.543-2.616c.619-.357 1.356-.523 2.117-.523 2.854 0 4.662 2.212 4.662 4.566 0 .167 0 .357-.024.547l-4.71-2.759a.797.797 0 00-.856 0l-5.97 3.473zm10.609 8.8V12.06c0-.333-.143-.57-.429-.737l-5.97-3.473 1.95-1.118a.433.433 0 01.476 0l4.543 2.617c1.309.76 2.189 2.378 2.189 3.948 0 1.808-1.07 3.473-2.76 4.163zM7.802 12.703l-1.95-1.142c-.167-.095-.239-.238-.239-.428V5.899c0-2.545 1.95-4.472 4.591-4.472 1 0 1.927.333 2.712.928L8.23 5.067c-.285.166-.428.404-.428.737v6.898zM12 15.128l-2.795-1.57v-3.33L12 8.658l2.795 1.57v3.33L12 15.128zm1.796 7.23c-1 0-1.927-.332-2.712-.927l4.686-2.712c.285-.166.428-.404.428-.737v-6.898l1.974 1.142c.167.095.238.238.238.428v5.233c0 2.545-1.974 4.472-4.614 4.472zm-5.637-5.303l-4.544-2.617c-1.308-.761-2.188-2.378-2.188-3.948A4.482 4.482 0 014.21 6.327v5.423c0 .333.143.571.428.738l5.947 3.449-1.95 1.118a.432.432 0 01-.476 0zm-.262 3.9c-2.688 0-4.662-2.021-4.662-4.519 0-.19.024-.38.047-.57l4.686 2.71c.286.167.571.167.856 0l5.97-3.448v2.26c0 .19-.07.333-.237.428l-4.543 2.616c-.619.357-1.356.523-2.117.523zm5.899 2.83a5.947 5.947 0 005.827-4.756C22.287 18.339 24 15.84 24 13.296c0-1.665-.713-3.282-1.998-4.448.119-.5.19-.999.19-1.498 0-3.401-2.759-5.947-5.946-5.947-.642 0-1.26.095-1.88.31A5.962 5.962 0 0010.205 0a5.947 5.947 0 00-5.827 4.757C1.713 5.447 0 7.945 0 10.49c0 1.666.713 3.283 1.998 4.448-.119.5-.19 1-.19 1.499 0 3.401 2.759 5.946 5.946 5.946.642 0 1.26-.095 1.88-.309a5.96 5.96 0 004.162 1.713z">
   </path>
  </svg>',
  'claude' => '<svg class="oc-brand-icon" viewBox="0 0 24 24" width="32" height="32" aria-hidden="true" focusable="false" fill="currentColor">
   <path d="M4.709 15.955l4.72-2.647.08-.23-.08-.128H9.2l-.79-.048-2.698-.073-2.339-.097-2.266-.122-.571-.121L0 11.784l.055-.352.48-.321.686.06 1.52.103 2.278.158 1.652.097 2.449.255h.389l.055-.157-.134-.098-.103-.097-2.358-1.596-2.552-1.688-1.336-.972-.724-.491-.364-.462-.158-1.008.656-.722.881.06.225.061.893.686 1.908 1.476 2.491 1.833.365.304.145-.103.019-.073-.164-.274-1.355-2.446-1.446-2.49-.644-1.032-.17-.619a2.97 2.97 0 01-.104-.729L6.283.134 6.696 0l.996.134.42.364.62 1.414 1.002 2.229 1.555 3.03.456.898.243.832.091.255h.158V9.01l.128-1.706.237-2.095.23-2.695.08-.76.376-.91.747-.492.584.28.48.685-.067.444-.286 1.851-.559 2.903-.364 1.942h.212l.243-.242.985-1.306 1.652-2.064.73-.82.85-.904.547-.431h1.033l.76 1.129-.34 1.166-1.064 1.347-.881 1.142-1.264 1.7-.79 1.36.073.11.188-.02 2.856-.606 1.543-.28 1.841-.315.833.388.091.395-.328.807-1.969.486-2.309.462-3.439.813-.042.03.049.061 1.549.146.662.036h1.622l3.02.225.79.522.474.638-.079.485-1.215.62-1.64-.389-3.829-.91-1.312-.329h-.182v.11l1.093 1.068 2.006 1.81 2.509 2.33.127.578-.322.455-.34-.049-2.205-1.657-.851-.747-1.926-1.62h-.128v.17l.444.649 2.345 3.521.122 1.08-.17.353-.608.213-.668-.122-1.374-1.925-1.415-2.167-1.143-1.943-.14.08-.674 7.254-.316.37-.729.28-.607-.461-.322-.747.322-1.476.389-1.924.315-1.53.286-1.9.17-.632-.012-.042-.14.018-1.434 1.967-2.18 2.945-1.726 1.845-.414.164-.717-.37.067-.662.401-.589 2.388-3.036 1.44-1.882.93-1.086-.006-.158h-.055L4.132 18.56l-1.13.146-.487-.456.061-.746.231-.243 1.908-1.312-.006.006z" fill="#D97757" fill-rule="nonzero">
   </path>
  </svg>',
  'gemini' => '<svg class="oc-brand-icon" viewBox="0 0 24 24" width="32" height="32" aria-hidden="true" focusable="false" fill="currentColor">
   <path d="M20.616 10.835a14.147 14.147 0 01-4.45-3.001 14.111 14.111 0 01-3.678-6.452.503.503 0 00-.975 0 14.134 14.134 0 01-3.679 6.452 14.155 14.155 0 01-4.45 3.001c-.65.28-1.318.505-2.002.678a.502.502 0 000 .975c.684.172 1.35.397 2.002.677a14.147 14.147 0 014.45 3.001 14.112 14.112 0 013.679 6.453.502.502 0 00.975 0c.172-.685.397-1.351.677-2.003a14.145 14.145 0 013.001-4.45 14.113 14.113 0 016.453-3.678.503.503 0 000-.975 13.245 13.245 0 01-2.003-.678z" fill="#3186FF">
   </path>
   <path d="M20.616 10.835a14.147 14.147 0 01-4.45-3.001 14.111 14.111 0 01-3.678-6.452.503.503 0 00-.975 0 14.134 14.134 0 01-3.679 6.452 14.155 14.155 0 01-4.45 3.001c-.65.28-1.318.505-2.002.678a.502.502 0 000 .975c.684.172 1.35.397 2.002.677a14.147 14.147 0 014.45 3.001 14.112 14.112 0 013.679 6.453.502.502 0 00.975 0c.172-.685.397-1.351.677-2.003a14.145 14.145 0 013.001-4.45 14.113 14.113 0 016.453-3.678.503.503 0 000-.975 13.245 13.245 0 01-2.003-.678z" fill="url(#lobe-icons-gemini-0-_R_0_)">
   </path>
   <path d="M20.616 10.835a14.147 14.147 0 01-4.45-3.001 14.111 14.111 0 01-3.678-6.452.503.503 0 00-.975 0 14.134 14.134 0 01-3.679 6.452 14.155 14.155 0 01-4.45 3.001c-.65.28-1.318.505-2.002.678a.502.502 0 000 .975c.684.172 1.35.397 2.002.677a14.147 14.147 0 014.45 3.001 14.112 14.112 0 013.679 6.453.502.502 0 00.975 0c.172-.685.397-1.351.677-2.003a14.145 14.145 0 013.001-4.45 14.113 14.113 0 016.453-3.678.503.503 0 000-.975 13.245 13.245 0 01-2.003-.678z" fill="url(#lobe-icons-gemini-1-_R_0_)">
   </path>
   <path d="M20.616 10.835a14.147 14.147 0 01-4.45-3.001 14.111 14.111 0 01-3.678-6.452.503.503 0 00-.975 0 14.134 14.134 0 01-3.679 6.452 14.155 14.155 0 01-4.45 3.001c-.65.28-1.318.505-2.002.678a.502.502 0 000 .975c.684.172 1.35.397 2.002.677a14.147 14.147 0 014.45 3.001 14.112 14.112 0 013.679 6.453.502.502 0 00.975 0c.172-.685.397-1.351.677-2.003a14.145 14.145 0 013.001-4.45 14.113 14.113 0 016.453-3.678.503.503 0 000-.975 13.245 13.245 0 01-2.003-.678z" fill="url(#lobe-icons-gemini-2-_R_0_)">
   </path>
   <defs>
   <linearGradient gradientUnits="userSpaceOnUse" id="lobe-icons-gemini-0-_R_0_" x1="7" x2="11" y1="15.5" y2="12">
   <stop stop-color="#08B962">
   </stop>
   <stop offset="1" stop-color="#08B962" stop-opacity="0">
   </stop>
   </linearGradient>
   <linearGradient gradientUnits="userSpaceOnUse" id="lobe-icons-gemini-1-_R_0_" x1="8" x2="11.5" y1="5.5" y2="11">
   <stop stop-color="#F94543">
   </stop>
   <stop offset="1" stop-color="#F94543" stop-opacity="0">
   </stop>
   </linearGradient>
   <linearGradient gradientUnits="userSpaceOnUse" id="lobe-icons-gemini-2-_R_0_" x1="3.5" x2="17.5" y1="13.5" y2="12">
   <stop stop-color="#FABC12">
   </stop>
   <stop offset=".46" stop-color="#FABC12" stop-opacity="0">
   </stop>
   </linearGradient>
   </defs>
  </svg>',
  'deepseek' => '<svg class="oc-brand-icon" viewBox="0 0 24 24" width="32" height="32" aria-hidden="true" focusable="false" fill="currentColor">
   <path d="M23.748 4.482c-.254-.124-.364.113-.512.234-.051.039-.094.09-.137.136-.372.397-.806.657-1.373.626-.829-.046-1.537.214-2.163.848-.133-.782-.575-1.248-1.247-1.548-.352-.156-.708-.311-.955-.65-.172-.241-.219-.51-.305-.774-.055-.16-.11-.323-.293-.35-.2-.031-.278.136-.356.276-.313.572-.434 1.202-.422 1.84.027 1.436.633 2.58 1.838 3.393.137.093.172.187.129.323-.082.28-.18.552-.266.833-.055.179-.137.217-.329.14a5.526 5.526 0 01-1.736-1.18c-.857-.828-1.631-1.742-2.597-2.458a11.365 11.365 0 00-.689-.471c-.985-.957.13-1.743.388-1.836.27-.098.093-.432-.779-.428-.872.004-1.67.295-2.687.684a3.055 3.055 0 01-.465.137 9.597 9.597 0 00-2.883-.102c-1.885.21-3.39 1.102-4.497 2.623C.082 8.606-.231 10.684.152 12.85c.403 2.284 1.569 4.175 3.36 5.653 1.858 1.533 3.997 2.284 6.438 2.14 1.482-.085 3.133-.284 4.994-1.86.47.234.962.327 1.78.397.63.059 1.236-.03 1.705-.128.735-.156.684-.837.419-.961-2.155-1.004-1.682-.595-2.113-.926 1.096-1.296 2.746-2.642 3.392-7.003.05-.347.007-.565 0-.845-.004-.17.035-.237.23-.256a4.173 4.173 0 001.545-.475c1.396-.763 1.96-2.015 2.093-3.517.02-.23-.004-.467-.247-.588zM11.581 18c-2.089-1.642-3.102-2.183-3.52-2.16-.392.024-.321.471-.235.763.09.288.207.486.371.739.114.167.192.416-.113.603-.673.416-1.842-.14-1.897-.167-1.361-.802-2.5-1.86-3.301-3.307-.774-1.393-1.224-2.887-1.298-4.482-.02-.386.093-.522.477-.592a4.696 4.696 0 011.529-.039c2.132.312 3.946 1.265 5.468 2.774.868.86 1.525 1.887 2.202 2.891.72 1.066 1.494 2.082 2.48 2.914.348.292.625.514.891.677-.802.09-2.14.11-3.054-.614zm1-6.44a.306.306 0 01.415-.287.302.302 0 01.2.288.306.306 0 01-.31.307.303.303 0 01-.304-.308zm3.11 1.596c-.2.081-.399.151-.59.16a1.245 1.245 0 01-.798-.254c-.274-.23-.47-.358-.552-.758a1.73 1.73 0 01.016-.588c.07-.327-.008-.537-.239-.727-.187-.156-.426-.199-.688-.199a.559.559 0 01-.254-.078c-.11-.054-.2-.19-.114-.358.028-.054.16-.186.192-.21.356-.202.767-.136 1.146.016.352.144.618.408 1.001.782.391.451.462.576.685.914.176.265.336.537.445.848.067.195-.019.354-.25.452z" fill="#4D6BFE">
   </path>
  </svg>',
  'copilot' => '<svg class="oc-brand-icon" viewBox="0 0 24 24" width="32" height="32" aria-hidden="true" focusable="false" fill="currentColor">
   <path d="M16.295 5.29l-0.242 0.986h-2.32c-1.721 0-3.22 1.197-3.638 2.902l-2.101 8.593H3.798c-2.44 0-4.229-2.342-3.637-4.761l2.106-8.612c0.557-2.274 2.556-3.87 4.85-3.87h5.54c2.44 0 4.23 2.343 3.638 4.761" fill="url(#lobe-icons-copilot-0-_R_0_)">
   </path>
   <path d="M16.295 5.29l-0.242 0.986h-2.32c-1.721 0-3.22 1.197-3.638 2.902l-2.101 8.593H3.798c-2.44 0-4.229-2.342-3.637-4.761l2.106-8.612c0.557-2.274 2.556-3.87 4.85-3.87h5.54c2.44 0 4.23 2.343 3.638 4.761" fill="url(#lobe-icons-copilot-1-_R_0_)">
   </path>
   <path d="M7.752 18.758l0.242-0.986h2.321c1.72 0 3.22-1.197 3.637-2.903l2.102-8.593h4.196c2.439 0 4.228 2.343 3.637 4.762l-2.107 8.611c-0.556 2.274-2.555 3.87-4.85 3.87h-5.54c-2.44 0-4.229-2.342-3.638-4.761" fill="url(#lobe-icons-copilot-2-_R_0_)">
   </path>
   <path d="M7.752 18.758l0.242-0.986h2.321c1.72 0 3.22-1.197 3.637-2.903l2.102-8.593h4.196c2.439 0 4.228 2.343 3.637 4.762l-2.107 8.611c-0.556 2.274-2.555 3.87-4.85 3.87h-5.54c-2.44 0-4.229-2.342-3.638-4.761" fill="url(#lobe-icons-copilot-3-_R_0_)">
   </path>
   <defs>
   <radialGradient cx="0" cy="0" gradientTransform="matrix(-9.77133 19.8405 38.9403 15.7727 12.674 0.587)" gradientUnits="userSpaceOnUse" id="lobe-icons-copilot-0-_R_0_" r="1">
   <stop offset=".25" stop-color="#109df2">
   </stop>
   <stop offset=".72" stop-color="#aad445">
   </stop>
   <stop offset=".97" stop-color="#ffd400">
   </stop>
   </radialGradient>
   <radialGradient cx="0" cy="0" gradientTransform="matrix(-9.94414 20.7959 24.6537 12.5336 21.948 4.756)" gradientUnits="userSpaceOnUse" id="lobe-icons-copilot-2-_R_0_" r="1">
   <stop offset=".07" stop-color="#8c48ff">
   </stop>
   <stop offset=".5" stop-color="#f2598a">
   </stop>
   <stop offset=".9" stop-color="#ffb152">
   </stop>
   </radialGradient>
   <linearGradient gradientUnits="userSpaceOnUse" id="lobe-icons-copilot-1-_R_0_" x1="8.275" x2="8.177" y1="0.534" y2="17.776">
   <stop stop-color="#3dcbff">
   </stop>
   <stop offset=".25" stop-color="#0588f7" stop-opacity="0">
   </stop>
   </linearGradient>
   <linearGradient gradientUnits="userSpaceOnUse" id="lobe-icons-copilot-3-_R_0_" x1="15.839" x2="15.829" y1="5.211" y2="9.907">
   <stop offset=".06" stop-color="#f8adfa">
   </stop>
   <stop offset=".71" stop-color="#a86edd" stop-opacity="0">
   </stop>
   </linearGradient>
   </defs>
  </svg>',
 ];
 return $logos[$brand];
}
add_action('template_redirect',function(){
 if(!is_page(3866))return;
 if(!defined('DONOTCACHEPAGE'))define('DONOTCACHEPAGE',true);
 nocache_headers();
},0);
add_filter('the_content',function($content){
 if(!is_page(3866)||!in_the_loop()||!is_main_query())return $content;
 // Always render the dashboard from this release. Historical editor content may
 // already contain an old odpc-oc section; reusing it freezes the public UI.
 // Live data is still sourced from the existing WordPress options below.
 $rows=get_option('odpc_oc_snapshot',[]);
 $out='<section class="odpc-oc"><style>.odpc-oc{background:#101923;color:#fff;padding:20px;border-radius:14px}.odpc-oc h2,.odpc-oc h3,.odpc-oc a{color:#fff}.odpc-oc details{background:#1d2937;padding:12px;margin:10px 0;border-radius:8px}.odpc-oc summary{cursor:pointer;font-weight:bold}.odpc-oc p{margin:8px 0}.odpc-oc .dot{display:inline-block;width:12px;height:12px;border-radius:50%;margin-right:8px}.odpc-oc{box-sizing:border-box;max-width:100%;overflow-wrap:anywhere;overflow:hidden;background:linear-gradient(145deg,#101d30,#0c1421);border:1px solid #263d58;box-shadow:0 12px 32px #0003}.odpc-oc *{box-sizing:border-box}.odpc-oc h2{font-size:clamp(1.45rem,4vw,2.1rem);letter-spacing:.025em;margin:0 0 6px}.odpc-oc>p{color:#c6d6e8}.odpc-oc details{border:1px solid #30445e;background:#17283c;border-radius:12px;padding:0;overflow:hidden;margin:12px 0}.odpc-oc summary{padding:16px 18px;min-height:52px;list-style-position:inside;outline-offset:-3px}.odpc-oc details[open]>summary{border-bottom:1px solid #30445e;background:#20354e}.odpc-oc details>p,.odpc-oc details>div,.odpc-oc details>small{margin:12px 16px}.odpc-oc details>p{line-height:1.55}.odpc-oc details>div{min-width:0}.odpc-oc details a{overflow-wrap:anywhere}.odpc-oc summary:focus-visible{outline:2px solid #7dbdff}.odpc-oc .oc-hero{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px}.odpc-oc .oc-demo{font-size:.76rem;letter-spacing:.06em;text-transform:uppercase;border:1px solid #4d8cbd;color:#c2e8ff;padding:6px 10px;border-radius:999px}.odpc-oc .oc-intro{font-size:.92rem;color:#c6d6e8;margin:0 0 16px}.odpc-oc .oc-section-label{font-size:.72rem;text-transform:uppercase;letter-spacing:.09em;color:#9eb8d4;margin:16px 0 6px}.odpc-oc .oc-status-strip{max-width:100%;overflow-x:auto;white-space:nowrap;scrollbar-width:thin;border:1px solid #30445e;border-radius:10px;background:#0d1a2b}.odpc-oc .oc-status-strip span{display:inline-block;padding:8px 0}@media(max-width:600px){.odpc-oc{padding:14px;border-radius:12px}.odpc-oc summary{padding:14px}.odpc-oc details>p,.odpc-oc details>div,.odpc-oc details>small{margin:10px 12px}.odpc-oc details>div[style*="grid"]{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:8px!important}.odpc-oc details>div[style*="grid"]>div{min-width:0}.odpc-oc details>div[style*="grid"] strong{font-size:clamp(.8rem,3vw,1.1rem)!important}}.odpc-oc .oc-card-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,190px),1fr));gap:10px;margin:12px 16px}.odpc-oc .oc-service-card{min-width:0;background:#101e30;border:1px solid #334b66;border-radius:12px;padding:13px;overflow-wrap:anywhere}.odpc-oc .oc-card-heading{display:flex;align-items:center;gap:10px;margin-bottom:10px}.odpc-oc .oc-brand-icon{width:32px;height:32px;flex:0 0 32px;object-fit:contain;border-radius:7px;background:#fff;color:#111827;padding:3px}.odpc-oc .oc-brand-fallback{display:grid;place-items:center;background:#284662;color:#fff;font-weight:700;font-size:13px}.odpc-oc .oc-card-heading strong{font-size:.92rem;line-height:1.2}.odpc-oc .oc-card-value{font-size:1.35rem;font-weight:750;line-height:1.2}.odpc-oc .oc-card-caption{display:block;color:#b5cbe1;font-size:.78rem;margin-top:6px;line-height:1.4}.odpc-oc .oc-card-status{display:inline-block;width:9px;height:9px;border-radius:50%;margin-right:6px;background:#9ca3af}.odpc-oc .oc-service-card small{color:#b5cbe1}@media(max-width:600px){.odpc-oc .oc-card-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin:10px 12px}.odpc-oc .oc-service-card{padding:10px}.odpc-oc .oc-card-heading{gap:7px}.odpc-oc .oc-brand-icon{width:28px;height:28px;flex-basis:28px}.odpc-oc .oc-card-value{font-size:1.12rem}}</style><div class="oc-hero" data-oc-version="'.esc_attr(ODPC_OC_VERSION).'"><h2>one.control</h2><span class="oc-demo">Öffentliche Übersicht</span></div><p class="oc-intro"><a href="'.esc_url(admin_url('tools.php?page=odpc-oc-operations')).'">Privaten Betriebsbereich öffnen</a> · WordPress-Anmeldung erforderlich</p><p><a href="https://allestörungen.de/" rel="noopener noreferrer">Allestörungen.de</a> · Störungsticker</p>'; $signals=get_option('odpc_oc_signals',[]); $rank=['critical'=>0,'major'=>1,'minor'=>2,'maintenance'=>3,'unknown'=>4,'none'=>5]; usort($signals,function($a,$b)use($rank){return ($rank[$a['indicator']]??4)<=>($rank[$b['indicator']]??4);}); $out.='<div class="oc-status-strip" style="padding:8px" tabindex="0">'; foreach($signals as $s){$fresh=time()-$s['observed']<900;$out.='<span style="margin-right:20px">'.esc_html($s['name'].' · '.($fresh?$s['description']:'Veraltet')).'</span>';} $out.='</div><details open><summary>KI-Agenten & Kontingente</summary><div class="oc-card-grid">';
 $brands=['ChatGPT'=>'openai','Oxana / Codex'=>'openai','Oxana / Work'=>'openai','Claude'=>'claude','Claire / Gemini'=>'gemini','Lee / DeepSeek'=>'deepseek','Monkey / Copilot'=>'copilot'];
 foreach($brands as $name=>$brand){
  $quota=$brand==='claude'?odpc_oc_claude_display():null;
  $out.='<div class="oc-service-card"><div class="oc-card-heading">'.odpc_oc_brand_logo($brand).'<strong>'.esc_html($name).'</strong></div>';
  if($quota!==null)$out.='<div class="oc-card-value">'.esc_html($quota[0]).'</div>';
  $out.='<span class="oc-card-caption">'.esc_html($quota[1]??'Keine aktuellen öffentlichen Kontingentdaten').'</span></div>';
 }
 $out.='</div></details><details open><summary>Webseiten – HTTP-Erreichbarkeit</summary><div class="oc-card-grid">';
 foreach(odpc_oc_targets() as $host){
  $r=$rows[$host]??[];$fresh=isset($r['observed'])&&$r['observed']<=time() && time()-$r['observed']<900;
  $colors=['green'=>'#008b45','orange'=>'#f59e0b','red'=>'#dc2626'];
  $color=$fresh?($colors[$r['status']]??'#9ca3af'):'#9ca3af';
  $label=$fresh?('HTTP '.($r['http']??'Fehler').' · '.($r['ms']??'—').' ms · '.wp_date('d.m. H:i:s',$r['observed'])):'Keine aktuellen Daten';
  $out.='<div class="oc-service-card"><div class="oc-card-heading"><img class="oc-brand-icon" src="'.esc_url('https://www.google.com/s2/favicons?domain='.rawurlencode($host).'&sz=64').'" alt="" loading="lazy" decoding="async"><strong>'.esc_html($host).'</strong></div><div class="oc-card-value"><span class="oc-card-status" style="background:'.esc_attr($color).'"></span>'.esc_html($fresh?($r['status']==='green'?'Online':'Prüfen'):'Unbekannt').'</div><span class="oc-card-caption">'.esc_html($label).'</span><small>Updates, Backup und SSL-Ablauf: noch nicht verbunden</small></div>';
 }
 $out.='</div></details>';
 foreach(['Google Analytics & SEO','Hardware','Hosting & Cloud','Software & Sicherheit','GitHub & Automatisierung','Kosten & Lizenzen'] as $name){$out.='<details><summary>'.esc_html($name).'</summary><p>Datenquelle noch nicht verbunden.</p></details>';}
 return $out.'<small>powered by odpc.de</small></section>';
},9999);

 // Public aggregate runtime metrics; never expose versions, paths or security findings.
 add_filter('the_content',function($content){
 if(!is_page(3866)||!in_the_loop()||!is_main_query()||strpos($content,'class="odpc-oc"')===false)return $content;
 $active=(array)get_option('active_plugins',[]);
 $signals=(array)get_option('odpc_oc_signals',[]);
 $github='Keine aktuellen Statusdaten';
 foreach($signals as $s){if(($s['name']??'')==='GitHub'&&time()-(int)($s['observed']??0)<900){$github=(string)($s['description']??'Unbekannt');break;}}
 $google=get_option('odpc_oc_google_service_report',[]);
 $google_status='Noch keine aktuellen Google-Importdaten vorhanden';
 if(is_array($google)&&isset($google['observed'],$google['start'],$google['end'],$google['sc'],$google['ga4'])&&is_numeric($google['observed'])&&$google['observed']<=time()){
  $valid_dates=is_string($google['start'])&&is_string($google['end'])&&preg_match('/^\\d{4}-\\d{2}-\\d{2}$/',$google['start'])&&preg_match('/^\\d{4}-\\d{2}-\\d{2}$/',$google['end']);
  $fields=['ga4'=>['activeUsers'=>'Aktive Nutzer','sessions'=>'Sitzungen','screenPageViews'=>'Seitenaufrufe'],'sc'=>['clicks'=>'Google-Klicks','impressions'=>'Google-Impressionen']];
  $valid=$valid_dates;
  foreach($fields as $group=>$metrics){if(!isset($google[$group])||!is_array($google[$group])){$valid=false;break;}foreach($metrics as $key=>$label){$n=$google[$group][$key]??null;if(!is_int($n)||$n<0){$valid=false;break;}}}
  if($valid){
   $age=time()-(int)$google['observed'];
   $state=$age<=3*DAY_IN_SECONDS?'Aktuell':'Letzter verfügbarer Stand (Import veraltet)';
   $google_status='<strong>'.esc_html($state).'</strong><br>Berichtszeitraum: '.esc_html($google['start'].' bis '.$google['end']).' · Import: '.esc_html(wp_date('d.m.Y H:i',(int)$google['observed'])).' Uhr';
   $google_status.='<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px;margin-top:12px">';
   foreach($fields as $group=>$metrics){foreach($metrics as $key=>$label){$google_status.='<div style="border:1px solid #536171;border-radius:8px;padding:12px"><strong style="font-size:1.35rem">'.esc_html(number_format_i18n($google[$group][$key])).'</strong><br><small>'.esc_html($label).'</small></div>';}}
   $google_status.='</div><small>Aggregierte Messwerte aus Google Analytics 4 und Google Search Console; keine Echtzeitdaten.</small>';
  }
 }
 $fs=get_option('odpc_oc_fs_snapshot',[]);
 $ft=$fs['observed']??0;
 $hosting_status='WordPress-Seite generiert: '.wp_date('H:i:s').' Uhr (keine unabhängige Verfügbarkeitsmessung).';
 if(is_int($ft)&&$ft>0&&$ft<=time()&&odpc_oc_fs_normalize($fs['total']??null,$fs['free']??null,$ft)!==null){
  $hosting_status.=' Dateisystem-Monitoring: '.(time()-$ft<=3600?'Aktuell':'Veraltet').' · Messzeitpunkt '.wp_date('d.m.Y H:i:s',$ft).' Uhr.';
 }else{$hosting_status.=' Dateisystem-Monitoring: keine validierte Messung.';}
 $hosting_status.=' Speicherwerte und technische Details nur im Administrationsbereich.';
 $modules=[
 'Google Analytics & SEO'=>$google_status,
 'Hosting & Cloud'=>$hosting_status,
 'Software & Sicherheit'=>count($active).' aktive reguläre Plugins · Sicherheitsdetails nicht öffentlich',
 'GitHub & Automatisierung'=>'GitHub-Dienststatus: '.$github.' · Repository-Deploymentdaten noch nicht verbunden'
 ];
 foreach($modules as $name=>$value){
 $pattern='~(<summary>'.preg_quote(esc_html($name),'~').'</summary>)\s*<p>Datenquelle noch nicht verbunden\.</p>~u';
 $content=preg_replace_callback($pattern,function($m)use($value,$name){return $m[1].'<div>'.($name==='Google Analytics & SEO'?$value:esc_html($value)).'</div>';},$content,1)??$content;
 }
 return $content;
 },10000);

 // Read-only public repository workflow summary; no credentials or private logs.
 add_action('odpc_oc_poll',function(){
 if(get_transient('odpc_oc_gh_poll'))return;
 set_transient('odpc_oc_gh_poll',1,300);
 $url='https://api.github.com/repos/oliverdering/odpc-sitebot/actions/runs?per_page=20&branch=main';
 $res=wp_safe_remote_get($url,['timeout'=>8,'redirection'=>0,'headers'=>['Accept'=>'application/vnd.github+json','User-Agent'=>'ODPC-one-control'],'limit_response_size'=>524288]);
 if(is_wp_error($res)||wp_remote_retrieve_response_code($res)!==200)return;
 $data=json_decode(wp_remote_retrieve_body($res),true);
 if(!isset($data['workflow_runs'])||!is_array($data['workflow_runs']))return;
 $counts=['success'=>0,'failure'=>0,'pending'=>0,'other'=>0];$latest=null;$runs=[];
 foreach($data['workflow_runs'] as $run){
 $key=($run['status']??'')!=='completed'?'pending':($run['conclusion']??'other');
 if(!isset($counts[$key]))$key='other';
 $counts[$key]++;
 if($latest===null&&($run['name']??'')==='one.control production deployment')$latest=['status'=>$key,'id'=>(int)($run['id']??0)];
 $id=$run['id']??null;$name=$run['name']??null;$updated=$run['updated_at']??null;
 if(count($runs)<10&&is_int($id)&&$id>0&&is_string($name)&&$name!==''&&strlen($name)<=160&&is_string($updated)){
  $ts=strtotime($updated);
  if($ts&&$ts<=time()+60)$runs[]=['id'=>$id,'name'=>$name,'state'=>$key,'updated'=>$ts];
 }
 }
 update_option('odpc_oc_gh_summary',['counts'=>$counts,'latest'=>$latest,'runs'=>$runs,'observed'=>time()],false);
 },20);
 add_filter('the_content',function($content){
 if(!is_page(3866)||!in_the_loop()||!is_main_query()||strpos($content,'class="odpc-oc"')===false)return $content;
 $g=get_option('odpc_oc_gh_summary',[]);
 $now=time();$observed=(int)($g['observed']??0);
 $has_snapshot=$observed>0&&$observed<=$now&&is_array($g['counts']??null);
 $label='Repository-Workflowdaten: kein Messstand verfügbar';
 if($has_snapshot){
 $n=$g['counts'];$label=sprintf('Letzte %d Workflow-Läufe (main): %d erfolgreich · %d fehlgeschlagen · %d laufend/wartend · %d sonstige',array_sum($n),$n['success'],$n['failure'],$n['pending'],$n['other']);
 $label.=' · Stand '.wp_date('d.m. H:i:s',$observed).($now-$observed>=900?' · veraltet':'');
 }
 $html='<div class="oc-task-monitor"><p>'.esc_html($label).'</p>';
 $html.='<p><a href="https://github.com/oliverdering/odpc-sitebot/actions?query=branch%3Amain">GitHub Actions öffnen</a></p>';
 if($has_snapshot&&!empty($g['runs'])&&is_array($g['runs'])){
  $states=['success'=>'Erfolgreich','failure'=>'Fehlgeschlagen','pending'=>'Läuft / wartet','other'=>'Sonstiger Status'];
  $html.='<ul class="oc-task-list" style="list-style:none;padding:0;margin:8px 0">';
  foreach(array_slice($g['runs'],0,10) as $run){
   if(!is_array($run)||!isset($run['id'],$run['name'],$run['state'],$run['updated']))continue;
   $id=(int)$run['id'];$ts=(int)$run['updated'];if($id<=0||$ts<=0)continue;
   $state=$states[$run['state']]??'Unbekannt';
   $html.='<li style="padding:9px 0;border-bottom:1px solid #ffffff24"><a href="'.esc_url('https://github.com/oliverdering/odpc-sitebot/actions/runs/'.$id).'" target="_blank" rel="noopener noreferrer">'.esc_html($run['name']).'</a> · <strong>'.esc_html($state).'</strong><br><small>'.esc_html(wp_date('d.m.Y H:i',$ts)).' · GitHub Actions</small></li>';
  }
  $html.='</ul><small>Bis zu 10 GitHub-Actions-Läufe auf main. Quelle: öffentliche GitHub-API.</small>';
 }
 $html.='</div>';
 return str_replace('Repository-Deploymentdaten noch nicht verbunden',$html,$content);
 },10001);

 function odpc_oc_backup_status($backup,$now){
  $result=['state'=>'unknown','observed'=>null,'ageSeconds'=>null,'restoreVerified'=>false];
  if(!is_array($backup)||!isset($backup['backup_time']))return $result;
  $raw=$backup['backup_time'];
  if(!is_int($raw)&&!(is_string($raw)&&ctype_digit($raw)))return $result;
  $stamp=(int)$raw;
  if($stamp<=0||$stamp>$now)return $result;
  $result['observed']=$stamp;$result['ageSeconds']=$now-$stamp;
  if(!empty($backup['errors'])||in_array($backup['success']??null,[false,0,'0'],true))$result['state']='reported_error';
  elseif(in_array($backup['success']??null,[true,1,'1'],true))$result['state']=$result['ageSeconds']<=7*DAY_IN_SECONDS?'reported_success':'stale';
  return $result;
 }
 function odpc_oc_backup_schedule($now){
  $schedule=[];
  foreach(['files'=>'updraft_backup','database'=>'updraft_backup_database'] as $kind=>$hook){
   $next=wp_next_scheduled($hook);
   $schedule[$kind]=['scheduled'=>$next!==false,'overdue'=>$next!==false&&$next<$now-3600,'nextRun'=>$next!==false?(int)$next:null];
  }
  return $schedule;
 }
 function odpc_oc_backup_configuration(){
  $services=get_option('updraft_service',[]);
  $config=['pluginLoaded'=>class_exists('UpdraftPlus',false),'remoteDestinationConfigured'=>false];
  foreach((array)$services as $service){
   if(is_string($service)&&$service!==''&&$service!=='none')$config['remoteDestinationConfigured']=true;
  }
  $intervals=['manual','hourly','every2hours','every4hours','every8hours','every12hours','daily','weekly','fortnightly','monthly'];
  foreach(['files'=>'updraft_interval','database'=>'updraft_interval_database'] as $kind=>$option){
   $interval=get_option($option,null);
   $config[$kind]=in_array($interval,$intervals,true)?$interval:'unknown';
  }
  foreach(['filesRetention'=>'updraft_retain','databaseRetention'=>'updraft_retain_db'] as $kind=>$option){
   $value=get_option($option,null);
   $config[$kind]=is_numeric($value)&&(int)$value>=0&&(int)$value<=10000?(int)$value:null;
  }
  return $config;
 }
 // Private operational diagnostics: never expose backup age or update inventory publicly.
 add_action('admin_menu',function(){
  add_management_page('one.control Betriebsstatus','one.control Betriebsstatus','manage_options','odpc-oc-operations',function(){
   if(!current_user_can('manage_options'))return;
   $now=time();
   $backup=odpc_oc_backup_status(get_option('updraft_last_backup',[]),$now);
   $config=odpc_oc_backup_configuration();
   $labels=['unknown'=>'Nicht nachgewiesen','reported_error'=>'Fehler gemeldet','reported_success'=>'Erfolg gemeldet','stale'=>'Erfolg gemeldet, älter als 7 Tage'];
   $updates=get_site_transient('update_plugins');
   $count=is_object($updates)&&isset($updates->response)&&is_array($updates->response)?count($updates->response):null;
   echo '<div class="wrap"><h1>one.control Betriebsstatus</h1><nav aria-label="one.control">';
   echo '<a href="'.esc_url(home_url('/one-control')).'">Öffentliche Übersicht</a> · ';
   echo '<a href="'.esc_url(admin_url('tools.php?page=odpc-oc-integrations')).'">Kontingente und Schnittstellen</a> · ';
   echo '<a href="'.esc_url(admin_url('tools.php?page=odpc-oc-chatgpt-tasks')).'">ChatGPT-Aufgaben</a></nav>';
   echo '<h2>ODPC Career &amp; Business</h2><p><a href="'.esc_url('https://github.com/oliverdering/odpc-mail-monitor/issues/13').'">Privates Betriebsprotokoll öffnen</a></p>';
   echo '<h2>Backup-Monitoring</h2><p>UpdraftPlus: '.esc_html($config['pluginLoaded']?'Aktiv':'Nicht erkannt').'</p>';
   echo '<p>Letzter gemeldeter Lauf: '.esc_html($backup['observed']?wp_date('d.m.Y H:i',$backup['observed']):'Kein Lauf nachgewiesen').'</p>';
   echo '<p>Backup-Status: '.esc_html($labels[$backup['state']]).' · Wiederherstellungsprüfung: ausstehend</p>';
   foreach(odpc_oc_backup_schedule($now) as $kind=>$schedule){
    $next=$schedule['nextRun'];
    $label=$next?wp_date('d.m.Y H:i',$next).($schedule['overdue']?' · überfällig':''):'Kein automatischer Lauf geplant';
    echo '<p>'.esc_html(($kind==='files'?'Dateien':'Datenbank').': '.$label).'</p>';
   }
   echo '<p>Externes Sicherungsziel: '.esc_html($config['remoteDestinationConfigured']?'Konfiguriert':'Nicht konfiguriert').'</p>';
   echo '<p>Gemeldete Plugin-Updates (WordPress-Cache): '.esc_html($count===null?'Keine Daten':(string)$count).'</p></div>';
  });
 });

 // TLS expiry collector: fixed allowlist, verified peer, bounded daily network work.
 add_action('odpc_oc_poll',function(){
  if(get_transient('odpc_oc_tls_poll'))return;
  set_transient('odpc_oc_tls_poll',1,DAY_IN_SECONDS);
  $out=[];
  foreach(odpc_oc_targets() as $host){
   $row=['observed'=>time(),'status'=>'unavailable'];
   if(function_exists('stream_socket_client')&&function_exists('openssl_x509_parse')){
    $ctx=stream_context_create(['ssl'=>['capture_peer_cert'=>true,'verify_peer'=>true,'verify_peer_name'=>true,'peer_name'=>$host,'SNI_enabled'=>true]]);
    $errno=0;$errstr='';
    $socket=@stream_socket_client('tls://'.$host.':443',$errno,$errstr,4,STREAM_CLIENT_CONNECT,$ctx);
    if(is_resource($socket)){
     $params=stream_context_get_params($socket);
     fclose($socket);
     $cert=$params['options']['ssl']['peer_certificate']??null;
     $parsed=$cert?openssl_x509_parse($cert):false;
     if(is_array($parsed)&&isset($parsed['validTo_time_t'])){
      $row['expires']=(int)$parsed['validTo_time_t'];
      $row['status']=$row['expires']<=time()?'expired':($row['expires']-time()<14*DAY_IN_SECONDS?'warning':'ok');
     }
    }
   }
   $out[$host]=$row;
  }
  update_option('odpc_oc_tls_snapshot',$out,false);
 },30);
 add_filter('the_content',function($content){
  if(!is_page(3866)||!in_the_loop()||!is_main_query()||strpos($content,'class="odpc-oc"')===false)return $content;
  $rows=get_option('odpc_oc_tls_snapshot',[]);
  $html='<details><summary>SSL / TLS Zertifikate</summary>';
  foreach(odpc_oc_targets() as $host){
   $r=is_array($rows)?($rows[$host]??[]):[];
   $now=time();$seen=(int)($r['observed']??0);
   $label='Keine aktuellen verifizierten Messdaten';
   if($seen>0&&$seen<=$now&&$now-$seen<2*DAY_IN_SECONDS){
    if(isset($r['expires'])){$days=(int)floor(((int)$r['expires']-$now)/DAY_IN_SECONDS);$label=$days<0?'Abgelaufen':($days<14?'Warnung: ':'Gültig: ').$days.' Tage Restlaufzeit';}
    else $label='TLS-Prüfung nicht erfolgreich';
   }
   $html.='<p>'.esc_html($host.' · '.$label.($seen>0&&$seen<=$now?' · Messung '.wp_date('d.m.Y H:i',$seen).' Uhr':'')).'</p>';
  }
  $html.='</details>';
  $anchor='<small>powered by odpc.de</small>';
  return strpos($content,$anchor)!==false?str_replace($anchor,$html.$anchor,$content):$content;
 },10002);

 // Versioned quota gateway. Dedicated per-agent secrets supplied via server configuration.
 function odpc_oc_gateway_agents(){
  return ['oxana-codex'=>'OpenAI','oxana-work'=>'OpenAI','claude'=>'Anthropic','claire'=>'Google','lee'=>'DeepSeek','monkey'=>'Microsoft','wpvibe'=>'WPVibe'];
 }
 add_action('rest_api_init',function(){
  register_rest_route('one-control/v1','/metrics/(?P<agent>[a-z-]+)',[
   'methods'=>'POST',
   'permission_callback'=>function($req){
    $agent=$req['agent'];$agents=odpc_oc_gateway_agents();
    if(!isset($agents[$agent]))return false;
    $key=odpc_oc_agent_key($agent);
    $provided=$req->get_header('x-odpc-key');
    return is_ssl()&&is_string($key)&&strlen($key)>=32&&is_string($provided)&&hash_equals($key,$provided);
   },
   'callback'=>__NAMESPACE__.'\\odpc_oc_store_agent_observation'
  ]);
 });

function odpc_oc_agent_key($agent){
    if(!isset(odpc_oc_gateway_agents()[$agent]))return false;
    $name='ODPC_OC_KEY_'.strtoupper(str_replace('-','_',$agent));
    $key=getenv($name);
    if(is_string($key)&&strlen($key)>=32)return $key;
    // Optional administrator-defined constant in protected server configuration.
    if(defined($name)){
        $key=constant($name);
        if(is_string($key)&&strlen($key)>=32)return $key;
    }
    return false;
}

// Bounded history of actual HTTP observations; no extra network requests.
function odpc_oc_history_append($history,$snapshot,$now){
 $out=[];
 foreach(odpc_oc_targets() as $host){
  $samples=[];
  foreach(array_merge((array)($history[$host]??[]),isset($snapshot[$host])?[$snapshot[$host]]:[]) as $row){
   if(!is_array($row))continue;
   $t=$row['observed']??null;$ms=$row['ms']??null;$http=$row['http']??null;
   if(!is_int($t)||$t>$now||$t<$now-86400||!is_numeric($ms)||!is_finite((float)$ms)||$ms<0||$ms>120000)continue;
   if($http!==null&&(!is_int($http)||$http<100||$http>599))continue;
   $samples[$t]=['observed'=>$t,'ms'=>(float)$ms,'http'=>$http];
  }
  ksort($samples,SORT_NUMERIC);
  $out[$host]=array_values(array_slice($samples,-300,null,true));
 }
 return $out;
}
add_action('odpc_oc_poll',function(){
 global $wpdb;
 $lock='odpc_oc_history_'.substr(hash('sha256',$wpdb->options),0,32);
 if((string)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 2)',$lock))!=='1')return;
 try{
  wp_cache_delete('odpc_oc_http_history','options');
  wp_cache_delete('notoptions','options');
  $history=odpc_oc_history_append((array)get_option('odpc_oc_http_history',[]),(array)get_option('odpc_oc_snapshot',[]),time());
  update_option('odpc_oc_http_history',$history,false);
 }finally{$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));}
},40);

add_filter('the_content',function($content){
 if(!is_page(3866)||!in_the_loop()||!is_main_query()||strpos($content,'class="odpc-oc"')===false)return $content;
 $now=time();$history=odpc_oc_history_append((array)get_option('odpc_oc_http_history',[]),[],$now);
 $html='<details><summary>HTTP-Messhistorie – 24 Stunden</summary><p>Erfolgsquote der vorhandenen Messungen (HTTP 2xx), keine garantierte Verfügbarkeit.</p>';
 foreach($history as $host=>$rows){
  $n=count($rows);$ok=0;$max=1;$points=[];
  foreach($rows as $row){if($row['http']>=200&&$row['http']<300){$ok++;$max=max($max,$row['ms']);}}
  $html.='<p><strong>'.esc_html($host).'</strong> · '.esc_html($n?number_format_i18n(100*$ok/$n,1).' % · '.$n.' Messungen':'Keine Messungen').'</p>';
  if(!$ok)continue;
  $html.='<svg viewBox="0 0 300 64" width="100%" role="img" aria-label="Antwortzeit erfolgreicher HTTP-Messungen">';
  foreach($rows as $row){
   if($row['http']<200||$row['http']>=300)continue;
   $x=round(4+292*($row['observed']-$now+86400)/86400,2);
   $y=round(60-56*$row['ms']/$max,2);
   $html.='<circle cx="'.esc_attr($x).'" cy="'.esc_attr($y).'" r="1.8" fill="#38bdf8"/>';
  }
  $html.='</svg><small>Skala: 0 bis '.esc_html(number_format_i18n($max,0)).' ms · letzte 24 Stunden</small>';
 }
 $html.='</details>';
 return str_replace('<small>powered by odpc.de</small>',$html.'<small>powered by odpc.de</small>',$content);
},10003);

add_filter('the_content',function($content){
 if(!is_page(3866)||!in_the_loop()||!is_main_query()||strpos($content,'class="odpc-oc"')===false)return $content;
 $content=str_replace('Updates, Backup und SSL-Ablauf: noch nicht verbunden','SSL: siehe Zertifikatsübersicht · Backup und Updates: interne Betriebsprüfung',$content);
 $css='<style>.odpc-oc{box-sizing:border-box;min-width:0;overflow-wrap:anywhere}.odpc-oc details{min-width:0}.odpc-oc summary{min-height:44px;padding:10px 0;box-sizing:border-box}.odpc-oc summary:focus-visible,.odpc-oc a:focus-visible{outline:2px solid #38bdf8;outline-offset:3px}.odpc-oc svg{display:block;max-width:100%;height:auto}@media(max-width:480px){.odpc-oc{padding:10px}.odpc-oc details{padding:8px}}</style>';
 return str_replace('<section class="odpc-oc">','<section class="odpc-oc">'.$css,$content);
},10004);

function odpc_oc_store_balance($p,$size,$now){
 $bad=new \WP_Error('invalid_metric','Invalid balance observation',['status'=>400]);
 if($size>4096||($p['schemaVersion']??null)!==1||($p['agent']??null)!=='lee'||($p['provider']??null)!=='DeepSeek'||($p['product']??null)!=='DeepSeek API'||($p['source']??null)!=='DeepSeek API'||!is_bool($p['available']??null))return $bad;
 $stamp=$p['observedAt']??null;
 if(!is_string($stamp)||!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/D',$stamp))return $bad;
 $t=strtotime($stamp);
 if(!$t||gmdate('Y-m-d\TH:i:s\Z',$t)!==$stamp||$t>$now||$now-$t>900)return $bad;
 $entries=$p['balances']??null;
 if(!is_array($entries)||count($entries)<1||count($entries)>2)return $bad;
 $rows=[];
 foreach($entries as $entry){
  if(!is_array($entry))return $bad;
  $currency=$entry['currency']??null;
  if(!in_array($currency,['USD','CNY'],true)||isset($rows[$currency]))return $bad;
  $row=['currency'=>$currency];
  foreach(['total_balance','granted_balance','topped_up_balance'] as $field){
   $v=$entry[$field]??null;
   if(!is_string($v)||!preg_match('/^\d{1,10}(?:\.\d{1,8})?$/D',$v)||(float)$v>1000000000)return $bad;
   $row[$field]=$v;
  }
  $rows[$currency]=$row;
 }
 global $wpdb;
 $option='odpc_oc_metric_lee_balance';
 $lock='odpc_oc_'.substr(hash('sha256',$wpdb->options.':lee'),0,40);
 if((string)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 2)',$lock))!=='1')return new \WP_Error('busy','Retry later',['status'=>503]);
 try{
  wp_cache_delete($option,'options');wp_cache_delete('notoptions','options');
  $old=get_option($option,[]);
  if((int)($old['observedAt']??0)>=$t)return new \WP_Error('replay','Duplicate observation',['status'=>409]);
  if($now-(int)($old['receivedAt']??0)<30)return new \WP_Error('rate_limit','Retry later',['status'=>429]);
  $row=['schemaVersion'=>1,'agent'=>'lee','provider'=>'DeepSeek','metricType'=>'balance','product'=>'DeepSeek API','source'=>'DeepSeek API','available'=>$p['available'],'balances'=>array_values($rows),'observedAt'=>$t,'receivedAt'=>$now,'publicationApproved'=>false];
  if(!update_option($option,$row,false))return new \WP_Error('storage_failed','Observation not stored',['status'=>503]);
  return rest_ensure_response(['accepted'=>true,'publicationApproved'=>false]);
 }finally{$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));}
}

function odpc_oc_store_wpvibe($p,$size,$now){
 $bad=new \WP_Error('invalid_metric','Invalid usage observation',['status'=>400]);
 if($size>4096||!is_array($p)||($p['schemaVersion']??null)!==1||($p['agent']??null)!=='wpvibe'||($p['provider']??null)!=='WPVibe'||($p['metricType']??null)!=='quota'||($p['unit']??null)!=='calls'||($p['window']??null)!=='rolling24h'||($p['source']??null)!=='WPVibe get_profile'||($p['status']??null)!=='ok')return $bad;
 foreach(['used','limit','remaining'] as $k){if(!is_int($p[$k]??null)||$p[$k]<0||$p[$k]>999999999)return $bad;}
 if($p['limit']===0||$p['remaining']!==max(0,$p['limit']-$p['used']))return $bad;
 $s=$p['observedAt']??null;
 if(!is_string($s)||!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/D',$s))return $bad;
 $t=strtotime($s);
 if(!$t||gmdate('Y-m-d\TH:i:s\Z',$t)!==$s||$t>$now||$now-$t>900)return $bad;
 global $wpdb;
 $option='odpc_oc_metric_wpvibe_calls';
 $lock='odpc_oc_'.substr(hash('sha256',$wpdb->options.':wpvibe'),0,40);
 if((string)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 2)',$lock))!=='1')return new \WP_Error('busy','Retry later',['status'=>503]);
 try{
 wp_cache_delete($option,'options');wp_cache_delete('notoptions','options');
 $old=get_option($option,[]);
 if((int)($old['observedAt']??0)>=$t)return new \WP_Error('replay','Duplicate observation',['status'=>409]);
 if($now-(int)($old['receivedAt']??0)<30)return new \WP_Error('rate_limit','Retry later',['status'=>429]);
 $row=['schemaVersion'=>1,'agent'=>'wpvibe','provider'=>'WPVibe','metricType'=>'quota','unit'=>'calls','window'=>'rolling24h','used'=>$p['used'],'limit'=>$p['limit'],'remaining'=>$p['remaining'],'remainingPercent'=>100*$p['remaining']/$p['limit'],'observedAt'=>$t,'receivedAt'=>$now,'source'=>'WPVibe get_profile','status'=>'ok','publicationApproved'=>false];
 if(!update_option($option,$row,false))return new \WP_Error('storage_failed','Observation not stored',['status'=>503]);
 $history=get_option('odpc_oc_wpvibe_history',[]);
 if(!is_array($history))$history=[];
 $history=array_values(array_filter($history,function($v)use($now){return is_array($v)&&isset($v['observedAt'])&&$v['observedAt']>=$now-7*86400&&$v['observedAt']<=$now;}));
 $history[]=['observedAt'=>$t,'used'=>$row['used'],'limit'=>$row['limit'],'remaining'=>$row['remaining']];
 update_option('odpc_oc_wpvibe_history',array_slice($history,-168),false);

 return rest_ensure_response(['accepted'=>true,'publicationApproved'=>false]);
 }finally{$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));}
}
add_action('admin_menu',function(){
 add_management_page('one.control Schnittstellen','one.control Schnittstellen','manage_options','odpc-oc-integrations',function(){
 if(!current_user_can('manage_options'))return;
 $r=get_option('odpc_oc_metric_wpvibe_calls',[]);
 $t=(int)($r['observedAt']??0);$now=time();
 $label='Keine aktuellen Messwerte';
 if($t>0&&$t<=$now&&$now-$t<=5400&&isset($r['used'],$r['limit'],$r['remaining']))$label=sprintf('%d von %d Aufrufen verbraucht; %d verbleibend. Stand %s',$r['used'],$r['limit'],$r['remaining'],wp_date('d.m.Y H:i:s',$t));
 echo '<div class="wrap"><h1>one.control Schnittstellen</h1><h2>WPVibe</h2><p>'.esc_html($label).'</p><p>Rollierende 24 Stunden; kein fester Reset-Zeitpunkt.</p>';
 echo odpc_oc_wpvibe_chart(get_option('odpc_oc_wpvibe_history',[]),$now);
 echo odpc_oc_private_agents($now);
 echo '<h2>Agenten-Gateway</h2><ul>';
 foreach(odpc_oc_gateway_agents() as $agent=>$provider){
  $status=odpc_oc_agent_key($agent)!==false?'Schlüssel im Server verfügbar':'Schlüssel fehlt';
  echo '<li>'.esc_html($agent.' · '.$provider.' · '.$status).'</li>';
 }
 echo '</ul>';
 echo odpc_oc_readiness_view($now);
 echo odpc_oc_host_resources_view($now);
 echo odpc_oc_fs_view($now);
 echo odpc_oc_costs_view();
 echo odpc_oc_hardware_view(time());
 echo '</div>';
 });
});

add_action('rest_api_init',function(){
 register_rest_route('one-control/v1','/admin-import/wpvibe',[
 'methods'=>'POST',
 'permission_callback'=>function(){return is_ssl()&&current_user_can('manage_options');},
 'callback'=>function($req){return odpc_oc_store_wpvibe($req->get_json_params(),strlen($req->get_body()),time());}
 ]);
});

function odpc_oc_wpvibe_chart($history,$now){
 if(!is_array($history))$history=[];
 $dots=[];$count=0;
 foreach(array_slice($history,-168) as $v){
 if(!is_array($v)||!isset($v['observedAt'],$v['limit'],$v['remaining']))continue;
 $t=$v['observedAt'];$l=$v['limit'];$r=$v['remaining'];
 if(!is_int($t)||!is_int($l)||!is_int($r)||$t<$now-604800||$t>$now||$l<=0||$r<0||$r>$l)continue;
 $x=40+560*($t-($now-604800))/604800;$y=120-100*$r/$l;
 $dots[]='<circle cx="'.esc_attr(number_format($x,2,'.','')).'" cy="'.esc_attr(number_format($y,2,'.','')).'" r="3" fill="#2271b1"><title>'.esc_html(wp_date('d.m. H:i',$t).' — '.round(100*$r/$l,1).'% verbleibend').'</title></circle>';
 $count++;
 }
 if(!$count)return '<h2>Kontingenthistorie</h2><p>Noch keine historischen Messwerte.</p>';
 return '<h2>Kontingenthistorie – 7 Tage</h2><p>'.esc_html((string)$count).' tatsächliche Messpunkte</p><svg role="img" aria-label="Verbleibendes Kontingent in Prozent, letzte sieben Tage" viewBox="0 0 640 150" style="width:100%;max-width:800px;height:auto"><path d="M40 20H600 M40 70H600 M40 120H600" stroke="#aaa" fill="none"/><g fill="currentColor" font-size="10"><text x="0" y="24">100%</text><text x="0" y="74">50%</text><text x="0" y="124">0%</text><text x="40" y="140">-7 Tage</text><text x="575" y="140">Jetzt</text></g>'.implode('',$dots).'</svg>';
}

function odpc_oc_store_agent_observation($req){
    $agent=$req['agent'];$agents=odpc_oc_gateway_agents();if(!isset($agents[$agent]))return new \WP_Error('invalid_metric','Unknown agent',['status'=>400]);$p=$req->get_json_params();$now=time();
    $bad=function(){return new \WP_Error('invalid_metric','Invalid observation',['status'=>400]);};
    if($agent==='wpvibe')return odpc_oc_store_wpvibe($p,strlen($req->get_body()),$now);
    if($agent==='lee'&&is_array($p)&&($p['metricType']??null)==='balance')return odpc_oc_store_balance($p,strlen($req->get_body()),$now);
    if(strlen($req->get_body())>4096||!is_array($p)||($p['schemaVersion']??null)!==1||($p['agent']??null)!==$agent||($p['provider']??null)!==$agents[$agent]||($p['metricType']??null)!=='quota'||($p['unit']??null)!=='percent'||($p['status']??null)!=='ok')return $bad();
    foreach(['product','plan','window','source'] as $k){if(!isset($p[$k])||!is_string($p[$k])||!preg_match('/^[a-zA-Z0-9 ._\/-]{1,80}$/D',$p[$k]))return $bad();}
    $v=$p['remainingPercent']??null;
    if((!is_int($v)&&!is_float($v))||!is_finite((float)$v)||$v<0||$v>100)return $bad();
    $stamp=$p['observedAt']??null;$reset=$p['resetAt']??null;
    $parse=function($s){return is_string($s)&&preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/D',$s)?strtotime($s):false;};
    $t=$parse($stamp);$end=$parse($reset);
    if(!$t||$t>$now||$now-$t>900||!$end||$end<=$now)return $bad();
    if(!in_array($p['window'],['5h','7d','monthly'],true))return $bad();
    $option='odpc_oc_metric_'.str_replace('-','_',$agent).'_'.$p['window'];
    global $wpdb;
    $lock='odpc_oc_'.substr(hash('sha256',$wpdb->options.':'.$agent),0,40);
    if((string)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 2)',$lock))!=='1')
     return new \WP_Error('busy','Retry later',['status'=>503]);
    try {
    wp_cache_delete($option,'options');
    wp_cache_delete('notoptions','options');
    $old=get_option($option,[]);
    if((int)($old['observedAt']??0)>=$t)return new \WP_Error('replay','Duplicate or older observation',['status'=>409]);
    if($now-(int)($old['receivedAt']??0)<30)return new \WP_Error('rate_limit','Retry later',['status'=>429]);
    // Private storage only until an administrator explicitly enables publication.
    $row=['schemaVersion'=>1,'agent'=>$agent,'provider'=>$agents[$agent],'metricType'=>'quota','unit'=>'percent','remainingPercent'=>(float)$v,'usedPercent'=>100-(float)$v,'observedAt'=>$t,'receivedAt'=>$now,'resetAt'=>$end,'status'=>'ok','publicationApproved'=>false];
    foreach(['product','plan','window','source'] as $k)$row[$k]=$p[$k];
    if(!update_option($option,$row,false))return new \WP_Error('storage_failed','Observation not stored',['status'=>503]);
    return rest_ensure_response(['accepted'=>true,'publicationApproved'=>false]);
    } finally {
     $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));
    }
}
add_action('rest_api_init',function(){
 register_rest_route('one-control/v1','/admin-agent-import/(?P<agent>[a-z-]+)',[
 'methods'=>'POST',
 'permission_callback'=>function($req){return is_ssl()&&current_user_can('manage_options')&&isset(odpc_oc_gateway_agents()[$req['agent']]);},
 'callback'=>__NAMESPACE__.'\\odpc_oc_store_agent_observation'
 ]);
});

function odpc_oc_private_agents($now){
 if(!current_user_can('manage_options'))return '';
 $html='<h2>KI-Agenten – private Messwerte</h2><table class="widefat striped"><thead><tr><th>Agent</th><th>Fenster</th><th>Verbleibend</th><th>Gemessen</th><th>Reset</th></tr></thead><tbody>';
 foreach(odpc_oc_gateway_agents() as $agent=>$provider){
 if(in_array($agent,['wpvibe','oxana-work'],true))continue;
 $label=odpc_oc_quota_label($agent,$provider);
 foreach(['5h','7d','monthly'] as $window){
 $r=get_option('odpc_oc_metric_'.str_replace('-','_',$agent).'_'.$window,[]);
 if($agent==='oxana-codex'){
  $work=get_option('odpc_oc_metric_oxana_work_'.$window,[]);
  if((int)($work['observedAt']??0)>(int)($r['observedAt']??0))$r=$work;
 }
 $t=(int)($r['observedAt']??0);$v=$r['remainingPercent']??null;$reset=(int)($r['resetAt']??0);
 $valid=$t>0&&$t<=$now&&is_numeric($v)&&is_finite((float)$v)&&$v>=0&&$v<=100;
 $fresh=$valid&&$now-$t<=5400&&$reset>$now;
 $html.='<tr><td>'.esc_html($label).'</td><td>'.esc_html($window).'</td><td>'.esc_html($fresh?number_format_i18n($v,1).' %':($valid?'Veraltet':'Keine Messwerte')).'</td><td>'.esc_html($valid?wp_date('d.m.Y H:i',$t):'—').'</td><td>'.esc_html($valid&&$reset>0?wp_date('d.m.Y H:i',$reset):'—').'</td></tr>';
 }
 }
 $html.='</tbody></table>';
 $balance=get_option('odpc_oc_metric_lee_balance',[]);
 $t=(int)($balance['observedAt']??0);
 $html.='<h3>DeepSeek API-Guthaben</h3>';
 if($t<=0||$t>$now||empty($balance['balances']))return $html.'<p>Kein Messwert verfügbar.</p>';
 $html.='<p>'.esc_html('Stand '.wp_date('d.m.Y H:i',$t).($now-$t>5400?' · veraltet':'').(empty($balance['available'])?' · API-Guthaben nicht verfügbar':'')).'</p><ul>';
 foreach($balance['balances'] as $row){
  $html.='<li>'.esc_html($row['total_balance'].' '.$row['currency']).'</li>';
 }
 return $html.'</ul>';
}

add_action('odpc_oc_poll',function(){
 if(get_transient('odpc_oc_readiness_poll'))return;
 set_transient('odpc_oc_readiness_poll',1,900);
 $url='https://api.github.com/repos/oliverdering/odpc-sitebot/actions/workflows/one-control-collector-readiness.yml/runs?branch=main&per_page=1';
 $res=wp_safe_remote_get($url,['timeout'=>8,'redirection'=>0,'headers'=>['Accept'=>'application/vnd.github+json','User-Agent'=>'ODPC-one-control'],'limit_response_size'=>131072]);
 if(is_wp_error($res)||wp_remote_retrieve_response_code($res)!==200)return;
 $data=json_decode(wp_remote_retrieve_body($res),true);
 if(!isset($data['workflow_runs'])||!is_array($data['workflow_runs']))return;
 $row=odpc_oc_readiness_normalize($data['workflow_runs'][0]??null,time());
 update_option('odpc_oc_readiness_snapshot',$row,false);
},25);
function odpc_oc_readiness_normalize($run,$now){
 $row=['observed'=>$now,'status'=>'no_run'];
 if(!is_array($run)||!is_int($run['id']??null)||$run['id']<=0)return $row;
 $row['id']=$run['id'];
 foreach(['event','status','conclusion'] as $k){
 $v=$run[$k]??'unknown';
 $row[$k]=is_string($v)&&preg_match('/^[a-z_]{1,40}$/D',$v)?$v:'unknown';
 }
 return $row;
}
function odpc_oc_readiness_view($now){
 if(!current_user_can('manage_options'))return '';
 $r=get_option('odpc_oc_readiness_snapshot',[]);
 $t=(int)($r['observed']??0);
 $html='<h2>Collector-Bereitschaftsworkflow</h2>';
 if(!$t||$t>$now||$now-$t>1800)return $html.'<p>Keine aktuellen Workflowdaten.</p>';
 if(empty($r['id']))return $html.'<p>Kein Workflow-Lauf gefunden.</p>';
 $url='https://github.com/oliverdering/odpc-sitebot/actions/runs/'.(int)$r['id'];
 return $html.'<p><a href="'.esc_url($url).'">Workflow-Lauf öffnen</a> · '.esc_html(($r['event']??'unknown').' / '.($r['status']??'unknown').' / '.($r['conclusion']??'unknown')).' · Stand '.esc_html(wp_date('d.m.Y H:i',$t)).'</p><p>Workflow-Erfolg bestätigt keine vorhandenen oder gültigen Anbieterschlüssel.</p>';
}


function odpc_oc_dns_normalize($records,$now){
 $counts=['A'=>0,'AAAA'=>0,'CNAME'=>0];
 if(is_array($records))foreach($records as $record){
  if(!is_array($record))continue;
  $type=$record['type']??'';
  if($type==='A'&&filter_var($record['ip']??'',FILTER_VALIDATE_IP,FILTER_FLAG_IPV4))$counts['A']++;
  if($type==='AAAA'&&filter_var($record['ipv6']??'',FILTER_VALIDATE_IP,FILTER_FLAG_IPV6))$counts['AAAA']++;
  if($type==='CNAME'&&!empty($record['target'])&&is_string($record['target']))$counts['CNAME']++;
 }
 return ['observed'=>$now,'status'=>($counts['A']+$counts['AAAA']>0?'address_found':($counts['CNAME']>0?'alias_only':'no_address_observed')),'counts'=>$counts];
}
add_action('odpc_oc_poll',function(){
 if(get_transient('odpc_oc_dns_poll'))return;
 set_transient('odpc_oc_dns_poll',1,3600);
 $rows=[];
 foreach(['odpc.de','ai.odpc.de','drol.odpc.de','ra-justen.de','tante-lenchen.odpc.de'] as $host){
  $records=function_exists('dns_get_record')?@dns_get_record($host,DNS_A|DNS_AAAA|DNS_CNAME):false;
  $rows[$host]=odpc_oc_dns_normalize($records,time());
  if($records===false)$rows[$host]['status']='query_unavailable';
 }
 update_option('odpc_oc_dns_snapshot',$rows,false);
},35);
add_filter('the_content',function($content){
 if(!is_page(3866)||!in_the_loop()||!is_main_query()||strpos($content,'class="odpc-oc"')===false)return $content;
 $rows=get_option('odpc_oc_dns_snapshot',[]);$now=time();
 $html='<details><summary>DNS – Namensauflösung</summary><ul>';
 foreach(['odpc.de','ai.odpc.de','drol.odpc.de','ra-justen.de','tante-lenchen.odpc.de'] as $host){
  $r=$rows[$host]??[];$t=(int)($r['observed']??0);
  $labels=['address_found'=>'Adresse gefunden','alias_only'=>'Alias gefunden; Adresse nicht bestätigt','no_address_observed'=>'Keine Adresse beobachtet','query_unavailable'=>'Abfrage nicht verfügbar'];
  $label=$t>0&&$t<=$now&&$now-$t<=7200?($labels[$r['status']??'']??'Unbekannt'):'Keine aktuellen Messwerte';
  $html.='<li>'.esc_html($host.' — '.$label.($t>0&&$t<=$now?' · Messung '.wp_date('d.m.Y H:i',$t).' Uhr':'')).'</li>';
 }
 $html.='</ul><p>Lokale DNS-Abfrage; keine Aussage über weltweite DNS-Verfügbarkeit.</p></details>';
 return str_replace('<small>powered by odpc.de</small>',$html.'<small>powered by odpc.de</small>',$content);
},10005);


function odpc_oc_memory_limit_bytes($value){
 if(!is_string($value)||!preg_match('/^(\d+)\s*([KMG]?)$/iD',trim($value),$m))return null;
 $factor=[''=>1,'K'=>1024,'M'=>1048576,'G'=>1073741824][strtoupper($m[2])];
 $n=(float)$m[1]*$factor;
 return $n>0&&$n<=PHP_INT_MAX?(int)$n:null;
}
add_action('odpc_oc_poll',function(){
 if(get_transient('odpc_oc_host_resources_poll'))return;
 set_transient('odpc_oc_host_resources_poll',1,900);
 $row=['observed'=>time(),'phpMemoryBytes'=>memory_get_usage(true),'phpPeakBytes'=>memory_get_peak_usage(true),'phpLimitBytes'=>odpc_oc_memory_limit_bytes(ini_get('memory_limit'))];
 update_option('odpc_oc_host_resources',$row,false);
 update_option('odpc_oc_host_history',odpc_oc_host_history_append(get_option('odpc_oc_host_history',[]),$row,time()),false);
},45);
function odpc_oc_host_resources_view($now){
 if(!current_user_can('manage_options'))return '';
 $r=get_option('odpc_oc_host_resources',[]);$t=(int)($r['observed']??0);
 $html='<h2>Hosting – PHP-Prozessressourcen</h2>';
 if(!$t||$t>$now||$now-$t>1800)return $html.'<p>Keine aktuellen Messwerte.</p>';
 foreach(['phpMemoryBytes'=>'Reservierter PHP-Speicher','phpPeakBytes'=>'PHP-Spitzenverbrauch','phpLimitBytes'=>'PHP-Speicherlimit'] as $k=>$label){
  $v=$r[$k]??null;
  $html.='<p>'.esc_html($label.': '.(is_int($v)&&$v>0?size_format($v,2):'Nicht verfügbar')).'</p>';
 }
 $pct=odpc_oc_host_percent($r);
 $html.='<p>'.esc_html($pct===null?'Auslastung nicht verfügbar':sprintf('PHP-Limit: %.1f %% – %s',$pct,$pct>=90?'Kritisch':($pct>=80?'Warnung':'Unter Warnschwelle'))).'</p>'.odpc_oc_host_history_view(get_option('odpc_oc_host_history',[]),$now);
 return $html.'<p>Stand '.esc_html(wp_date('d.m.Y H:i:s',$t)).'. Messung des Monitoring-PHP-Prozesses, nicht des gesamten Hosts. CPU, physischer RAM und vertragliches Speicherkontingent nicht erfasst.</p>';
}


function odpc_oc_host_percent($r){
 if(!is_array($r))return null;
 $v=$r['phpPeakBytes']??null;$l=$r['phpLimitBytes']??null;
 return is_int($v)&&is_int($l)&&$v>=0&&$l>0?100*$v/$l:null;
}
function odpc_oc_host_history_append($history,$row,$now){
 $out=[];
 foreach(array_merge(is_array($history)?$history:[],[$row]) as $r){
  if(!is_array($r))continue;
  $t=$r['observed']??null;
  if(!is_int($t)||$t<$now-604800||$t>$now||odpc_oc_host_percent($r)===null)continue;
  $out[$t]=['observed'=>$t,'phpPeakBytes'=>$r['phpPeakBytes'],'phpLimitBytes'=>$r['phpLimitBytes']];
 }
 ksort($out,SORT_NUMERIC);
 return array_slice(array_values($out),-672);
}
function odpc_oc_host_history_view($history,$now){
 $rows=odpc_oc_host_history_append($history,[],$now);
 if(!$rows)return '<p>Noch keine Ressourcenhistorie.</p>';
 $dots=[];
 foreach($rows as $r){
  $p=odpc_oc_host_percent($r);
  $x=40+560*($r['observed']-$now+604800)/604800;$y=120-min(100,$p);
  $dots[]='<circle cx="'.esc_attr(number_format($x,2,'.','')).'" cy="'.esc_attr(number_format($y,2,'.','')).'" r="2" fill="#2271b1"><title>'.esc_html(wp_date('d.m. H:i',$r['observed']).' – '.round($p,1).'%').'</title></circle>';
 }
 return '<h3>PHP-Spitzenverbrauch – 7 Tage</h3><p>'.count($rows).' tatsächliche Messpunkte; Skala 0–100 %, höhere Werte am oberen Rand.</p><svg role="img" aria-label="PHP-Spitzenverbrauch relativ zum Speicherlimit" viewBox="0 0 640 150" style="width:100%;max-width:800px"><path d="M40 20H600 M40 120H600" stroke="#aaa"/><path d="M40 40H600" stroke="#d97706" stroke-dasharray="4 4"/><path d="M40 30H600" stroke="#dc2626" stroke-dasharray="4 4"/><g fill="currentColor" font-size="10"><text x="0" y="24">100%</text><text x="0" y="44">80%</text><text x="0" y="124">0%</text><text x="40" y="140">-7 Tage</text><text x="575" y="140">Jetzt</text></g>'.implode('',$dots).'</svg>';
}


function odpc_oc_cost_normalize($p){
 if(!is_array($p))return null;
 foreach(['id','label','source'] as $k){
  if(!is_string($p[$k]??null)||trim($p[$k])===''||strlen($p[$k])>120)return null;
 }
 if(!preg_match('/^[a-z0-9_-]{1,60}$/D',$p['id']))return null;
 if(!in_array($p['currency']??null,['EUR','USD','GBP','CHF'],true)||!in_array($p['interval']??null,['monthly','yearly'],true))return null;
 if(!is_int($p['amountMinor']??null)||$p['amountMinor']<0||$p['amountMinor']>1000000000||($p['confirmed']??null)!==true)return null;
 $renew=$p['renewalDate']??null;
 if($renew!==null&&(!is_string($renew)||!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$renew)||!checkdate((int)substr($renew,5,2),(int)substr($renew,8,2),(int)substr($renew,0,4))))return null;
 return ['id'=>$p['id'],'label'=>$p['label'],'source'=>$p['source'],'currency'=>$p['currency'],'interval'=>$p['interval'],'amountMinor'=>$p['amountMinor'],'confirmed'=>true,'renewalDate'=>$renew];
}
add_action('rest_api_init',function(){
 register_rest_route('one-control/v1','/admin-costs',[
 'methods'=>'POST','permission_callback'=>function(){return is_ssl()&&current_user_can('manage_options');},
 'callback'=>function($req){
 $p=$req->get_json_params();
 if(strlen($req->get_body())>32768||!is_array($p)||!isset($p['items'])||!is_array($p['items'])||count($p['items'])>100||($p['replaceAll']??null)!==true)return new \WP_Error('invalid_costs','Explicit replacement required',['status'=>400]);
 $rows=[];
 foreach($p['items'] as $item){$r=odpc_oc_cost_normalize($item);if(!$r||isset($rows[$r['id']]))return new \WP_Error('invalid_costs','Invalid or duplicate cost',['status'=>400]);$rows[$r['id']]=$r;}
 global $wpdb;
 $lock='odpc_oc_costs_'.md5(DB_NAME);
 if((string)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)',$lock))!=='1')return new \WP_Error('busy','Retry later',['status'=>409]);
 try{
 wp_cache_delete('odpc_oc_private_costs','options');
 wp_cache_delete('notoptions','options');
 $value=['observed'=>time(),'items'=>array_values($rows)];
 if(!update_option('odpc_oc_private_costs',$value,false)&&get_option('odpc_oc_private_costs')!==$value)return new \WP_Error('storage_failed','Not stored',['status'=>503]);
 return rest_ensure_response(['accepted'=>true,'count'=>count($rows),'publicationApproved'=>false]);
 }finally{$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));}
 }]);
});
function odpc_oc_cost_totals($rows){
 $totals=[];
 foreach($rows as $item){$r=odpc_oc_cost_normalize($item);if(!$r)continue;$c=$r['currency'];$totals[$c]=($totals[$c]??0)+$r['amountMinor']*($r['interval']==='monthly'?12:1);}
 return $totals;
}
function odpc_oc_costs_view(){
 if(!current_user_can('manage_options'))return '';
 $data=get_option('odpc_oc_private_costs',[]);$rows=$data['items']??[];
 $html='<h2>Kosten und Lizenzen – privat</h2>';
 if(!$rows||!is_array($rows))return $html.'<p>Keine bestätigten Kostendaten. Gesamtkosten unbekannt.</p>';
 $html.='<table class="widefat striped"><thead><tr><th>Leistung</th><th>Betrag</th><th>Intervall</th><th>Verlängerung</th><th>Quelle</th></tr></thead><tbody>';
 foreach($rows as $item){$r=odpc_oc_cost_normalize($item);if(!$r)continue;$html.='<tr><td>'.esc_html($r['label']).'</td><td>'.esc_html(number_format_i18n($r['amountMinor']/100,2).' '.$r['currency']).'</td><td>'.esc_html($r['interval']).'</td><td>'.esc_html($r['renewalDate']??'Unbekannt').'</td><td>'.esc_html($r['source']).'</td></tr>';}
 $html.='</tbody></table>';
 foreach(odpc_oc_cost_totals($rows) as $currency=>$annual)$html.='<p>'.esc_html($currency.': '.number_format_i18n($annual/1200,2).' monatlich (Durchschnitt) / '.number_format_i18n($annual/100,2).' jährlich').'</p>';
 return $html.'<p>Nur bestätigte wiederkehrende Positionen; keine vollständige Kostenbilanz, keine Währungsumrechnung.</p>';
}


function odpc_oc_cost_merge($existing,$incoming){
 if(!is_array($existing)||!is_array($incoming))return null;
 $rows=[];
 foreach([$existing,$incoming] as $batch){
  $seen=[];
  foreach($batch as $item){
   $r=odpc_oc_cost_normalize($item);
   if(!$r||isset($seen[$r['id']]))return null;
   $seen[$r['id']]=true;$rows[$r['id']]=$r;
  }
 }
 return count($rows)<=100?array_values($rows):null;
}
add_action('rest_api_init',function(){
 register_rest_route('one-control/v1','/admin-costs-upsert',[
 'methods'=>'POST','permission_callback'=>function(){return is_ssl()&&current_user_can('manage_options');},
 'callback'=>function($req){
 global $wpdb;
 $p=$req->get_json_params();
 if(strlen($req->get_body())>32768||!is_array($p)||!is_array($p['items']??null)||!count($p['items'])||count($p['items'])>100)return new \WP_Error('invalid_costs','Invalid batch',['status'=>400]);
 $lock='odpc_oc_costs_'.md5(DB_NAME);
 if((string)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)',$lock))!=='1')return new \WP_Error('busy','Retry later',['status'=>409]);
 try{
 wp_cache_delete('odpc_oc_private_costs','options');
 wp_cache_delete('notoptions','options');
 $old=get_option('odpc_oc_private_costs',[]);
 $rows=odpc_oc_cost_merge($old['items']??[],$p['items']);
 if($rows===null)return new \WP_Error('invalid_costs','Invalid or duplicate cost',['status'=>400]);
 $value=['observed'=>time(),'items'=>$rows];
 if(!update_option('odpc_oc_private_costs',$value,false)&&get_option('odpc_oc_private_costs')!==$value)return new \WP_Error('storage_failed','Not stored',['status'=>503]);
 return rest_ensure_response(['accepted'=>true,'count'=>count($rows),'publicationApproved'=>false]);
 }finally{$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));}
 }]);
});


function odpc_oc_hardware_normalize($p,$id,$now){
 if(!is_array($p)||($p['schemaVersion']??null)!==1||($p['metricType']??null)!=='hardware'||($p['deviceId']??null)!==$id||!preg_match('/^[a-z0-9_-]{1,48}$/D',$id))return null;
 $s=$p['observedAt']??null;
 if(!is_string($s)||!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/D',$s))return null;
 $t=strtotime($s);if($t===false||gmdate('Y-m-d\TH:i:s\Z',$t)!==$s||$t>$now||$t<$now-900)return null;
 $cpu=$p['cpuPercent']??null;
 if((!is_int($cpu)&&!is_float($cpu))||!is_finite($cpu)||$cpu<0||$cpu>100)return null;
 $row=['deviceId'=>$id,'observed'=>$t,'cpuPercent'=>$cpu,'publicationApproved'=>false];
 foreach([['memoryTotalBytes','memoryAvailableBytes'],['diskTotalBytes','diskFreeBytes']] as $pair){
  [$a,$b]=$pair;
  if($a==='diskTotalBytes'&&!array_key_exists($a,$p)&&!array_key_exists($b,$p))continue;
  if(!is_int($p[$a]??null)||!is_int($p[$b]??null)||$p[$a]<=0||$p[$b]<0||$p[$b]>$p[$a])return null;
  $row[$a]=$p[$a];$row[$b]=$p[$b];
 }
 return $row;
}
function odpc_oc_hardware_key($id){
 if(!preg_match('/^[a-z0-9_-]{1,48}$/D',$id)||!defined('ODPC_OC_HARDWARE_KEYS'))return null;
 $keys=constant('ODPC_OC_HARDWARE_KEYS');$k=is_array($keys)?($keys[$id]??null):null;
 return is_string($k)&&strlen($k)>=32?$k:null;
}
add_action('rest_api_init',function(){
 register_rest_route('one-control/v1','/hardware/(?P<device>[a-z0-9_-]{1,48})',[
 'methods'=>'POST','permission_callback'=>function($req){
 $k=odpc_oc_hardware_key($req['device']);return is_ssl()&&$k!==null&&hash_equals($k,(string)$req->get_header('X-ODPC-Key'));
 },
 'callback'=>function($req){
 global $wpdb;
 $id=$req['device'];$now=time();
 $row=odpc_oc_hardware_normalize($req->get_json_params(),$id,$now);
 if(strlen($req->get_body())>4096||!$row)return new \WP_Error('invalid_hardware','Invalid observation',['status'=>400]);
 $option='odpc_oc_hardware_'.$id;$lock='odpc_hw_'.md5(DB_NAME.$id);
 if((string)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)',$lock))!=='1')return new \WP_Error('busy','Retry later',['status'=>409]);
 try{
 wp_cache_delete($option,'options');wp_cache_delete('notoptions','options');
 $old=get_option($option,[]);
 if(($old['observed']??0)>=$row['observed'])return new \WP_Error('replay','Old observation',['status'=>409]);
 if(($old['received']??0)>$now-60)return new \WP_Error('rate_limit','Retry later',['status'=>429]);
 $row['received']=$now;
 if(!update_option($option,$row,false))return new \WP_Error('storage_failed','Not stored',['status'=>503]);
 return rest_ensure_response(['accepted'=>true,'publicationApproved'=>false]);
 }finally{$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));}
 }]);
});


function odpc_oc_hardware_view($now){
 if(!current_user_can('manage_options'))return '';
 $html='<h2>Hardware – privat</h2>';
 $keys=defined('ODPC_OC_HARDWARE_KEYS')?constant('ODPC_OC_HARDWARE_KEYS'):[];
 if(!is_array($keys))$keys=[];
 $count=0;
 foreach(array_keys($keys) as $id){
  if(!is_string($id)||!odpc_oc_hardware_key($id))continue;
  $count++;
  $r=get_option('odpc_oc_hardware_'.$id,[]);
  $html.='<h3>'.esc_html($id).'</h3>';
  $t=$r['observed']??0;
  if(!is_int($t)||$t>$now||$t<=0||$now-$t>900){$html.='<p>Keine aktuelle Messung; Gerätestatus unbekannt.</p>';continue;}
  $html.='<p>'.esc_html('CPU: '.round($r['cpuPercent'],1).'% | RAM verfügbar: '.size_format($r['memoryAvailableBytes']).' / '.size_format($r['memoryTotalBytes'])).'</p>';
  if(isset($r['diskTotalBytes'],$r['diskFreeBytes']))$html.='<p>'.esc_html('Datenträger frei: '.size_format($r['diskFreeBytes']).' / '.size_format($r['diskTotalBytes'])).'</p>';
  $html.='<p>'.esc_html('Messung: '.wp_date('d.m.Y H:i:s',$t)).'</p>';
 }
 return $html.($count?'':'<p>Keine autorisierten Geräte konfiguriert.</p>');
}

function odpc_oc_quota_label($agent,$provider){return $agent==='oxana-codex'?'Oxana – Work / Codex (gemeinsamer Pool)':$agent.' / '.$provider;}

function odpc_oc_repo_normalize($repo,$issues,$pulls,$now){
 if(!is_array($repo)||($repo['full_name']??'')!=='oliverdering/odpc-sitebot')return null;
 foreach([$issues,$pulls] as $v)if(!is_int($v)||$v<0)return null;
 $t=strtotime($repo['pushed_at']??'');
 if(!$t||$t>$now)return null;
 return ['issues'=>$issues,'pulls'=>$pulls,'pushed'=>$t,'observed'=>$now];
}
add_action('odpc_oc_poll',function(){
 if(get_transient('odpc_oc_repo_poll'))return;
 set_transient('odpc_oc_repo_poll',1,1800);
 $base='https://api.github.com/';
 $get=function($path)use($base){
  $r=wp_safe_remote_get($base.$path,['timeout'=>8,'redirection'=>0,'headers'=>['Accept'=>'application/vnd.github+json','User-Agent'=>'ODPC-one-control'],'limit_response_size'=>65536]);
  return !is_wp_error($r)&&wp_remote_retrieve_response_code($r)===200?json_decode(wp_remote_retrieve_body($r),true):null;
 };
 $repo=$get('repos/oliverdering/odpc-sitebot');
 if(!is_array($repo))return;
 $q='repo%3Aoliverdering%2Fodpc-sitebot+is%3Aopen+is%3A';
 $issues=$get('search/issues?q='.$q.'issue&per_page=1');
 $pulls=$get('search/issues?q='.$q.'pr&per_page=1');
 if(($issues['incomplete_results']??true)!==false||($pulls['incomplete_results']??true)!==false)return;
 $row=odpc_oc_repo_normalize($repo,$issues['total_count']??null,$pulls['total_count']??null,time());
 if($row!==null)update_option('odpc_oc_repo_summary',$row,false);
},26);
add_filter('the_content',function($content){
 if(!is_page(3866)||!in_the_loop()||!is_main_query()||strpos($content,'class="odpc-oc"')===false)return $content;
 $r=get_option('odpc_oc_repo_summary',[]);$t=(int)($r['observed']??0);
 $label='Repository-Kennzahlen: keine aktuellen Daten';
 if($t>0&&$t<=time()&&time()-$t<=3600)$label=sprintf('Offene Issues: %d · Offene Pull Requests: %d · Letzter Push: %s · Stand: %s',$r['issues'],$r['pulls'],wp_date('d.m.Y H:i',$r['pushed']),wp_date('H:i',$t));
 return str_replace('<summary>GitHub &amp; Automatisierung</summary>','<summary>GitHub &amp; Automatisierung</summary><p>'.esc_html($label).'</p>',$content);
},10006);

add_action('odpc_oc_poll',function(){
 if(get_transient('odpc_oc_deployment_poll'))return;
 set_transient('odpc_oc_deployment_poll',1,900);
 $url='https://api.github.com/repos/oliverdering/odpc-sitebot/actions/workflows/one-control-deploy.yml/runs?branch=main&per_page=20';
 $res=wp_safe_remote_get($url,['timeout'=>8,'redirection'=>0,'headers'=>['Accept'=>'application/vnd.github+json','User-Agent'=>'ODPC-one-control'],'limit_response_size'=>524288]);
 if(is_wp_error($res)||wp_remote_retrieve_response_code($res)!==200)return;
 $d=json_decode(wp_remote_retrieve_body($res),true);
 if(!is_array($d['workflow_runs']??null))return;
 $row=['observed'=>time(),'success'=>null,'failure'=>null];
 foreach($d['workflow_runs'] as $run){
  $k=$run['conclusion']??'';
  if(($run['status']??'')!=='completed'||!in_array($k,['success','failure'],true)||$row[$k]!==null)continue;
  $id=$run['id']??null;$t=strtotime($run['updated_at']??'');
  if(!is_int($id)||$id<=0||!$t||$t>time())continue;
  $row[$k]=['id'=>$id,'updated'=>$t];
 }
 update_option('odpc_oc_deployment_summary',$row,false);
},27);
add_filter('the_content',function($content){
 if(!is_page(3866)||!in_the_loop()||!is_main_query()||strpos($content,'class="odpc-oc"')===false)return $content;
 $r=get_option('odpc_oc_deployment_summary',[]);$t=(int)($r['observed']??0);
 $html='<p>Deployment-Historie: keine aktuellen Daten</p>';
 if($t>0&&$t<=time()&&time()-$t<=1800){
 $html='<p>one.control – letzte 20 Deployment-Läufe: ';
 foreach(['success'=>'Letzter Erfolg','failure'=>'Letzter Fehler'] as $k=>$label){
 $v=$r[$k]??null;
 $html.=esc_html($label).': '.($v?'<a href="'.esc_url('https://github.com/oliverdering/odpc-sitebot/actions/runs/'.(int)$v['id']).'">'.esc_html(wp_date('d.m.Y H:i',$v['updated'])).'</a>':'Nicht in Stichprobe').' · ';
 }
 $html.=esc_html('Stand '.wp_date('H:i',$t)).'</p>';
 }
 return str_replace('<summary>GitHub &amp; Automatisierung</summary>','<summary>GitHub &amp; Automatisierung</summary>'.$html,$content);
},10007);


 // Site Kit configuration diagnostics only; never read tokens or publish account identifiers.
 function odpc_oc_sitekit_configuration(){
  $active=(array)get_option('active_plugins',[]);
  $network=is_multisite()?(array)get_site_option('active_sitewide_plugins',[]):[];
  $plugin=in_array('google-site-kit/google-site-kit.php',$active,true)||isset($network['google-site-kit/google-site-kit.php']);
  $modules=get_option('googlesitekit_active_modules',[]);
  $modules=is_array($modules)?$modules:[];
  $ga=get_option('googlesitekit_analytics-4_settings',[]);
  $sc=get_option('googlesitekit_search-console_settings',[]);
  return ['plugin'=>$plugin,'analytics'=>$plugin&&in_array('analytics-4',$modules,true)&&!empty($ga['propertyID']),'search_console'=>$plugin&&!empty($sc['propertyID'])];
 }
 add_action('admin_menu',function(){
  add_management_page('one.control Google-Diagnose','one.control Google-Diagnose','manage_options','odpc-oc-google',function(){
   if(!current_user_can('manage_options'))return;
   $s=odpc_oc_sitekit_configuration();
   echo '<div class="wrap"><h1>one.control Google-Diagnose</h1>';
   foreach(['plugin'=>'Site Kit aktiv','analytics'=>'GA4-Konfiguration erkannt','search_console'=>'Search Console-Konfiguration erkannt'] as $k=>$label){
    echo '<p>'.esc_html($label.': '.($s[$k]?'Ja':'Nicht erkannt')).'</p>';
   }
   echo '<p>Konfigurationsprüfung, kein Nachweis einer gültigen Google-Autorisierung oder aktueller Messwerte.</p>';
   echo '<p><a class="button" href="'.esc_url(wp_nonce_url(admin_url('tools.php?page=odpc-oc-google&oc_refresh=1'),'odpc_oc_google_refresh')).'">Google-Daten gemeinsam aktualisieren</a></p>';
   odpc_oc_google_snapshot_view();
   odpc_oc_sc_admin_report();
   odpc_oc_ga4_admin_report();
   echo '<p><a href="'.esc_url(admin_url('admin.php?page=googlesitekit-dashboard')).'">Site Kit Dashboard öffnen</a></p></div>';
  });
 });

 function odpc_oc_google_snapshot_view(){
  if(!current_user_can('manage_options'))return;
  echo '<h2>Private Google-Messhistorie – letzter Abruf</h2>';
  foreach(['sc'=>'Search Console','ga4'=>'Analytics 4'] as $key=>$label){
   $r=get_option('odpc_oc_google_'.$key,[]);
   if(!is_array($r)||empty($r['observed'])||!is_array($r['values']??null))continue;
   $age=time()-(int)$r['observed'];
   if($age<0)continue;
   echo '<p>'.esc_html($label.' · '.$r['start'].' bis '.$r['end'].' · '.gmdate('Y-m-d H:i:s',(int)$r['observed']).' UTC'.($age>86400?' · veraltet':'')).'</p>';
   foreach($r['values'] as $name=>$value)echo '<p>'.esc_html($name.': '.$value).'</p>';
  }
 }
 function odpc_oc_google_snapshot_save($key,$row,$start,$end){
  if(!current_user_can('manage_options')||!in_array($key,['sc','ga4'],true))return;
  update_option('odpc_oc_google_'.$key,['values'=>$row,'start'=>$start,'end'=>$end,'observed'=>time()],false);
 }
 function odpc_oc_google_response_array($data){
  $json=wp_json_encode($data);
  return is_string($json)?json_decode($json,true):null;
 }
 // On-demand Site Kit query: use current administrator's permissions; store only validated private aggregates.
 function odpc_oc_sc_summary($rows){
  if(!is_array($rows)||count($rows)!==1)return null;
  $row=reset($rows);
  if(!is_array($row))return null;
  $out=[];
  foreach(['clicks','impressions'] as $key){
   $v=$row[$key]??null;
   if(!is_int($v)&&!is_float($v))return null;
   if(!is_finite((float)$v)||$v<0||floor((float)$v)!=(float)$v||$v>PHP_INT_MAX)return null;
   $out[$key]=(int)$v;
  }
  if($out['clicks']>$out['impressions'])return null;
  return $out;
 }
 function odpc_oc_sc_admin_report(){
  if(!current_user_can('manage_options'))return;
  $end=gmdate('Y-m-d',time()-3*DAY_IN_SECONDS);
  $start=gmdate('Y-m-d',time()-30*DAY_IN_SECONDS);
  echo '<h2>Search Console – organische Google-Suche</h2><p>'.esc_html($start.' bis '.$end).'</p>';
  echo '<form method="post">';
  wp_nonce_field('odpc_oc_sc_report','odpc_oc_sc_nonce');
  submit_button('Messwerte über Site Kit abrufen','secondary','odpc_oc_sc_fetch');
  echo '</form>';
  if(!isset($_POST['odpc_oc_sc_fetch']))return;
  check_admin_referer('odpc_oc_sc_report','odpc_oc_sc_nonce');
  $request=new \WP_REST_Request('GET','/google-site-kit/v1/modules/search-console/data/searchanalytics');
  $request->set_query_params(['startDate'=>$start,'endDate'=>$end,'rowLimit'=>1]);
  $response=rest_do_request($request);
  if($response->get_status()!==200){
   echo '<p>'.esc_html('Abruf fehlgeschlagen: HTTP '.$response->get_status().'. Site Kit und Google-Berechtigung prüfen.').'</p>';return;
  }
  $row=odpc_oc_sc_summary(odpc_oc_google_response_array($response->get_data()));
  if($row===null){echo '<p>Keine validierbaren Messwerte zurückgegeben.</p>';return;}
  odpc_oc_google_snapshot_save('sc',$row,$start,$end);
  echo '<p>'.esc_html('Klicks: '.$row['clicks'].' | Impressionen: '.$row['impressions']).'</p>';
  echo '<p>Quelle: Site Kit / Search Console. Abruf: '.esc_html(gmdate('Y-m-d H:i:s')).' UTC. Privat gespeichert, nicht öffentlich.</p>';
 }

 function odpc_oc_ga4_summary($data){
  if(!is_array($data)||!is_array($data['metricHeaders']??null)||count($data['metricHeaders'])!==3||!is_array($data['rows']??null)||count($data['rows'])!==1)return null;
  if(!empty($data['metadata']['subjectToThresholding'])||!empty($data['metadata']['dataLossFromOtherRow']))return null;
  $values=$data['rows'][0]['metricValues']??null;
  if(!is_array($values)||count($values)!==3)return null;
  $out=[];
  foreach($data['metricHeaders'] as $i=>$header){
   $key=$header['name']??null;$v=$values[$i]['value']??null;
   if(!in_array($key,['activeUsers','sessions','screenPageViews'],true)||isset($out[$key])||!is_string($v)||!preg_match('/^(0|[1-9][0-9]*)$/D',$v))return null;
   $n=filter_var($v,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);
   if($n===false)return null;
   $out[$key]=$n;
  }
  return $out;
 }
 function odpc_oc_ga4_admin_report(){
  if(!current_user_can('manage_options'))return;
  $start=gmdate('Y-m-d',time()-30*DAY_IN_SECONDS);
  $end=gmdate('Y-m-d',time()-3*DAY_IN_SECONDS);
  echo '<h2>Google Analytics 4</h2><p>'.esc_html($start.' bis '.$end).'</p><form method="post">';
  wp_nonce_field('odpc_oc_ga4_report','odpc_oc_ga4_nonce');
  submit_button('GA4-Messwerte abrufen','secondary','odpc_oc_ga4_fetch');
  echo '</form>';
  if(!isset($_POST['odpc_oc_ga4_fetch']))return;
  check_admin_referer('odpc_oc_ga4_report','odpc_oc_ga4_nonce');
  $request=new \WP_REST_Request('GET','/google-site-kit/v1/modules/analytics-4/data/report');
  $request->set_query_params(['startDate'=>$start,'endDate'=>$end,'metrics'=>'activeUsers,sessions,screenPageViews','limit'=>1]);
  $response=rest_do_request($request);
  if($response->get_status()!==200){echo '<p>'.esc_html('GA4-Abruf fehlgeschlagen: HTTP '.$response->get_status()).'</p>';return;}
  $row=odpc_oc_ga4_summary(odpc_oc_google_response_array($response->get_data()));
  if($row===null){echo '<p>Keine validierbaren GA4-Messwerte.</p>';return;}
  odpc_oc_google_snapshot_save('ga4',$row,$start,$end);
  echo '<p>'.esc_html('Aktive Nutzer: '.$row['activeUsers'].' | Sitzungen: '.$row['sessions'].' | Seiten-/Bildschirmaufrufe: '.$row['screenPageViews']).'</p>';
  echo '<p>Quelle: Site Kit / GA4. Abruf: '.esc_html(gmdate('Y-m-d H:i:s')).' UTC. Privat gespeichert, nicht öffentlich.</p>';
 }

 function odpc_oc_psi_summary($data){
  $l=$data['lighthouseResult']??null;
  if(!is_array($l)||!empty($l['runtimeError']))return null;
  $score=$l['categories']['performance']['score']??null;
  if((!is_float($score)&&!is_int($score))||!is_finite((float)$score)||$score<0||$score>1)return null;
  return (int)round($score*100);
 }
 add_action('admin_menu',function(){
  add_management_page('one.control Performance','one.control Performance','manage_options','odpc-oc-performance',function(){
   if(!current_user_can('manage_options'))return;
   echo '<div class="wrap"><h1>one.control Performance</h1><p>Google PageSpeed Insights: mobiler Lighthouse-Labortest für odpc.de.</p><form method="post">';
   wp_nonce_field('odpc_oc_psi','odpc_oc_psi_nonce');
   submit_button('Performance messen','secondary','odpc_oc_psi_fetch');
   echo '</form>';
   if(isset($_POST['odpc_oc_psi_fetch'])){
    check_admin_referer('odpc_oc_psi','odpc_oc_psi_nonce');
    $url='https://www.googleapis.com/pagespeedonline/v5/runPagespeed?url=https%3A%2F%2Fodpc.de%2F&strategy=mobile&category=performance';
    $r=wp_safe_remote_get($url,['timeout'=>60,'redirection'=>0,'limit_response_size'=>4194304]);
    $status=is_wp_error($r)?0:wp_remote_retrieve_response_code($r);
    $score=$status===200?odpc_oc_psi_summary(json_decode(wp_remote_retrieve_body($r),true)):null;
    if($score===null)echo '<p>'.esc_html('Keine validierte Messung. HTTP-Status: '.($status?:'Transportfehler')).'</p>';
    else echo '<p>'.esc_html('Lighthouse Performance: '.$score.'/100 · Abruf '.gmdate('Y-m-d H:i:s').' UTC').'</p>';
   }
   echo '</div>';
  });
 });

 function odpc_oc_fs_normalize($total,$free,$now){
  foreach([$total,$free] as $v)if((!is_int($v)&&!is_float($v))||!is_finite((float)$v)||$v<0||$v>=PHP_INT_MAX)return null;
  if($total<=0||$free>$total)return null;
  return ['total'=>(int)$total,'free'=>(int)$free,'observed'=>$now];
 }
 add_action('odpc_oc_poll',function(){
  if(get_transient('odpc_oc_fs_poll'))return;
  set_transient('odpc_oc_fs_poll',1,1800);
  $row=null;
  if(function_exists('disk_total_space')&&function_exists('disk_free_space')){
   $row=odpc_oc_fs_normalize(@disk_total_space(ABSPATH),@disk_free_space(ABSPATH),time());
  }
  update_option('odpc_oc_fs_snapshot',$row??[],false);
 },46);
 function odpc_oc_fs_view($now){
  if(!current_user_can('manage_options'))return '';
  $r=get_option('odpc_oc_fs_snapshot',[]);
  $t=$r['observed']??0;
  $html='<h2>Hosting – Dateisystem</h2>';
  if(!is_int($t)||$t<=0||$t>$now||$now-$t>3600||odpc_oc_fs_normalize($r['total']??null,$r['free']??null,$t)===null)return $html.'<p>Keine aktuellen Messwerte.</p>';
  return $html.'<p>'.esc_html('Dateisystem frei: '.size_format($r['free'],2).' / '.size_format($r['total'],2).' · Stand '.wp_date('d.m.Y H:i:s',$t)).'</p><p>Gemeinsam genutztes Dateisystem möglich. Kein Nachweis des vertraglichen IONOS-Speicherlimits oder des eigenen Speicherverbrauchs.</p>';
 }

 // Independent diagnostics: no WPVibe dependency; WordPress native authentication.
 add_action('rest_api_init',function(){
  register_rest_route('one-control/v1','/admin-diagnostics',[
   'methods'=>'GET',
   'permission_callback'=>function(){return is_ssl()&&(current_user_can('manage_options')||current_user_can('odpc_oc_read_diagnostics'));},
   'callback'=>function(){
    $data=['version'=>ODPC_OC_VERSION,'observedAt'=>gmdate('c'),'google'=>odpc_oc_sitekit_configuration(),
     'cronScheduled'=>(bool)wp_next_scheduled('odpc_oc_poll'),'snapshots'=>[]];
    foreach(['google_service'=>'odpc_oc_google_service_report','sc'=>'odpc_oc_google_sc','ga4'=>'odpc_oc_google_ga4','hosting'=>'odpc_oc_fs_snapshot','deepseek'=>'odpc_oc_metric_lee_balance','wpvibe'=>'odpc_oc_metric_wpvibe_calls'] as $name=>$option){
     $value=get_option($option,[]);
     $data['snapshots'][$name]=is_array($value)?$value:[];
    }
    $probe=dirname(rtrim(ABSPATH,'/')).'/.odpc-one-control-probe-v1';
    $data['storageProbeReadable']=is_file($probe)&&!is_link($probe)&&is_readable($probe)&&@filesize($probe)===24&&@file_get_contents($probe)==='odpc-storage-probe-v1-ok';
    $vault=dirname(rtrim(ABSPATH,'/'),2).'/OneControl';
    $vaultProbe=$vault.'/.odpc-one-control-probe-v1';
    $data['vaultProbeReadable']=is_dir($vault)&&!is_link($vault)&&is_file($vaultProbe)&&!is_link($vaultProbe)&&is_readable($vaultProbe)&&@filesize($vaultProbe)===24&&@file_get_contents($vaultProbe)==='odpc-storage-probe-v1-ok';
    $tasks=get_option('odpc_oc_private_chatgpt_tasks',[]);
    $taskTs=(int)($tasks['observed']??0);
    $data['taskSnapshotReadiness']=['present'=>$taskTs>0,'fresh'=>$taskTs>0&&$taskTs<=time()&&time()-$taskTs<=93600];
    $data['backupReadiness']=odpc_oc_backup_status(get_option('updraft_last_backup',[]),time());
    $data['backupSchedule']=odpc_oc_backup_schedule(time());
    $data['backupConfiguration']=odpc_oc_backup_configuration();
    $data['backupScheduleReadiness']=[
     'filesScheduled'=>(bool)wp_next_scheduled('updraft_backup'),
     'databaseScheduled'=>(bool)wp_next_scheduled('updraft_backup_database')
    ];
    $data['agentKeyReadiness']=[];
    foreach(array_keys(odpc_oc_gateway_agents()) as $agent){
     $data['agentKeyReadiness'][strtoupper(str_replace('-','_',$agent))]=odpc_oc_agent_key($agent)!==false;
    }
    $response=new \WP_REST_Response($data,200);
    $response->header('Cache-Control','private, no-store, max-age=0');
    return $response;
   }
  ]);
 });
 // Refresh only in an already authenticated administrator browser session.
 // Never impersonate an administrator in cron or expose Google tokens.
 add_action('admin_init',function(){
  if(!is_ssl()||!current_user_can('manage_options')||wp_doing_ajax()||wp_doing_cron())return;
  if(!isset($_GET['page'])||$_GET['page']!=='odpc-oc-google')return;
  if(($_SERVER['REQUEST_METHOD']??'')!=='GET'||!isset($_GET['oc_refresh'],$_GET['_wpnonce'])||!is_string($_GET['_wpnonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])),'odpc_oc_google_refresh'))return;
  if(get_transient('odpc_oc_google_browser_refresh'))return;
  set_transient('odpc_oc_google_browser_refresh',1,3600);
  $start=gmdate('Y-m-d',time()-30*DAY_IN_SECONDS);
  $end=gmdate('Y-m-d',time()-3*DAY_IN_SECONDS);
  foreach([
   'sc'=>['search-console/data/searchanalytics',['startDate'=>$start,'endDate'=>$end,'rowLimit'=>1],'odpc_oc_sc_summary'],
   'ga4'=>['analytics-4/data/report',['startDate'=>$start,'endDate'=>$end,'metrics'=>'activeUsers,sessions,screenPageViews','limit'=>1],'odpc_oc_ga4_summary']
  ] as $key=>$spec){
   $request=new \WP_REST_Request('GET','/google-site-kit/v1/modules/'.$spec[0]);
   $request->set_query_params($spec[1]);
   $response=rest_do_request($request);
   if($response->get_status()!==200)continue;
   $row=call_user_func(__NAMESPACE__.'\\'.$spec[2],odpc_oc_google_response_array($response->get_data()));
   if($row!==null)odpc_oc_google_snapshot_save($key,$row,$start,$end);
  }
 });

 // Dedicated role, no ordinary WordPress read or editing capabilities.
 add_action('init',function(){
  if(!get_role('odpc_oc_monitor'))add_role('odpc_oc_monitor','one.control Monitoring',['odpc_oc_read_diagnostics'=>true]);
 });
 function odpc_oc_monitor_route_allowed($method,$route,$https){
  return $https===true&&$method==='GET'&&$route==='/one-control/v1/admin-diagnostics';
 }
 // Restrict dedicated monitoring users to the exact read-only REST endpoint.
 add_filter('rest_pre_dispatch',function($result,$server,$request){
  $user=wp_get_current_user();
  if(!in_array('odpc_oc_monitor',(array)$user->roles,true))return $result;
  if(odpc_oc_monitor_route_allowed($request->get_method(),$request->get_route(),is_ssl()))return $result;
  return new \WP_Error('odpc_oc_read_only','Monitoring access only',['status'=>403]);
 },1,3);
 add_filter('authenticate',function($user){
  if($user instanceof \WP_User&&in_array('odpc_oc_monitor',(array)$user->roles,true))return new \WP_Error('odpc_oc_service_only','Service account only');
  return $user;
 },99);

 function odpc_oc_google_import_validate($d){
  if(!is_array($d)||count($d)!==4)return null;
  $start=$d['start']??null;$end=$d['end']??null;
  if(!is_string($start)||!is_string($end))return null;
  $expected=gmdate('Y-m-d',time()-3*DAY_IN_SECONDS);
  if($end!==$expected||$start!==gmdate('Y-m-d',time()-30*DAY_IN_SECONDS))return null;
  foreach(['sc'=>['clicks','impressions'],'ga4'=>['activeUsers','sessions','screenPageViews']] as $k=>$keys){
   if(!is_array($d[$k]??null)||count($d[$k])!==count($keys))return null;
   foreach($keys as $key)if(!is_int($d[$k][$key]??null)||$d[$k][$key]<0)return null;
  }
  if($d['sc']['clicks']>$d['sc']['impressions'])return null;
  return $d;
 }
 add_action('rest_api_init',function(){
  register_rest_route('one-control/v1','/google-import',[
   'methods'=>'POST',
   'permission_callback'=>function($request){
    $key=defined('ODPC_OC_GOOGLE_IMPORT_KEY')?constant('ODPC_OC_GOOGLE_IMPORT_KEY'):getenv('ODPC_OC_GOOGLE_IMPORT_KEY');
    return is_ssl()&&is_string($key)&&strlen($key)>=32&&hash_equals($key,(string)$request->get_header('X-ODPC-Key'));
   },
   'callback'=>function($request){
    if(strlen($request->get_body())>4096)return new \WP_Error('invalid_size','Invalid size',['status'=>400]);
    $d=odpc_oc_google_import_validate($request->get_json_params());
    if($d===null)return new \WP_Error('invalid_report','Invalid report',['status'=>400]);
    global $wpdb;
    $lock='odpc_oc_google_import_'.md5($wpdb->options);
    if((string)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)',$lock))!=='1')return new \WP_Error('import_busy','Retry later',['status'=>429]);
    try {
    $now=time();
    $old=get_option('odpc_oc_google_service_report',[]);
    if(($old['observed']??0)>$now-300)return new \WP_Error('rate_limited','Retry later',['status'=>429]);
    $value=['observed'=>$now,'start'=>$d['start'],'end'=>$d['end'],'sc'=>$d['sc'],'ga4'=>$d['ga4']];
    if(!update_option('odpc_oc_google_service_report',$value,false))return new \WP_Error('storage_failed','Not stored',['status'=>503]);
    $response=new \WP_REST_Response(['accepted'=>true,'publicationApproved'=>false],200);
    $response->header('Cache-Control','private, no-store');
    return $response;
    } finally { $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock)); }
   }
  ]);
 });

 // ChatGPT task monitoring is private: no scheduled task names or results in the public demo.
 // Records require an authenticated WordPress administrator and an explicit, real observation.
 add_action('rest_api_init',function(){
  register_rest_route('one-control/v1','/admin-chatgpt-tasks',[
   'methods'=>'POST',
   'permission_callback'=>function(){return is_ssl()&&current_user_can('manage_options');},
   'callback'=>function($request){
    if(strlen($request->get_body())>65536)return new \WP_Error('invalid_tasks','Payload too large',['status'=>413]);
    $p=$request->get_json_params();
    if(!is_array($p)||($p['schemaVersion']??null)!==1||($p['source']??'')!=='ChatGPT Automations'||!is_array($p['tasks']??null)||count($p['tasks'])>100)
     return new \WP_Error('invalid_tasks','Verified ChatGPT automation snapshot required',['status'=>400]);
    $observed=$p['observedAt']??null;$ts=is_string($observed)?strtotime($observed):false;
    if(!$ts||$ts>time()||time()-$ts>900)return new \WP_Error('stale_tasks','Current observation required',['status'=>400]);
    $items=[];$seen=[];$states=['scheduled','completed','failed','running','disabled','unknown'];
    foreach($p['tasks'] as $t){
     if(!is_array($t)||!is_string($t['id']??null)||!preg_match('/^[a-zA-Z0-9_-]{8,100}$/',$t['id'])||!is_string($t['title']??null)||mb_strlen($t['title'])>160||!in_array($t['status']??null,$states,true))return new \WP_Error('invalid_task','Invalid task record',['status'=>400]);
     if(isset($seen[$t['id']]))return new \WP_Error('invalid_task','Duplicate task ID',['status'=>400]);
     $seen[$t['id']]=true;
     $items[]=['id'=>$t['id'],'title'=>sanitize_text_field($t['title']),'status'=>$t['status'],'lastRun'=>is_string($t['lastRun']??null)?sanitize_text_field($t['lastRun']):null,'nextRun'=>is_string($t['nextRun']??null)?sanitize_text_field($t['nextRun']):null];
    }
    global $wpdb;
    $lock='odpc_oc_'.substr(hash('sha256',$wpdb->options.':chatgpt_tasks'),0,40);
    if((string)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 2)',$lock))!=='1')return new \WP_Error('busy','Retry later',['status'=>503]);
    try{
     wp_cache_delete('odpc_oc_private_chatgpt_tasks','options');wp_cache_delete('notoptions','options');
     $old=get_option('odpc_oc_private_chatgpt_tasks',[]);
     if((int)($old['observed']??0)>=$ts)return new \WP_Error('replay','Duplicate or older snapshot',['status'=>409]);
     if(!update_option('odpc_oc_private_chatgpt_tasks',['observed'=>$ts,'tasks'=>$items],false))return new \WP_Error('storage_failed','Snapshot not stored',['status'=>503]);
     $response=new \WP_REST_Response(['accepted'=>true,'publicationApproved'=>false,'count'=>count($items)],200);
     $response->header('Cache-Control','private, no-store, max-age=0');
     return $response;
    }finally{$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));}
   }
  ]);
 });
 add_action('admin_menu',function(){
  add_management_page('one.control ChatGPT-Aufgaben','one.control ChatGPT-Aufgaben','manage_options','odpc-oc-chatgpt-tasks',function(){
   if(!current_user_can('manage_options'))return;
   $snapshot=get_option('odpc_oc_private_chatgpt_tasks',[]);
   echo '<div class="wrap"><h1>one.control – ChatGPT-Automatisierungen</h1><p>Nur für angemeldete Administratoren. Keine Veröffentlichung auf der öffentlichen Produktdemo.</p>';
   $ts=(int)($snapshot['observed']??0);
   if(!$ts||$ts>time()||time()-$ts>93600){echo '<p>Keine aktuellen verifizierten ChatGPT-Aufgabendaten vorhanden.</p></div>';return;}
   echo '<p>Beobachtet: '.esc_html(wp_date('d.m.Y H:i',$ts)).'</p><table class="widefat striped"><thead><tr><th>Aufgabe</th><th>Status</th><th>Letzter Lauf</th><th>Nächster Lauf</th></tr></thead><tbody>';
   foreach((array)($snapshot['tasks']??[]) as $t){
    echo '<tr><td>'.esc_html($t['title']??'').'</td><td>'.esc_html($t['status']??'unknown').'</td><td>'.esc_html($t['lastRun']??'—').'</td><td>'.esc_html($t['nextRun']??'—').'</td></tr>';
   }
   echo '</tbody></table></div>';
  });
 });
