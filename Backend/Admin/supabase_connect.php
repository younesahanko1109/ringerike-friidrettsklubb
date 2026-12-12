<?php
try {
    $host = 'aws-0-eu-north-1.pooler.supabase.com';
    $port = '5432';
    $dbname = 'postgres';
    $user = 'postgres.uzaeqjubbrgyenxpjsit';
    $password = getenv('DB_PASSWORD');
    if ($password === false || $password === '') {
        http_response_code(500);
        exit('Databasetilkobling utilgjengelig.');
    }

    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Databasetilkobling utilgjengelig.');
}
?>
