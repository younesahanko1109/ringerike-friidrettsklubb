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
    echo "❌ Ingen token funnet i URL.";
    exit();
}

// 1️⃣ VALIDER TOKENET MOT SUPABASE
$supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
$supabaseKey = getenv('SUPABASE_ANON_KEY');

$headers = [
    "Content-Type: application/json",
    "apikey: $supabaseKey",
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

// Debugging: Skriv ut hva Supabase svarer
echo "<pre>";
print_r($responseData);
echo "</pre>";

// 2️⃣ SJEKK OM TOKEN ER GYLDIG
if ($httpCode !== 200 || !isset($responseData['email'])) {
    echo "❌ Ugyldig eller utløpt lenke.";
    exit();
}

// Hent e-post fra tokenet
$email = $responseData['email'];

// 3️⃣ VIS SKJEMA HVIS TOKEN ER GYLDIG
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
