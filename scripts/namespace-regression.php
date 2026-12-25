<?php
// STATUS: DIAMANT VGT SUPREME
declare(strict_types=1);

$root = dirname(__DIR__);
define('ABSPATH', $root . DIRECTORY_SEPARATOR);
define('VIS_PATH', str_replace('\\', '/', $root) . '/');

require_once $root . '/class-vis-bootstrapper.php';
VIS_Bootstrapper::register_autoloader();

$failures = [];
$canonical = [
    'VisionGaia\\GeDefense\\Core\\Bootstrapper' => 'VIS_Bootstrapper',
    'VisionGaia\\GeDefense\\Core\\Security' => 'VIS_Security',
    'VisionGaia\\GeDefense\\Modules\\ThroneGuard\\ThroneGuard' => 'VIS_Throne_Guard',
    'VisionGaia\\GeDefense\\Modules\\LoginPager\\LoginPager' => 'VIS_LoginPager',
    'VisionGaia\\GeDefense\\Modules\\Morpheus\\Morpheus' => 'VGT\\Sentinel\\Modules\\Morpheus\\Vis_Morpheus',
    'VisionGaia\\GeDefense\\Modules\\Gorgon\\Gorgon' => 'VGT\\Sentinel\\Modules\\Gorgon\\Vis_Gorgon',
];
foreach ($canonical as $class => $legacy) {
    if (!class_exists($class)) {
        $failures[] = 'Canonical symbol unavailable: ' . $class;
        continue;
    }
    if (!class_exists($legacy, false) || !is_a($class, $legacy, true)) {
        $failures[] = 'Legacy compatibility alias unavailable: ' . $legacy;
    }
}

$domainRoots = ['core', 'dashboard', 'scanner', 'modules', 'compatibility'];
foreach ($domainRoots as $domainRoot) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root . '/includes/' . $domainRoot, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterator as $file) {
        if (!$file instanceof SplFileInfo || !$file->isFile() || strtolower($file->getExtension()) !== 'php') {
            continue;
        }
        $source = file_get_contents($file->getPathname());
        if (!is_string($source)) {
            $failures[] = 'Namespace source unavailable.';
            continue;
        }
        $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
        if ($relative === 'includes/core/class-namespace-compatibility.php') {
            continue;
        }
        if (preg_match('/^\s*namespace\s+(?!VisionGaia\\\\GeDefense(?:\\\\|;))/m', $source) === 1) {
            $failures[] = 'Foreign namespace declaration: ' . $relative;
        }
        if (str_contains($source, 'VisionGaia\\Integrity\\') || str_contains($source, 'VGT\\Sentinel\\')) {
            $failures[] = 'Legacy namespace reference escaped boundary: ' . $relative;
        }
        // Catch unqualified global VIS_*/VGT_* static calls or instantiations inside namespaced files
        // (GF-001 class of bug: class_exists('VIS_Security') passes while VIS_Security::foo() fatals).
        if (preg_match('/^\s*namespace\s+[A-Za-z0-9_\\\\]+\s*;/m', $source) === 1) {
            $uses = [];
            if (preg_match_all('/^\s*use\s+(?:function\s+|const\s+)?([^;]+);/m', $source, $um)) {
                foreach ($um[1] as $u) {
                    foreach (explode(',', $u) as $part) {
                        $part = trim($part);
                        if (preg_match('/as\s+(\w+)$/i', $part, $am)) {
                            $uses[$am[1]] = true;
                        } else {
                            $segs = explode('\\', $part);
                            $uses[end($segs)] = true;
                        }
                    }
                }
            }
            if (preg_match_all('/(?<![\\\\A-Za-z0-9_>:\$])((?:VIS|VGT)_[A-Za-z0-9_]+)\s*::(?!class\b)/m', $source, $cm, PREG_OFFSET_CAPTURE)) {
                foreach ($cm[1] as $m) {
                    if (!isset($uses[$m[0]])) {
                        $line = substr_count(substr($source, 0, $m[1]), "\n") + 1;
                        $failures[] = 'Unqualified global static call in namespaced file: ' . $relative . ':' . $line . ' (' . $m[0] . '::)';
                    }
                }
            }
            if (preg_match_all('/\bnew\s+((?:VIS|VGT)_[A-Za-z0-9_]+)\b/m', $source, $cm, PREG_OFFSET_CAPTURE)) {
                foreach ($cm[1] as $m) {
                    if (!isset($uses[$m[0]])) {
                        $line = substr_count(substr($source, 0, $m[1]), "\n") + 1;
                        $failures[] = 'Unqualified global instantiation in namespaced file: ' . $relative . ':' . $line . ' (new ' . $m[0] . ')';
                    }
                }
            }
        }
    }
}

if ($failures !== []) {
    fwrite(STDERR, "VGT NAMESPACE REGRESSION: FAILED\n" . implode("\n", $failures) . "\n");
    exit(1);
}

fwrite(STDOUT, "VGT NAMESPACE REGRESSION: PASS\n");
