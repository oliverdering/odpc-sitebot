import pathlib
import subprocess
import unittest

class RepoSummaryTest(unittest.TestCase):
    def test_contract(self):
        path = pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php"
        source = path.read_text()
        start = source.index("function odpc_oc_repo_normalize(")
        end = source.index("add_action(", start)
        php = "<?php\n" + source[start:end] + """
$now=1796119200;
$r=['full_name'=>'oliverdering/odpc-sitebot','pushed_at'=>'2026-12-01T09:00:00Z'];
$v=odpc_oc_repo_normalize($r,3,2,$now);
if($v===null||$v['issues']!==3||$v['pulls']!==2||$v['observed']!==$now)exit(1);
foreach([[-1,2],['3',2],[3,null],[true,2]] as $pair){
 if(odpc_oc_repo_normalize($r,$pair[0],$pair[1],$now)!==null)exit(2);
}
if(odpc_oc_repo_normalize(['full_name'=>'other/repo'],3,2,$now)!==null)exit(3);
$r['pushed_at']='2099-01-01T00:00:00Z';
if(odpc_oc_repo_normalize($r,3,2,$now)!==null)exit(4);
"""
        subprocess.run(["php"], input=php, text=True, check=True)
