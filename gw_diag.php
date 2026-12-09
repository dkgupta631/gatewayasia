<?php
// Temporary server check for the dashboard 503. Open: /gw_diag.php?key=q1gzwc8kx4ydapo7fhi6
// DELETE THIS FILE once the problem is found.
if (!isset($_GET['key']) || $_GET['key'] !== 'q1gzwc8kx4ydapo7fhi6') { header('HTTP/1.1 404 Not Found'); exit; }
header('Content-Type: text/plain; charset=utf-8');
@ini_set('display_errors', '1');
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
while (ob_get_level()) ob_end_flush();
function out($label, $value) { echo str_pad($label, 26) . ': ' . $value . "\n"; flush(); }
$t0 = microtime(true);

echo "== PHP ==\n";
out('PHP version', PHP_VERSION . ' (' . PHP_SAPI . ')');
out('mysql_* functions', function_exists('mysql_connect') ? 'yes' : 'NO - app needs PHP 5.6 (ea-php56)');
out('memory_limit', ini_get('memory_limit'));
out('max_execution_time', ini_get('max_execution_time'));
out('Loaded php.ini', php_ini_loaded_file() . ' | extra: ' . php_ini_scanned_files());
out('User', function_exists('posix_getpwuid') ? json_encode(posix_getpwuid(posix_geteuid())) : get_current_user());

echo "\n== Session ==\n";
$sp = session_save_path();
out('session.save_path', $sp === '' ? '(default)' : $sp);
if ($sp !== '') {
    $dir = preg_replace('/^.*;/', '', $sp);
    out('folder exists / writable', (is_dir($dir) ? 'exists' : 'MISSING') . ' / ' . (is_writable($dir) ? 'writable' : 'NOT writable'));
}
$ok = @session_start();
out('session_start()', $ok ? 'ok (id ' . substr(session_id(), 0, 6) . '...)' : 'FAILED');
$_SESSION['gw_diag'] = time();
session_write_close();

echo "\n== Database ==\n";
$t = microtime(true);
require __DIR__ . '/config.php';
out('config.php + connect', 'ok in ' . round((microtime(true) - $t) * 1000) . ' ms');
$t = microtime(true);
$r = mysql_query('SELECT COUNT(*) FROM tbl_add_unit', $link);
out('test query', $r ? 'ok, ' . mysql_result($r, 0) . ' units in ' . round((microtime(true) - $t) * 1000) . ' ms' : 'FAILED: ' . mysql_error($link));
$r = mysql_query("SHOW VARIABLES LIKE 'version'", $link);
out('MySQL version', $r ? mysql_result($r, 0, 1) : '?');

echo "\n== Recent PHP errors (last 40 lines) ==\n";
foreach (array(__DIR__ . '/error_log', dirname(__DIR__) . '/logs/error_log', ini_get('error_log')) as $log) {
    if ($log && is_file($log) && is_readable($log)) {
        echo "-- $log\n";
        $lines = @file($log);
        echo implode('', array_slice($lines, -40)) . "\n";
    }
}
out('Total time', round((microtime(true) - $t0) * 1000) . ' ms');
echo "\nDone.\n";
