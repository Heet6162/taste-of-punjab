<?php
/**
 * One-time CLI database initializer for containerized deployments.
 * Runs only when AUTO_IMPORT_SQL=true and the `categories` table is missing.
 */
if (PHP_SAPI !== 'cli') {
    exit(1);
}

function env_first($keys, $default = '') {
    foreach ($keys as $k) {
        $v = getenv($k);
        if ($v !== false && $v !== '') {
            return $v;
        }
    }
    return $default;
}

$host = env_first(array('DB_HOST', 'MYSQLHOST'), '127.0.0.1');
$port = (int) env_first(array('DB_PORT', 'MYSQLPORT'), '3306');
$user = env_first(array('DB_USER', 'MYSQLUSER'), 'root');
$pass = env_first(array('DB_PASS', 'MYSQLPASSWORD'), '');
$name = env_first(array('DB_NAME', 'MYSQLDATABASE'), 'taste_of_punjab');

$url = env_first(array('MYSQL_URL', 'DATABASE_URL'), '');
if ($url !== '' && env_first(array('DB_HOST', 'MYSQLHOST'), '') === '') {
    $parsed = parse_url($url);
    if (is_array($parsed)) {
        if (!empty($parsed['host'])) $host = $parsed['host'];
        if (!empty($parsed['port'])) $port = (int) $parsed['port'];
        if (isset($parsed['user'])) $user = rawurldecode($parsed['user']);
        if (isset($parsed['pass'])) $pass = rawurldecode($parsed['pass']);
        if (!empty($parsed['path'])) $name = ltrim($parsed['path'], '/');
    }
}

$conn = null;
for ($i = 0; $i < 10; $i++) {
    $conn = @mysqli_connect($host, $user, $pass, $name, $port);
    if ($conn) {
        break;
    }
    sleep(2);
}

if (!$conn) {
    fwrite(STDERR, "init_db: could not connect to MySQL: " . mysqli_connect_error() . "\n");
    exit(1);
}

$safe_db = mysqli_real_escape_string($conn, $name);
$check = mysqli_query($conn, "SELECT 1 FROM information_schema.tables WHERE table_schema = '{$safe_db}' AND table_name = 'categories' LIMIT 1");
if ($check && mysqli_num_rows($check) > 0) {
    echo "init_db: schema already initialized.\n";
    exit(0);
}

$sql_file = '/var/www/html/database/taste_of_punjab.sql';
if (!file_exists($sql_file)) {
    fwrite(STDERR, "init_db: SQL file not found at {$sql_file}\n");
    exit(1);
}

$sql = file_get_contents($sql_file);
$sql = preg_replace('/^\s*CREATE\s+DATABASE\s+.*?;\s*$/mi', '', $sql);
$sql = preg_replace('/^\s*USE\s+.*?;\s*$/mi', '', $sql);

if (!mysqli_multi_query($conn, $sql)) {
    fwrite(STDERR, "init_db: import failed: " . mysqli_error($conn) . "\n");
    exit(1);
}

do {
    if ($res = mysqli_store_result($conn)) {
        mysqli_free_result($res);
    }
    if (mysqli_errno($conn)) {
        fwrite(STDERR, "init_db: statement error: " . mysqli_error($conn) . "\n");
        exit(1);
    }
} while (mysqli_more_results($conn) && mysqli_next_result($conn));

echo "init_db: database imported successfully.\n";
