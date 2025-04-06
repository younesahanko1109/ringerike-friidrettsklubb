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
    $status = $_POST['status'] ?? 'ventende'; // fallback hvis ikke valgt

    try {
        if ($action === "add") {
            // 1️⃣ OPPRETT BRUKER I SUPABASE AUTH
            $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
            $supabaseKey = getenv('SUPABASE_ANON_KEY');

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

            if ($response === false) {
                echo "❌ cURL-feil: " . curl_error($ch);
                curl_close($ch);
                exit();
            }

            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $responseData = json_decode($response, true);

            // Debugging (kan fjernes når det fungerer)
            // file_put_contents("debug_log.txt", "HTTP $httpCode\n" . print_r($responseData, true), FILE_APPEND);

            if ($httpCode === 200 && isset($responseData['user']['id'])) {
                $auth_user_id = $responseData['user']['id'];

                // 2️⃣ LEGG TIL I `Medlemmer`-TABELLEN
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
                    ':status' => $status
                ]);

                header("Location: bekreftelse.php");
                exit();
            } else {
                echo "❌ Feil ved registrering i Supabase Auth. HTTP-kode: $httpCode<br>";
                echo "<pre>" . json_encode($responseData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
                exit();
            }
        }

        // Du trenger ikke update/slett her for søknadsfunksjonen
    } catch (Exception $e) {
        echo "Feil: " . $e->getMessage();
    }

    ob_end_clean();
}
?>
