<?php
$host = 'aws-0-eu-north-1.pooler.supabase.com';
$port = '5432';
$dbname = 'postgres';
$user = 'postgres.uzaeqjubbrgyenxpjsit';
$password = 'Bacheloroppg3USN!';

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Kommenter ut eller fjern echo for å unngå output før header
    // echo "Tilkobling vellykket!"; 
} catch (PDOException $e) {
    die("Tilkobling feilet: " . $e->getMessage());
}
?>