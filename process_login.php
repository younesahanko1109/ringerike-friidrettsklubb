<?php
// Tilkobling til databasen
$host = 'aws-0-eu-north-1.pooler.supabase.com';
$port = '5432';
$dbname = 'postgres';
$user = 'postgres.uzaeqjubbrgyenxpjsit';
$password = 'Bacheloroppg3USN!';

try {
    $dsn = "postgres:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    // Testmelding for debugging (fjern i produksjon)
    echo "Tilkoblingen til databasen var vellykket!";
} catch (PDOException $e) {
    die("Feil ved tilkobling: " . $e->getMessage());
}

// Motta data fra skjemaet
$brukernavn = $_POST['email_or_username'];
$passord = $_POST['password'];

// Sjekk om brukernavnet finnes i administratorer-tabellen
$stmt = $pdo->prepare("SELECT * FROM administratorer WHERE brukernavn = :brukernavn");
$stmt->bindParam(':brukernavn', $brukernavn);
$stmt->execute();
$admin = $stmt->fetch();

if ($admin) {
    // Sjekk om passordet matcher (uten kryptering)
    if ($passord === $admin['passord']) {
        // Innlogging vellykket
        header("Location: start_side.php");
        exit;
    } else {
        // Feil passord
        echo "<script>
            alert('Feil brukernavn eller passord.');
            window.location.href = 'login.php';
        </script>";
        exit;
    }
} else {
    // Brukernavn ikke funnet
    echo "<script>
        alert('Feil brukernavn eller passord.');
        window.location.href = 'login.php';
    </script>";
    exit;
}
?>
