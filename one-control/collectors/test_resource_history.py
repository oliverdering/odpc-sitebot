import pathlib
import subprocess
import unittest

class ResourceHistoryTest(unittest.TestCase):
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
$n=1000000;
$r=['observed'=>$n,'phpPeakBytes'=>80,'phpLimitBytes'=>100];
check($f($r)==80);
check($f(array_replace($r,['phpPeakBytes'=>90]))==90);
check($f(array_replace($r,['phpLimitBytes'=>0]))===null);
check($f(array_replace($r,['phpPeakBytes'=>-1]))===null);
check(count($h([$r],$r,$n))===1);
check(count($h([array_replace($r,['observed'=>$n-604801]),array_replace($r,['observed'=>$n+1])],$r,$n))===1);
$rows=[];for($i=0;$i<700;$i++)$rows[]=array_replace($r,['observed'=>$n-$i]);
check(count($h($rows,$r,$n))===672);
'''
        subprocess.run(["php", "/dev/stdin", str(plugin)], input=php, text=True, check=True)

if __name__ == "__main__":
    unittest.main()
