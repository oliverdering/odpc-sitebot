import pathlib
import subprocess
import unittest

class CostMergeTest(unittest.TestCase):
    def test_merge(self):
        plugin = pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php"
        php = r'''<?php
define('ABSPATH','/');
function add_action(...$a){}
function add_filter(...$a){}
require $argv[1];
function check($b){if(!$b)exit(1);}
$f='\ODPC\OneControl\Release\odpc_oc_cost_merge';
$a=['id'=>'a','label'=>'A','source'=>'fixture','currency'=>'EUR','interval'=>'monthly','amountMinor'=>1000,'confirmed'=>true];
$b=array_replace($a,['id'=>'b']);
$r=$f([$a],[$b]);
check(count($r)===2);
check($f($r,[array_replace($a,['amountMinor'=>2000])])[0]['amountMinor']===2000);
check($f([$a],[$b,$b])===null);
check($f([$a],[array_replace($b,['confirmed'=>false])])===null);
'''
        subprocess.run(["php", "/dev/stdin", str(plugin)], input=php, text=True, check=True)
