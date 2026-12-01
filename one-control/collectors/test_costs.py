import pathlib
import subprocess
import unittest

class CostsTest(unittest.TestCase):
    def test_costs(self):
        plugin = pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php"
        php = r'''<?php
define('ABSPATH','/');
function add_action(...$a){}
function add_filter(...$a){}
function current_user_can($cap){return false;}
require $argv[1];
function check($b){if(!$b)exit(1);}
$f='\ODPC\OneControl\Release\odpc_oc_cost_normalize';
$t='\ODPC\OneControl\Release\odpc_oc_cost_totals';
$r=['id'=>'test','label'=>'Test','source'=>'fixture','currency'=>'EUR','interval'=>'monthly','amountMinor'=>1000,'confirmed'=>true];
check($f($r)!==null);
check($f(array_replace($r,['confirmed'=>false]))===null);
check($f(array_replace($r,['amountMinor'=>-1]))===null);
check($f(array_replace($r,['renewalDate'=>'2026-02-30']))===null);
check($t([$r,array_replace($r,['currency'=>'USD','interval'=>'yearly'])])===['EUR'=>12000,'USD'=>1000]);
check(\ODPC\OneControl\Release\odpc_oc_costs_view()==='');
'''
        subprocess.run(["php", "/dev/stdin", str(plugin)], input=php, text=True, check=True)
