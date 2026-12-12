<?php
// Database detaljer fra Supabase

$host = 'aws-0-eu-north-1.pooler.supabase.com';
$port = '5432';
$dbname = 'postgres'; // Bytt til din egen database hvis du har laget en annen
$user = 'postgres.uzaeqjubbrgyenxpjsit';
$password = getenv('DB_PASSWORD');
if ($password === false || $password === '') {
    http_response_code(500);
    exit('Databasetilkobling utilgjengelig.');
}

try {
    // Opprett PDO-tilkobling
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password);

    // Sett PDO-attributter for feilhåndtering
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


} catch (PDOException $e) {
    http_response_code(500);
    exit('Databasetilkobling utilgjengelig.');
}
?>
