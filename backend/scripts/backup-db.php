<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only.'); }
$projectRoot = dirname(__DIR__, 2);
$backendDir  = dirname(__DIR__);
$configFile  = $backendDir . '/config/config.php';
$databaseCfg = $backendDir . '/config/database.php';
$alertHelper = $backendDir . '/includes/alert.php';

if (is_file($configFile)) {
    require_once $configFile;
}
if (is_file($databaseCfg)) {
    require_once $databaseCfg;
}

$credentials = [];
// credentials.php lives in backend/config/ (see credentials.example.php). The
// project root has no config/ folder, so the old path never loaded anything.
$credentialsFile = $backendDir . '/config/credentials.php';
if (is_file($credentialsFile)) {
    $loaded = require $credentialsFile;
    if (is_array($loaded)) {
        $credentials = $loaded;
    }
}

/**
 * Resolve a configuration value from credentials array, defined constants, or environment variables.
 */
function getBackupSetting(array $credentialKeys, array $otherKeys, string $default = '', array $credentials = []): string
{
    foreach ($credentialKeys as $key) {
        if (isset($credentials[$key]) && (string) $credentials[$key] !== '') {
            return (string) $credentials[$key];
        }
    }

    foreach ($otherKeys as $key) {
        if (defined($key)) {
            return (string) constant($key);
        }
        $envVal = getenv($key);
        if ($envVal !== false && $envVal !== '') {
            return (string) $envVal;
        }
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return (string) $_ENV[$key];
        }
    }

    return $default;
}

/**
 * Locate mysqldump executable across common paths.
 */
function findMysqldumpBinary(array $credentials = []): ?string
{
    $configured = getBackupSetting([], ['MYSQLDUMP_PATH', 'DB_DUMP_BIN'], '', $credentials);
    if ($configured !== '' && is_file($configured)) {
        return $configured;
    }

    $candidates = [
        '/c/xampp/mysql/bin/mysqldump.exe',
        'C:\\xampp\\mysql\\bin\\mysqldump.exe',
        '/usr/bin/mysqldump',
        '/usr/local/bin/mysqldump',
    ];

    foreach ($candidates as $path) {
        if (is_file($path)) {
            return $path;
        }
    }

    $whichCmd = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? 'where mysqldump 2>NUL' : 'command -v mysqldump 2>/dev/null';
    $found = trim((string) shell_exec($whichCmd));
    if ($found !== '') {
        $lines = preg_split('/\R+/', $found);
        if (!empty($lines[0]) && is_file($lines[0])) {
            return $lines[0];
        }
    }

    return null;
}

/**
 * Keep only the newest $keepCount backup files and delete older matching archives.
 */
function rotateBackups(string $backupDir, int $keepCount = 14): array
{
    $pattern = rtrim($backupDir, '/\\') . '/attendance_*.sql.gz';
    $files = glob($pattern) ?: [];

    usort($files, static function (string $a, string $b): int {
        $cmp = strcmp(basename($b), basename($a));
        return $cmp !== 0 ? $cmp : (filemtime($b) <=> filemtime($a));
    });

    $deleted = [];
    if (count($files) > $keepCount) {
        $staleFiles = array_slice($files, $keepCount);
        foreach ($staleFiles as $staleFile) {
            if (@unlink($staleFile)) {
                $deleted[] = basename($staleFile);
            }
        }
    }

    return $deleted;
}

function failBackup(string $reason, ?string $archivePath = null, ?string $alertHelperPath = null): int
{
    if ($archivePath !== null && is_file($archivePath) && filesize($archivePath) === 0) {
        @unlink($archivePath);
    }

    if ($alertHelperPath !== null && !function_exists('sendSeriousAlert') && is_file($alertHelperPath)) {
        require_once $alertHelperPath;
    }

    if (function_exists('sendSeriousAlert')) {
        @sendSeriousAlert('backup_failed', $reason, 'backend/scripts/backup-db.php', $reason);
    }

    fwrite(STDERR, '[BACKUP FAILED] ' . $reason . PHP_EOL);
    return 1;
}

