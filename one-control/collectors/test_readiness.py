import pathlib
import subprocess
import unittest

class ReadinessTest(unittest.TestCase):
    def test_normalization(self):
        plugin = pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php"
        php = r'''<?php
define('ABSPATH','/');
function add_action(...$a){}
function add_filter(...$a){}
require $argv[1];
function check($b){if(!$b)exit(1);}
$f='\ODPC\OneControl\Release\odpc_oc_readiness_normalize';
check($f(null,100)['status']==='no_run');
check($f(['id'=>-1],100)['status']==='no_run');
$r=$f(['id'=>123,'event'=>'push','status'=>'completed','conclusion'=>'success','secret'=>'ignored'],100);
check($r===['observed'=>100,'status'=>'completed','id'=>123,'event'=>'push','conclusion'=>'success']);
$r=$f(['id'=>123,'event'=>'<script>','status'=>'queued','conclusion'=>null],100);
check($r['event']==='unknown'&&$r['conclusion']==='unknown');
'''
        subprocess.run(["php", "/dev/stdin", str(plugin)], input=php, text=True, check=True)

if __name__ == "__main__":
    unittest.main()
