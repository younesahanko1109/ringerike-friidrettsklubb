<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Tilbakestill Passord</title>
    <script>
        // Hent token fra URL-hashen (#access_token=XYZ) og legg det i ?access_token=XYZ
        if (window.location.hash) {
            const params = new URLSearchParams(window.location.hash.substring(1)); // Fjern #
            const accessToken = params.get("access_token");
            if (accessToken) {
                window.location.href = window.location.pathname + "?access_token=" + accessToken;
            }
        }
    </script>
</head>
<body>
<?php
require 'supabase_connect.php'; // Koble til databasen

// Hent token fra URL-en
$access_token = $_GET['access_token'] ?? null;

if (!$access_token) {
    echo "Ingen token funnet i URL.";
    exit();
}

// 1️⃣ VALIDER TOKENET MOT SUPABASE
$supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
$supabaseKey = getenv('SUPABASE_ANON_KEY');

$headers = [
    "Content-Type: application/json",
    "apikey" => $supabaseKey,
    "Authorization: Bearer $access_token" // Brukerens token fra URL
];

$ch = curl_init("$supabaseUrl/auth/v1/user");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$responseData = json_decode($response, true);

// SJEKK OM TOKEN ER GYLDIG
if ($httpCode !== 200 || !isset($responseData['email'])) {
    echo "Ugyldig eller utløpt lenke.";
    exit();
}

// Hent e-post fra tokenet
$email = $responseData['email'];

// Hvis skjemaet blir sendt inn:
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['new_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($new_password) || empty($confirm_password)) {
        echo "Vennligst fyll inn alle feltene.";
        exit();
    }

    if ($new_password !== $confirm_password) {
        echo "Passordene samsvarer ikke.";
        exit();
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    // 1. Prøv å oppdatere i Medlemmer-tabellen
    $update_sql = "UPDATE Medlemmer SET passord = :new_password WHERE epost = :email";
    $update_stmt = $pdo->prepare($update_sql);
    $update_stmt->execute([
        ':new_password' => $hashed_password,
        ':email' => $email
    ]);

    if ($update_stmt->rowCount() > 0) {
        echo "Passordet ditt er oppdatert for medlem! <a href='login.php'>Gå til innlogging</a>";
        exit();
    }

    // 2. Prøv å oppdatere i Administratorer-tabellen
    $update_admin_sql = "UPDATE administratorer SET passord = :new_password WHERE epost = :email";
    $update_admin_stmt = $pdo->prepare($update_admin_sql);
    $update_admin_stmt->execute([
        ':new_password' => $hashed_password,
        ':email' => $email
    ]);

    if ($update_admin_stmt->rowCount() > 0) {
        echo "Passordet ditt er oppdatert for administrator! <a href='login.php'>Gå til innlogging</a>";
        exit();
    }

    // 3. Prøv å oppdatere i Trenere-tabellen
    $update_trener_sql = "UPDATE Trenere SET passord = :new_password WHERE epost = :email";
    $update_trener_stmt = $pdo->prepare($update_trener_sql);
    $update_trener_stmt->execute([
        ':new_password' => $hashed_password,
        ':email' => $email
    ]);

    if ($update_trener_stmt->rowCount() > 0) {
        echo "Passordet ditt er oppdatert for trener! <a href='login.php'>Gå til innlogging</a>";
        exit();
    }

    // Fant ingen bruker
    echo "Fant ingen bruker med denne e-posten i systemet.";
    exit();
}
?>
    <h2>Tilbakestill Passord</h2>
    <form action="reset_password.php?access_token=<?php echo htmlspecialchars($access_token); ?>" method="POST">
        <label for="new_password">Nytt passord:</label>
        <input type="password" name="new_password" required>

        <label for="confirm_password">Bekreft nytt passord:</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Oppdater passord</button>
    </form>
</body>
</html>
