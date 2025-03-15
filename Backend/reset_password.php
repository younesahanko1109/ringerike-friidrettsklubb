<?php
require 'supabase_connect.php'; // Sørg for at denne kobler til databasen din

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $token = $_GET['token'] ?? ''; // Hent token fra URL-en

    if (empty($new_password) || empty($confirm_password)) {
        echo "Vennligst fyll inn alle feltene.";
        exit();
    }

    if ($new_password !== $confirm_password) {
        echo "Passordene samsvarer ikke.";
        exit();
    }

    // 1️⃣ VALIDER TOKENET MOT SUPABASE
    $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
    $supabaseKey = getenv('SUPABASE_ANON_KEY');

    $headers = [
        "Content-Type: application/json",
        "apikey: $supabaseKey",
        "Authorization: Bearer $supabaseKey"
    ];

    $ch = curl_init("$supabaseUrl/auth/v1/user");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($headers, ["Authorization: Bearer $token"]));
    curl_setopt($ch, CURLOPT_HTTPGET, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $responseData = json_decode($response, true);

    if ($httpCode !== 200 || !isset($responseData['email'])) {
        echo "Ugyldig eller utløpt lenke.";
        exit();
    }

    $email = $responseData['email']; // Hent e-post fra tokenet

    // 2️⃣ OPPDATER PASSORD I MEDLEMMER-TABELLEN
    $sql = "UPDATE Medlemmer SET passord = :new_password WHERE epost = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':new_password' => $new_password, // Merk: Ingen hashing enda
        ':email' => $email
    ]);

    echo "Passordet ditt er oppdatert! Gå til <a href='login.php'>innlogging</a>.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Tilbakestill Passord</title>
</head>
<body>
    <h2>Tilbakestill Passord</h2>
    <form action="reset_password.php?token=<?php echo $_GET['token'] ?? ''; ?>" method="POST">
        <label for="new_password">Nytt passord:</label>
        <input type="password" name="new_password" required>

        <label for="confirm_password">Bekreft nytt passord:</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Oppdater passord</button>
    </form>
</body>
</html>
