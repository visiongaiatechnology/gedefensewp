<?php
// Regression suite for GeDefense WP 8.6.2 hardening fixes (GF-001..GF-006).
declare(strict_types=1);

$root = dirname(__DIR__);
define('ABSPATH', str_replace('\\', '/', $root) . '/');
define('VIS_PATH', str_replace('\\', '/', $root) . '/');
define('VIS_TRUST_PROXY', true);
define('VIS_TRUSTED_PROXY_IPS', ['127.0.0.1', '::1']);

class AppException extends Exception {}
class ValidationException extends AppException {}
class SecurityException extends AppException {}
class StorageException extends AppException {}

require_once $root . '/includes/core/class-vis-security.php';
require_once $root . '/includes/modules/morpheus/src/shields/class-morpheus-shield-db.php';

use VisionGaia\GeDefense\Modules\Morpheus\Morpheus_Shield_DB;

$failures = [];
$assert = static function (bool $cond, string $msg) use (&$failures): void {
    if (!$cond) {
        $failures[] = $msg;
    }
};

// GF-001 (+ Gorgon + ThreatIntel): fully qualified \VIS_Security calls in namespaced modules
foreach ([
    'includes/modules/nemesis/class-vis-nemesis.php' => "\\VIS_Security::install_key( 'nemesis-canary' )",
    'includes/modules/gorgon/src/class-vis-gorgon-ajax.php' => "\\VIS_Security::install_key('gorgon-node')",
    'includes/modules/threat-intel/class-vis-threat-intel.php' => "\\VIS_Security::pinned_https_get(",
] as $rel => $needle) {
    $src = file_get_contents($root . '/' . $rel);
    $assert(is_string($src) && str_contains($src, $needle), 'GF-001 namespace fix missing in ' . $rel);
}

// GF-002: Trusted proxy RFC1918/ULA client IP resolution without trusting loopback/link-local/untrusted proxies
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$_SERVER['HTTP_X_FORWARDED_FOR'] = '192.168.56.101';
$assert(VIS_Security::client_ip() === '192.168.56.101', 'GF-002: RFC1918 client behind trusted loopback proxy not resolved.');

$_SERVER['HTTP_X_FORWARDED_FOR'] = '10.0.0.5, 203.0.113.42';
$assert(VIS_Security::client_ip() === '203.0.113.42', 'GF-002: Rightmost non-trusted public client must win against spoofed private hop.');

$_SERVER['HTTP_X_FORWARDED_FOR'] = '127.0.0.1';
$assert(VIS_Security::client_ip() === '127.0.0.1', 'GF-002: Loopback XFF hop must remain rejected.');

$_SERVER['HTTP_X_FORWARDED_FOR'] = '169.254.169.254';
$assert(VIS_Security::client_ip() === '127.0.0.1', 'GF-002: Link-local XFF hop must remain rejected.');

$_SERVER['HTTP_X_FORWARDED_FOR'] = 'fd12:3456:789a::1';
$assert(VIS_Security::client_ip() === 'fd12:3456:789a::1', 'GF-002: IPv6 ULA client behind trusted proxy not resolved.');

$_SERVER['REMOTE_ADDR'] = '198.51.100.77'; // NOT in VIS_TRUSTED_PROXY_IPS
$_SERVER['HTTP_X_FORWARDED_FOR'] = '192.168.56.101';
$assert(VIS_Security::client_ip() === '198.51.100.77', 'GF-002: Untrusted proxy XFF must be ignored.');

$assert(!VIS_Security::is_private_client_ip('127.0.0.1'), 'GF-002: Loopback must not count as private client IP.');
$assert(!VIS_Security::is_private_client_ip('169.254.1.1'), 'GF-002: Link-local must not count as private client IP.');
$assert(!VIS_Security::is_private_client_ip('0.0.0.0'), 'GF-002: Unspecified must not count as private client IP.');
$assert(!VIS_Security::is_private_client_ip('::1'), 'GF-002: IPv6 loopback must not count as private client IP.');
$assert(!VIS_Security::is_private_client_ip('fe80::1'), 'GF-002: IPv6 link-local must not count as private client IP.');
$assert(VIS_Security::is_private_client_ip('192.168.56.101'), 'GF-002: RFC1918 192.168/16 rejected.');
$assert(VIS_Security::is_private_client_ip('10.20.30.40'), 'GF-002: RFC1918 10/8 rejected.');
$assert(VIS_Security::is_private_client_ip('172.16.5.9'), 'GF-002: RFC1918 172.16/12 rejected.');

$aegisSrc = file_get_contents($root . '/includes/modules/aegis/class-vis-aegis.php');
$assert(is_string($aegisSrc) && str_contains($aegisSrc, 'if (!$proxy_headers_present && $server_ip !== \'\' && $server_ip === $ip)'), 'GF-002: AEGIS SERVER_ADDR check must not bypass proxied requests.');

