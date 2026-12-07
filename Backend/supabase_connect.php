<?php
// Keep connection configuration on the server, outside source control.
$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$dbname = getenv('DB_NAME');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$port = ($port === false || $port === '') ? '5432' : $port;

try {
    foreach ([$host, $dbname, $user, $password] as $value) {
        if ($value === false || $value === '') {
            throw new RuntimeException('Required database configuration is missing.');
        }
    }
    if (!ctype_digit($port) || (int) $port < 1 || (int) $port > 65535) {
        throw new RuntimeException('Invalid database port.');
    }

    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (RuntimeException $e) {
    // Never include credentials or raw database errors in the HTTP response.
    error_log('Database connection or configuration failed.');
    http_response_code(500);
    echo 'Database connection unavailable.';
    exit(1);
}
