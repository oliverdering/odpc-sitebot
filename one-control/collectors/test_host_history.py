import pathlib
import subprocess
import unittest

class HostHistoryTest(unittest.TestCase):
    def test_history(self):
        plugin = pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php"
        php = r'''<?php
define('ABSPATH','/');
function add_action(...$a){}
function add_filter(...$a){}
require $argv[1];
function check($b){if(!$b)exit(1);}
$f='\ODPC\OneControl\Release\odpc_oc_host_percent';
$h='\ODPC\OneControl\Release\odpc_oc_host_history_append';
$now=1000000;
$row=function($t,$v=80,$l=100){return ['observed'=>$t,'phpPeakBytes'=>$v,'phpLimitBytes'=>$l];};
check($f($row($now))==80);
check($f($row($now,90))==90);
check($f($row($now,110))==110);
check($f($row($now,80,0))===null);
check($f($row($now,-1))===null);
check($f($row($now,'80'))===null);
$r=$h([$row($now-604801),$row($now+1),$row($now-1),$row($now,80)],$row($now,90),$now);
check(count($r)===2&&$r[1]['phpPeakBytes']===90);
$many=[];for($i=0;$i<700;$i++)$many[]=$row($now-$i);
$r=$h($many,[],$now);
check(count($r)===672&&$r[671]['observed']===$now);
'''
        subprocess.run(["php", "/dev/stdin", str(plugin)], input=php, text=True, check=True)

if __name__ == "__main__":
    unittest.main()
