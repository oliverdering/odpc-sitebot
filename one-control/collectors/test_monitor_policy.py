import pathlib
import re
import subprocess
import unittest

class MonitorPolicyTest(unittest.TestCase):
    def test_route_matrix(self):
        source = (pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php").read_text()
        policy = re.search(r"function odpc_oc_monitor_route_allowed\([^\n]+\n.*?\n }", source, re.S).group()
        code = policy + """
        $route='/one-control/v1/admin-diagnostics';
        foreach ([
            ['GET',$route,true,true],
            ['POST',$route,true,false],
            ['DELETE',$route,true,false],
            ['GET',$route,false,false],
            ['GET','/wp/v2/users',true,false],
            ['GET',$route.'/extra',true,false],
            ['HEAD',$route,true,false]
        ] as $case) {
            if (odpc_oc_monitor_route_allowed($case[0],$case[1],$case[2]) !== $case[3]) exit(1);
        }
        """
        subprocess.run(["php", "-r", code], check=True)
