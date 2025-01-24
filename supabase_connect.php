<?php
// Database detaljer fra Supabase

$host = 'aws-0-eu-north-1.pooler.supabase.com';
$port = '5432';
$dbname = 'postgres'; // Bytt til din egen database hvis du har laget en annen
$user = 'postgres.uzaeqjubbrgyenxpjsit';
$password = 'Bacheloroppg3USN!'; // Sett inn ditt Supabase-passord

try {
    // Opprett PDO-tilkobling
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password);

    // Sett PDO-attributter for feilhåndtering
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fjern denne linjen for å unngå output før header
    // echo "Tilkobling vellykket!"; 
} catch (PDOException $e) {
    die("Tilkobling feilet: " . $e->getMessage());
}
?>