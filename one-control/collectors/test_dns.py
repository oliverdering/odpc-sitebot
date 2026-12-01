import pathlib
import subprocess
import unittest

class DnsTest(unittest.TestCase):
    def test_normalization(self):
        plugin = pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php"
        php = r'''<?php
define('ABSPATH','/');
function add_action(...$a){}
function add_filter(...$a){}
require $argv[1];
function check($b){if(!$b)exit(1);}
$f='\ODPC\OneControl\Release\odpc_oc_dns_normalize';
check($f([],100)['status']==='no_address_observed');
check($f(false,100)['status']==='no_address_observed');
check($f([['type'=>'CNAME','target'=>'example.org']],100)['status']==='alias_only');
$r=$f([['type'=>'A','ip'=>'192.0.2.1'],['type'=>'AAAA','ipv6'=>'2001:db8::1'],['type'=>'A','ip'=>'invalid'],['type'=>'TXT','txt'=>'ignored']],100);
check($r['status']==='address_found'&&$r['observed']===100);
check($r['counts']===['A'=>1,'AAAA'=>1,'CNAME'=>0]);
check(!isset($r['ip']));
'''
        subprocess.run(["php", "/dev/stdin", str(plugin)], input=php, text=True, check=True)

if __name__ == "__main__":
    unittest.main()
