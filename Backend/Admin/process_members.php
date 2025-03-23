<?php
ob_start();
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $medlem_id = $_POST['medlem_id'] ?? null;
    $gruppe_id = $_POST['gruppe_id'] ?? null;
    $medlemskapstype = $_POST['medlemskapstype'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $passord = $_POST['passord'] ?? null;
    $fodselstall = $_POST['fodselstall'] ?? null;

    try {
 if ($action == "add") {
    // 1️⃣ OPPRETT BRUKER I SUPABASE AUTH
    $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
    $supabaseKey = getenv('SUPABASE_ANON_KEY');

    $authData = [
        "email" => $epost,
        "password" => $passord // sendes i klartekst
    ];

    $headers = [
        "Content-Type: application/json",
        "apikey: $supabaseKey",
        "Authorization: Bearer $supabaseKey"
    ];

    $ch = curl_init("$supabaseUrl/auth/v1/signup");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($authData));

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $responseData = json_decode($response, true);

    if ($httpCode === 200 && isset($responseData['id'])) {
        $auth_user_id = $responseData['id'];
        $hashed_password = password_hash($passord, PASSWORD_DEFAULT); // 🔒

        $sql = "INSERT INTO Medlemmer (gruppe_id, medlemskapstype, navn, epost, telefon, passord, fodselstall) 
                VALUES (:gruppe_id, :medlemskapstype, :navn, :epost, :telefon, :passord, :fodselstall)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':gruppe_id' => $gruppe_id ?: null,
            ':medlemskapstype' => $medlemskapstype,
            ':navn' => $navn,
            ':epost' => $epost,
            ':telefon' => $telefon,
            ':passord' => $hashed_password, // lagres som hash
            ':fodselstall' => $fodselstall
        ]);

    } else {
        echo "Feil ved opprettelse i Supabase Auth.";
        if (isset($responseData['message'])) {
            echo " Melding: " . $responseData['message'];
        }
        exit();
    }
}
?>
