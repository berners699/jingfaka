"""Clean-clone regression check for the standalone deployment packager."""
import json
import shutil
import subprocess
import sys
import tarfile
import tempfile
import unittest
from pathlib import Path


class PackageTests(unittest.TestCase):
    def test_clean_clone_builds_private_release_without_changing_source(self):
        with tempfile.TemporaryDirectory(prefix='jingfaka-package-test-') as tmp:
            root = Path(tmp)
            for name in ['deploy/native', 'application', 'extend', 'framework', 'vendor', 'public', 'docs/deployment/177.2.18.123-native/evidence']:
                (root / name).mkdir(parents=True, exist_ok=True)
            (root / 'composer.json').write_text(json.dumps({'name': 'vendor/', 'require': {}, 'require-dev': {}}))
            (root / 'composer.lock').write_text(json.dumps({'packages': []}))
            config = "<?php return ['show_error_msg' => true, 'httponly' => '', 'default_timezone' => 'PRC'];"
            (root / 'application/config.php').write_text(config)
            (root / 'think').write_text('<?php')
            (root / 'LICENSE').write_text('fixture')
            source = Path(__file__).resolve().parents[1] / 'package.py'
            shutil.copyfile(source, root / 'deploy/native/package.py')
            result = subprocess.run([sys.executable, str(root / 'deploy/native/package.py')], capture_output=True, text=True)
            self.assertEqual(result.returncode, 0, result.stderr)
            self.assertEqual((root / '.local').stat().st_mode & 0o777, 0o700)
            self.assertEqual((root / '.local/native').stat().st_mode & 0o777, 0o700)
            self.assertEqual((root / 'application/config.php').read_text(), config)
            archive = next((root / '.local/native').glob('*.tar.gz'))
            with tarfile.open(archive) as tar:
                packaged = tar.extractfile('application/config.php').read().decode()
                self.assertIn("'default_timezone' => 'Asia/Shanghai'", packaged)
                self.assertIn("'show_error_msg' => false", packaged)
                self.assertIn('public/install/lock', tar.getnames())
            manifest = json.loads((root / '.local/native/release.json').read_text())
            self.assertEqual(len(manifest['archive_sha256']), 64)


if __name__ == '__main__':
    unittest.main()
