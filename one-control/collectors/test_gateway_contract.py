import pathlib
import subprocess
import unittest

class GatewayContract(unittest.TestCase):
    def test_gateway(self):
        plugin = pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php"
        php = r'''<?php
define('ABSPATH', '/');
function add_action($a,$b,$c=10){if($a==='rest_api_init')$b();}
function add_filter(...$args){}
function register_rest_route($ns,$path,$args){if(strpos($path,'/metrics/')===0)$GLOBALS['route']=$args;if(strpos($path,'/admin-agent-import/')===0)$GLOBALS['agent_admin_route']=$args;if($path==='/admin-import/wpvibe')$GLOBALS['admin_route']=$args;}
function is_ssl(){return $GLOBALS['ssl']??true;}
function current_user_can($cap){return $cap==='manage_options'&&($GLOBALS['admin']??false);}
function get_option($k,$d=[]){return $GLOBALS['opts'][$k]??$d;}
function update_option($k,$v,$a=false){$GLOBALS['opts'][$k]=$v;return true;}
function wp_cache_delete(...$args){}
function rest_ensure_response($v){return $v;}
class WP_Error {public $code; function __construct($c,$m,$d){$this->code=$c;}}
class DB {public $options='test_options';function prepare($s,...$a){return $s;}function get_var($s){return 1;}}
$wpdb=new DB;
class Req implements ArrayAccess {
 public $p; public $key=''; public $agent='claude';
 function offsetExists(mixed $o):bool{return $o==='agent';}
 function offsetGet(mixed $o):mixed{return $this->agent;}
 function offsetSet(mixed $o,mixed $v):void{}
 function offsetUnset(mixed $o):void{}
 function get_header($k){return $this->key;}
 function get_json_params(){return $this->p;}
 function get_body(){return json_encode($this->p);}
}
require $argv[1];
function check($b){if(!$b)exit(1);}
$q=new Req;
$auth=$route['permission_callback'];$cb=$route['callback'];
putenv('ODPC_OC_KEY_CLAUDE='.str_repeat('a',32));
check(!$auth($q));$q->key=str_repeat('a',32);check($auth($q));
define('ODPC_OC_KEY_CLAUDE',str_repeat('b',32));
$q->key=str_repeat('b',32);check(!$auth($q));
putenv('ODPC_OC_KEY_CLAUDE');check($auth($q));
$q->key=str_repeat('a',32);check(!$auth($q));
check(\ODPC\OneControl\Release\odpc_oc_agent_key('claire')===false);
check(\ODPC\OneControl\Release\odpc_oc_agent_key('unknown')===false);
$q->key=str_repeat('b',32);

$q->p=['schemaVersion'=>1,'agent'=>'claude','provider'=>'Anthropic','metricType'=>'quota','unit'=>'percent','status'=>'ok','product'=>'Claude Code','plan'=>'test','window'=>'5h','source'=>'test','remainingPercent'=>42,'observedAt'=>gmdate('Y-m-d\\TH:i:s\\Z',time()-1),'resetAt'=>gmdate('Y-m-d\\TH:i:s\\Z',time()+3600)];
$good=$q->p;
$q->p['remainingPercent']=101;check($cb($q)->code==='invalid_metric');
$q->p=$good;$q->p['provider']='OpenAI';check($cb($q)->code==='invalid_metric');
$q->p=$good;$q->p['observedAt']=gmdate('Y-m-d\\TH:i:s\\Z',time()-3600);check($cb($q)->code==='invalid_metric');
$q->p=$good;$result=$cb($q);check(is_array($result)&&$result['publicationApproved']===false);
check($cb($q)->code==='replay');
$q->agent='lee';check(!$auth($q));
putenv('ODPC_OC_KEY_LEE='.str_repeat('c',32));
$q->key=str_repeat('c',32);check($auth($q));
$q->p=['schemaVersion'=>1,'agent'=>'lee','provider'=>'DeepSeek','metricType'=>'balance','product'=>'DeepSeek API','source'=>'DeepSeek API','available'=>true,'observedAt'=>gmdate('Y-m-d\TH:i:s\Z',time()-1),'balances'=>[['currency'=>'USD','total_balance'=>'1.25','granted_balance'=>'0.25','topped_up_balance'=>'1.00']]];
$balance=$q->p;
$q->p['balances'][0]['total_balance']='-1';check($cb($q)->code==='invalid_metric');
$q->p=$balance;$q->p['balances'][]=$balance['balances'][0];check($cb($q)->code==='invalid_metric');
$q->p=$balance;$q->p['observedAt']=gmdate('Y-m-d\TH:i:s\Z',time()-3600);check($cb($q)->code==='invalid_metric');
$q->p=$balance;$result=$cb($q);check(is_array($result)&&$result['publicationApproved']===false);
check($cb($q)->code==='replay');
check($GLOBALS['opts']['odpc_oc_metric_lee_balance']['balances'][0]['total_balance']==='1.25');
$q->agent='wpvibe';check(!$auth($q));
putenv('ODPC_OC_KEY_WPVIBE='.str_repeat('d',32));
$q->key=str_repeat('d',32);check($auth($q));
$q->p=['schemaVersion'=>1,'agent'=>'wpvibe','provider'=>'WPVibe','metricType'=>'quota','unit'=>'calls','window'=>'rolling24h','source'=>'WPVibe get_profile','status'=>'ok','used'=>52,'limit'=>100,'remaining'=>48,'observedAt'=>gmdate('Y-m-d\TH:i:s\Z',time()-1)];
$usage=$q->p;
$q->p['remaining']=49;check($cb($q)->code==='invalid_metric');
$q->p=$usage;$q->p['observedAt']=gmdate('Y-m-d\TH:i:s\Z',time()-3600);check($cb($q)->code==='invalid_metric');
$q->p=$usage;$result=$cb($q);check(is_array($result)&&$result['publicationApproved']===false);
check($cb($q)->code==='replay');
check($GLOBALS['opts']['odpc_oc_metric_wpvibe_calls']['remainingPercent']==48);
check(!isset($GLOBALS['opts']['odpc_oc_metric_wpvibe_calls']['resetAt']));
check(count($GLOBALS['opts']['odpc_oc_wpvibe_history'])===1);
check($GLOBALS['opts']['odpc_oc_wpvibe_history'][0]['remaining']===48);

$a=$GLOBALS['admin_route'];
check(!$a['permission_callback']());
$GLOBALS['admin']=true;$GLOBALS['ssl']=false;check(!$a['permission_callback']());
$GLOBALS['ssl']=true;check($a['permission_callback']());
$q->p=$usage;check($a['callback']($q)->code==='replay');
unset($GLOBALS['opts']['odpc_oc_metric_wpvibe_calls']);
$q->p['remaining']=99;check($a['callback']($q)->code==='invalid_metric');
$q->p=$usage;$result=$a['callback']($q);check(is_array($result)&&$result['publicationApproved']===false);
$aa=$GLOBALS['agent_admin_route'];$q->agent='claude';$q->p=$good;
$GLOBALS['admin']=false;check(!$aa['permission_callback']($q));
$GLOBALS['admin']=true;$GLOBALS['ssl']=false;check(!$aa['permission_callback']($q));
$GLOBALS['ssl']=true;check($aa['permission_callback']($q));
$q->agent='unknown';check(!$aa['permission_callback']($q));check($aa['callback']($q)->code==='invalid_metric');
$q->agent='claude';check($aa['callback']($q)->code==='replay');
$q->p['window']='7d';$result=$aa['callback']($q);check(is_array($result)&&$result['publicationApproved']===false);
check(isset($GLOBALS['opts']['odpc_oc_metric_claude_5h'],$GLOBALS['opts']['odpc_oc_metric_claude_7d']));
$q->p['provider']='OpenAI';check($aa['callback']($q)->code==='invalid_metric');

'''
        subprocess.run(["php", "/dev/stdin", str(plugin)], input=php, text=True, check=True)

if __name__ == "__main__":
    unittest.main()
