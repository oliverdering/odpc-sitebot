import pathlib
import subprocess
import unittest

class FilesystemTest(unittest.TestCase):
    def test_normalization(self):
        source = (pathlib.Path(__file__).resolve().parents[1] / "odpc-one-control.php").read_text()
        start = source.index(" function odpc_oc_fs_normalize(")
        end = source.index(" add_action('odpc_oc_poll'", start)
        code = source[start:end] + '''
if(odpc_oc_fs_normalize(100.0,40.0,123)!==["total"=>100,"free"=>40,"observed"=>123])exit(1);
if(odpc_oc_fs_normalize(100,0,123)===null)exit(2);
foreach([[0,0],[100,101],[100,-1],[false,0],[100,NAN],[INF,0],["100",20]] as [$t,$f]){
 if(odpc_oc_fs_normalize($t,$f,123)!==null)exit(3);
}
'''
        subprocess.run(["php", "-r", code], check=True)
