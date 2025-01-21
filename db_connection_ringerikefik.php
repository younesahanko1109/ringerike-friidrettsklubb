<?php
// Databasekonfigurasjon
$host = "localhost"; // MySQL-serveren i XAMPP
$dbname = "ringerikefik"; // Navn på databasen du opprettet
$user = "root"; // Standardbruker i XAMPP
$password = ""; // Standardpassord (tomt som standard i XAMPP)

try {
    // Opprett tilkobling med PDO
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password);

    // Sett PDO til å kaste unntak ved feil
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Tilkobling til databasen er vellykket!";
} catch (PDOException $e) {
    echo "Feil ved tilkobling til databasen: " . $e->getMessage();
    die();
}
?>
