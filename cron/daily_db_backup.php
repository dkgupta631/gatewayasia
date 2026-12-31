<?php require_once __DIR__ . '/../php_compat.php';
/**
 * Daily database backup: <database>_<DDMONYYYY>.sql, at most one file per day.
 *
 * Usage (CLI only, run by Task Scheduler / cron):
 *   php cron/daily_db_backup.php <backup folder outside the web root>
 *
 * The dump is written to a .tmp file and only gets its final name once it is
 * complete, so an existing .sql for today always means "already backed up".
 * Backups older than BACKUP_KEEP_DAYS are deleted, but only once today's exists,
 * so a run of failed backups never removes the last good ones.
 * Exit code: 0 = backup made or already there, 1 = failed. See backup.log.
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Run this backup from PHP CLI.'); }

define('BACKUP_KEEP_DAYS', 15); // today plus the 14 days before it

// config.php exits with code 0 when MySQL is down; make that count as a failure.
$backupFinished = false;
register_shutdown_function(function () use (&$backupFinished) {
    if (!$backupFinished) { exit(1); }
});

$dir = isset($argv[1]) ? rtrim(str_replace('\\', '/', $argv[1]), '/') : '';
if ($dir === '') { exit("Usage: php daily_db_backup.php <backup folder>\n"); }
if (!is_dir($dir) && !mkdir($dir, 0700, true)) { exit("Cannot create $dir\n"); }
$dir = str_replace('\\', '/', realpath($dir));

$appRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
if (stripos($dir . '/', $appRoot . '/') === 0) {
    exit("Refusing to store backups inside the website folder: they could be downloaded.\n");
}

function backup_log($message)
{
    global $dir;
    $line = date('Y-m-d H:i:s') . ' ' . $message . "\n";
    echo $line;
    file_put_contents($dir . '/backup.log', $line, FILE_APPEND);
}

// Deletes only files named exactly like this database's backups, by the date in the name.
function backup_delete_old($dir)
{
    $oldest = date('Ymd', strtotime('today -' . (BACKUP_KEEP_DAYS - 1) . ' days'));
    $pattern = '/^' . preg_quote(DB_DATABASE, '/') . '_(\d{2}[A-Z]{3}\d{4})\.sql$/';
    $ok = true;
    foreach (scandir($dir) as $entry) {
        if (!preg_match($pattern, $entry, $match)) { continue; }
        $date = DateTime::createFromFormat('!dMY', $match[1]);
        if (!$date || strtoupper($date->format('dMY')) !== $match[1] || $date->format('Ymd') >= $oldest) { continue; }
        $deleted = unlink($dir . '/' . $entry);
        backup_log(($deleted ? 'DELETED old ' : 'FAILED to delete ') . $entry);
        $ok = $ok && $deleted;
    }
    return $ok;
}

require __DIR__ . '/../config.php';

$lock = fopen($dir . '/backup.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    $backupFinished = true;
    exit("Another backup is running.\n");
}

$name = DB_DATABASE . '_' . strtoupper(date('dMY')) . '.sql';
$file = $dir . '/' . $name;
$tmp = $file . '.tmp';

if (is_file($file)) {
    backup_log("SKIP $name already exists");
    $backupFinished = backup_delete_old($dir);
    exit($backupFinished ? 0 : 1);
}

// Use the dump program that belongs to the running server; otherwise rely on PATH.
$dump = 'mysqldump';
$row = mysql_fetch_row(mysql_query('SELECT @@basedir', $link));
foreach (array('mariadb-dump.exe', 'mariadb-dump', 'mysqldump.exe', 'mysqldump') as $program) {
    $candidate = rtrim($row[0], '/\\') . '/bin/' . $program;
    if (is_file($candidate)) { $dump = $candidate; break; }
}

$hostParts = explode(':', DB_HOSTNAME, 2);
$command = escapeshellarg($dump)
    . ' --host=' . escapeshellarg($hostParts[0])
    . (isset($hostParts[1]) && ctype_digit($hostParts[1]) ? ' --port=' . $hostParts[1] : '')
    . ' --user=' . escapeshellarg(DB_USERNAME)
    . ' --single-transaction --quick --routines --triggers --events --hex-blob'
    . ' --default-character-set=utf8mb4'
    . ' --result-file=' . escapeshellarg($tmp)
    . ' ' . escapeshellarg(DB_DATABASE);

putenv('MYSQL_PWD=' . DB_PASSWORD); // keeps the password out of the process list
$process = proc_open($command, array(2 => array('pipe', 'w')), $pipes, null, null, array('bypass_shell' => true));
$error = 'could not start ' . $dump;
$exitCode = 1;
if (is_resource($process)) {
    $error = trim(stream_get_contents($pipes[2]));
    fclose($pipes[2]);
    $exitCode = proc_close($process);
}
putenv('MYSQL_PWD');

// mysqldump ends a complete dump with this marker.
$complete = false;
if ($exitCode === 0 && is_file($tmp)) {
    $handle = fopen($tmp, 'rb');
    fseek($handle, -min(200, filesize($tmp)), SEEK_END);
    $complete = strpos(stream_get_contents($handle), '-- Dump completed') !== false;
    fclose($handle);
}
if (!$complete || !rename($tmp, $file)) {
    if (is_file($tmp)) { unlink($tmp); }
    backup_log("FAILED $name (exit code $exitCode) $error");
    exit(1);
}

backup_log("OK $name " . filesize($file) . ' bytes');
$backupFinished = backup_delete_old($dir);