$dbHost = getBackupSetting(['host'], ['DB_HOST', 'MYSQL_HOST'], '127.0.0.1', $credentials);
$dbPort = getBackupSetting(['port'], ['DB_PORT', 'MYSQL_PORT'], '3306', $credentials);
$dbName = getBackupSetting(['database'], ['DB_NAME', 'MYSQL_DATABASE'], 'attendance_db', $credentials);
$dbUser = getBackupSetting(['username'], ['DB_USER', 'MYSQL_USER'], 'root', $credentials);
$dbPass = getBackupSetting(['password'], ['DB_PASS', 'DB_PASSWORD', 'MYSQL_PASSWORD'], '', $credentials);
$tzName = getBackupSetting(['timezone'], ['APP_TIMEZONE'], 'Africa/Johannesburg', $credentials);

$backupDir = getBackupSetting(['backup_dir'], ['BACKUP_DIR'], $backendDir . '/backups', $credentials);
$keepCount = (int) getBackupSetting([], ['BACKUP_RETENTION_DAYS', 'BACKUP_KEEP_COUNT'], '14', $credentials);
if ($keepCount < 1) {
    $keepCount = 14;
}

if (!is_dir($backupDir) && !mkdir($backupDir, 0750, true) && !is_dir($backupDir)) {
    exit(failBackup('Unable to create backup directory: ' . $backupDir, null, $alertHelper));
}

$mysqldump = findMysqldumpBinary($credentials);
if ($mysqldump === null) {
    exit(failBackup('mysqldump binary not found on system.', null, $alertHelper));
}

$tz = new DateTimeZone($tzName !== '' ? $tzName : 'Africa/Johannesburg');
$now = new DateTimeImmutable('now', $tz);
$timestamp = $now->format('Y-m-d_Hi');
$fileName = sprintf('attendance_%s.sql.gz', $timestamp);
$archivePath = rtrim($backupDir, '/\\') . '/' . $fileName;

$env = array_merge($_ENV, getenv() ?: []);
if ($dbPass !== '') {
    $env['MYSQL_PWD'] = $dbPass;
}

$dumpCmd = sprintf(
    '%s --host=%s --port=%s --user=%s --single-transaction --routines --triggers %s',
    escapeshellarg($mysqldump),
    escapeshellarg($dbHost),
    escapeshellarg($dbPort),
    escapeshellarg($dbUser),
    escapeshellarg($dbName)
);

$descriptors = [
    0 => ['pipe', 'r'],
    1 => ['pipe', 'w'],
    2 => ['pipe', 'w'],
];

$process = proc_open($dumpCmd, $descriptors, $pipes, $projectRoot, $env);
if (!is_resource($process)) {
    exit(failBackup('Failed to start mysqldump process.', $archivePath, $alertHelper));
}

fclose($pipes[0]);

$gzHandle = gzopen($archivePath, 'wb9');
if ($gzHandle === false) {
    fclose($pipes[1]);
    $stderrOut = stream_get_contents($pipes[2]);
    fclose($pipes[2]);
    proc_close($process);
    exit(failBackup('Unable to open gzip output file. ' . trim((string) $stderrOut), $archivePath, $alertHelper));
}

while (!feof($pipes[1])) {
    $chunk = fread($pipes[1], 65536);
    if ($chunk === false) {
        break;
    }
    if ($chunk !== '') {
        gzwrite($gzHandle, $chunk);
    }
}

gzclose($gzHandle);
fclose($pipes[1]);

$stderrOutput = trim((string) stream_get_contents($pipes[2]));
fclose($pipes[2]);

$exitCode = proc_close($process);
if ($exitCode !== 0) {
    exit(failBackup('mysqldump exited with code ' . $exitCode . ($stderrOutput !== '' ? ': ' . $stderrOutput : ''), $archivePath, $alertHelper));
}

clearstatcache(true, $archivePath);
if (!is_file($archivePath) || filesize($archivePath) <= 0) {
    exit(failBackup('Backup file is missing or empty: ' . $archivePath, $archivePath, $alertHelper));
}

$deletedFiles = rotateBackups($backupDir, $keepCount);
$fileSize = (int) filesize($archivePath);

$logDir = $backendDir . '/logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0750, true);
}

$logFile = $logDir . '/backup.log';
$logLine = sprintf(
    '[%s] OK file=%s size=%d bytes%s',
    $now->format('Y-m-d H:i:s'),
    $fileName,
    $fileSize,
    PHP_EOL
);
@file_put_contents($logFile, $logLine, FILE_APPEND | LOCK_EX);

echo sprintf(
    '[BACKUP OK] file=%s size=%d bytes pruned=%d%s',
    $fileName,
    $fileSize,
    count($deletedFiles),
    PHP_EOL
);
exit(0);
