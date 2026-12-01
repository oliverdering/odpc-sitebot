import pathlib
import subprocess
import unittest

class HardwareGatewayTest(unittest.TestCase):
    def test_validation(self):
        plugin = pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php"
        php = r'''<?php
define('ABSPATH','/');
function add_action(...$a){}
function add_filter(...$a){}
require $argv[1];
function check($b){if(!$b)exit(1);}
$f='\ODPC\OneControl\Release\odpc_oc_hardware_normalize';
$n=1000000;
$r=['schemaVersion'=>1,'metricType'=>'hardware','deviceId'=>'lab','observedAt'=>gmdate('Y-m-d\TH:i:s\Z',$n),'cpuPercent'=>25,'memoryTotalBytes'=>1000,'memoryAvailableBytes'=>500];
check($f($r,'lab',$n)['publicationApproved']===false);
check($f($r,'other',$n)===null);
check($f($r,'lab',$n+901)===null);
check($f(array_replace($r,['cpuPercent'=>101]),'lab',$n)===null);
check($f(array_replace($r,['memoryAvailableBytes'=>1001]),'lab',$n)===null);
check(\ODPC\OneControl\Release\odpc_oc_hardware_key('lab')===null);
'''
        subprocess.run(["php", "/dev/stdin", str(plugin)], input=php, text=True, check=True)
