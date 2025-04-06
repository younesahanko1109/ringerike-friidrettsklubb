<?php
ob_start();
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'] ?? '';
    
    // Kun "sok" skal være tillatt her
    if ($action !== "sok") {
        header("Location: ../Frontend/member_soknad.php");
        exit();
    }

    // Hent data fra skjema
    $gruppe_id = $_POST['gruppe_id'] ?? null;
    $medlemskapstype = $_POST['medlemskapstype'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $passord = $_POST['passord'] ?? null;
    $fodselstall = $_POST['fodselstall'] ?? null;

    try {
        // 1️⃣ Opprett bruker i Supabase Auth
        $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
        $supabaseKey = getenv('SUPABASE_ANON_KEY'); // Må være satt i Render-miljøet

        $authData = [
            "email" => $epost,
            "password" => $passord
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

        if ($httpCode === 200 || $httpCode === 201) {
            $auth_user_id = $responseData['user']['id'] ?? null;

            if (!$auth_user_id) {
                die("Feil: Mangler bruker-ID fra Supabase.");
            }

            // 2️⃣ Legg til bruker i databasen
            $sql = "INSERT INTO Medlemmer 
                    (gruppe_id, medlemskapstype, navn, epost, telefon, passord, fodselstall, auth_user_id, status)
                    VALUES (:gruppe_id, :medlemskapstype, :navn, :epost, :telefon, :passord, :fodselstall, :auth_user_id, :status)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':gruppe_id' => $gruppe_id ?: null,
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':passord' => password_hash($passord, PASSWORD_DEFAULT),
                ':fodselstall' => $fodselstall,
                ':auth_user_id' => $auth_user_id,
                ':status' => 'ventende'
            ]);

            ob_end_clean();
            header("Location: ../Frontend/bekreftelse.php");
            exit();
        } else {
            echo "❌ Feil ved registrering i Supabase Auth. HTTP-kode: $httpCode<br>";
            echo "<pre>" . json_encode($responseData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
        }
    } catch (Exception $e) {
        error_log("Feil i process_soknad.php: " . $e->getMessage());
        echo "❌ Intern feil. Vennligst prøv igjen senere.";
    }
}
?>
