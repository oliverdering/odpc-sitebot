import pathlib
import subprocess
import unittest

class GA4ValidationTest(unittest.TestCase):
    def test_validation(self):
        source = (pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php").read_text()
        start = source.index(" function odpc_oc_ga4_summary(")
        end = source.index(" function odpc_oc_ga4_admin_report(", start)
        code = source[start:end] + '''
$d=["metricHeaders"=>[["name"=>"sessions"],["name"=>"activeUsers"],["name"=>"screenPageViews"]],"rows"=>[["metricValues"=>[["value"=>"12"],["value"=>"8"],["value"=>"30"]]]]];
if(odpc_oc_ga4_summary($d)!==["sessions"=>12,"activeUsers"=>8,"screenPageViews"=>30])exit(1);
foreach(["-1","1.5","999999999999999999999999","bad"] as $v){
 $bad=$d;$bad["rows"][0]["metricValues"][0]["value"]=$v;
 if(odpc_oc_ga4_summary($bad)!==null)exit(2);
}
$bad=$d;$bad["metricHeaders"][1]["name"]="sessions";
if(odpc_oc_ga4_summary($bad)!==null)exit(3);
$bad=$d;$bad["metadata"]["subjectToThresholding"]=true;
if(odpc_oc_ga4_summary($bad)!==null)exit(4);
if(odpc_oc_ga4_summary([])!==null)exit(5);
'''
        subprocess.run(["php", "-r", code], check=True)

if __name__ == "__main__":
    unittest.main()
