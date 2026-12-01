import pathlib
import subprocess
import unittest

class SearchConsoleValidationTest(unittest.TestCase):
    def test_validation(self):
        path = pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php"
        source = path.read_text()
        start = source.index(" function odpc_oc_sc_summary(")
        end = source.index(" function odpc_oc_sc_admin_report(", start)
        code = source[start:end] + '''
$cases = [
 [[["clicks"=>2,"impressions"=>9]], ["clicks"=>2,"impressions"=>9]],
 [[["clicks"=>0,"impressions"=>0]], ["clicks"=>0,"impressions"=>0]],
 [[], null],
 [[["clicks"=>-1,"impressions"=>9]], null],
 [[["clicks"=>10,"impressions"=>9]], null],
 [[["clicks"=>"2","impressions"=>9]], null],
 [[["clicks"=>1.5,"impressions"=>9]], null],
 [[["clicks"=>2]], null],
];
foreach ($cases as [$input,$expected]) {
 if (odpc_oc_sc_summary($input)!==$expected) exit(1);
}
'''
        subprocess.run(["php", "-r", code], check=True)

if __name__ == "__main__":
    unittest.main()