// GF-003: Morpheus benign options DML scoping + WooCommerce prefix ownership + tracer self-stop
$assert(Morpheus_Shield_DB::is_benign_options_dml("DELETE FROM wp_options WHERE option_name LIKE '_transient_%'", 'wp_options'), 'GF-003: Benign transient cleanup rejected.');
$assert(Morpheus_Shield_DB::is_benign_options_dml("DELETE FROM `wp_options` WHERE option_name = '_wc_session_abc123'", 'wp_options'), 'GF-003: Benign WC session cleanup rejected.');
$assert(Morpheus_Shield_DB::is_benign_options_dml("INSERT INTO wp_options (option_name, option_value, autoload) VALUES ('_transient_wc_test', '1', 'no') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value)", 'wp_options'), 'GF-003: Benign transient upsert rejected.');
$assert(!Morpheus_Shield_DB::is_benign_options_dml("UPDATE wp_options SET option_value = '1' WHERE option_name = 'users_can_register'", 'wp_options'), 'GF-003: Dangerous users_can_register write wrongly allowed.');
$assert(!Morpheus_Shield_DB::is_benign_options_dml("UPDATE wp_options SET option_value = 'https://evil' WHERE option_name = 'siteurl'", 'wp_options'), 'GF-003: Dangerous siteurl write wrongly allowed.');
$assert(!Morpheus_Shield_DB::is_benign_options_dml("DELETE FROM wp_options WHERE option_name LIKE '_transient_%' OR option_name = 'active_plugins'", 'wp_options'), 'GF-003: OR injection wrongly allowed.');
$assert(!Morpheus_Shield_DB::is_benign_options_dml("DELETE FROM wp_options WHERE option_name LIKE '_transient_%'; DROP TABLE wp_users", 'wp_options'), 'GF-003: Stacked query wrongly allowed.');
$assert(!Morpheus_Shield_DB::is_benign_options_dml("INSERT INTO wp_options (option_name, option_value) VALUES ('_transient_x', (SELECT user_pass FROM wp_users))", 'wp_options'), 'GF-003: Subquery wrongly allowed.');

$tracerSrc = file_get_contents($root . '/includes/modules/morpheus/src/class-morpheus-tracer.php');
$assert(is_string($tracerSrc) && str_contains($tracerSrc, 'class-wpdb.php') && str_contains($tracerSrc, 'stop_at_self_after_wpdb'), 'GF-003: Morpheus tracer wpdb self-stop missing.');

// GF-005: Titan REST blocking default enabled + wp-json prefix stripping + %2e%2e check
$wizardSrc = file_get_contents($root . '/includes/dashboard/views/view-setup_wizard.php');
$assert(is_string($wizardSrc) && str_contains($wizardSrc, "!isset(\$opt['titan_block_rest']) || !empty(\$opt['titan_block_rest'])"), 'GF-005: Wizard default for titan_block_rest not enabled.');
$titanSrc = file_get_contents($root . '/includes/modules/titan/class-vis-titan.php');
$assert(is_string($titanSrc) && str_contains($titanSrc, "!array_key_exists('titan_block_rest', \$this->options)"), 'GF-005: Runtime default for titan_block_rest not enabled.');
$assert(is_string($titanSrc) && str_contains($titanSrc, "str_starts_with(\$normalized_route, 'wp-json/')"), 'GF-005: Titan REST wp-json prefix normalization missing.');
$assert(is_string($titanSrc) && str_contains($titanSrc, 'rawurldecode($route)'), 'GF-005: Titan REST percent-decoded traversal defense missing.');
$assert(is_string($titanSrc) && str_contains($titanSrc, "'visiongaia/v1/titan/csp-report'"), 'GF-008: Titan REST allowlist must include visiongaia/v1/titan/csp-report.');

// GF-006: GitHub workflow SHA pinning and persist-credentials: false
$wfSrc = file_get_contents($root . '/.github/workflows/hardening.yml');
$assert(is_string($wfSrc) && !preg_match('/uses:\s+[^\s@]+@v\d+\s*$/m', $wfSrc), 'GF-006: Unpinned mutable GitHub Action tag remains.');
$assert(is_string($wfSrc) && substr_count($wfSrc, 'persist-credentials: false') >= 2, 'GF-006: Missing persist-credentials: false on checkout steps.');

if ($failures !== []) {
    fwrite(STDERR, "VGT WP 8.6.2 HARDENING REGRESSION: FAILED\n" . implode("\n", $failures) . "\n");
    exit(1);
}

fwrite(STDOUT, "VGT WP 8.6.2 HARDENING REGRESSION: PASS (GF-001..GF-006)\n");
