import pathlib
import subprocess
import unittest

class HostResourcesTest(unittest.TestCase):
    def test_resources(self):
        plugin = pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php"
        php = r'''<?php
define('ABSPATH','/');
function add_action(...$a){}
function add_filter(...$a){}
function current_user_can($cap){return false;}
require $argv[1];
function check($b){if(!$b)exit(1);}
$f='\ODPC\OneControl\Release\odpc_oc_memory_limit_bytes';
check($f('128M')===134217728);
check($f('1G')===1073741824);
check($f('64k')===65536);
check($f('1024')===1024);
foreach(['-1','0','invalid','999999999999999999999G','1.5M'] as $v)check($f($v)===null);
check(\ODPC\OneControl\Release\odpc_oc_host_resources_view(100)==='');
'''
        subprocess.run(["php", "/dev/stdin", str(plugin)], input=php, text=True, check=True)

if __name__ == "__main__":
    unittest.main()
