import subprocess
import unittest
from pathlib import Path

class HistoryTests(unittest.TestCase):
    def test_retention(self):
        php = r'''<?php
define('ABSPATH','/');
function add_action(...$a){}
function add_filter(...$a){}
require $argv[1];
$now=1800000000;
$host='odpc.de';
$sample=['observed'=>$now,'ms'=>42,'http'=>200];
$old=['observed'=>$now-86401,'ms'=>1,'http'=>200];
$future=['observed'=>$now+1,'ms'=>1,'http'=>200];
$rows=\ODPC\OneControl\Release\odpc_oc_history_append([$host=>[$sample,$old,$future]],[$host=>$sample],$now);
if(count($rows[$host])!==1 || $rows[$host][0]['ms']!==42.0 || count($rows)!==5)exit(1);
'''
        path=Path(__file__).resolve().parents[1]/"odpc-one-control.php"
        subprocess.run(["php","/dev/stdin",str(path)],input=php,text=True,check=True)
