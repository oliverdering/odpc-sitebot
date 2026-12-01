import pathlib
import subprocess
import unittest

class PageSpeedTest(unittest.TestCase):
    def test_score(self):
        source = (pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php").read_text()
        start = source.index(" function odpc_oc_psi_summary(")
        end = source.index(" add_action('admin_menu'", start)
        code = source[start:end] + '''
foreach([[0,0],[0.83,83],[1,100],[-1,null],[1.1,null],["0.8",null],[null,null]] as [$v,$expected]){
 $d=["lighthouseResult"=>["categories"=>["performance"=>["score"=>$v]]]];
 if(odpc_oc_psi_summary($d)!==$expected)exit(1);
}
if(odpc_oc_psi_summary([])!==null)exit(2);
'''
        subprocess.run(["php", "-r", code], check=True)
