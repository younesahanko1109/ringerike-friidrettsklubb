<?php
ob_start();
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $medlem_id = $_POST['medlem_id'] ?? null;
    $medlemskapstype = $_POST['medlemskapstype'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $passord = $_POST['passord'] ?? null;
    $fodselstall = $_POST['fodselstall'] ?? null;
    $pris = $_POST['pris'] ?? null;
    $beskrivelse = $_POST['beskrivelse'] ?? null;

    try {
        if ($action == "add") {
            // 1️⃣ OPPRETT BRUKER I SUPABASE AUTH
            $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
            $supabaseKey = getenv('SUPABASE_ANON_KEY'); // Henter API-nøkkelen fra miljøvariabler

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

            if ($httpCode === 200 && isset($responseData['id'])) {
                $auth_user_id = $responseData['id']; // UUID fra Supabase Auth

                // 2️⃣ LEGG TIL BRUKER I `medlemmer`-TABELLEN
                $sql = "INSERT INTO Medlemmer (medlemskapstype, navn, epost, telefon, passord, fodselstall, pris, beskrivelse, auth_user_id) 
                        VALUES (:medlemskapstype, :navn, :epost, :telefon, :passord, :fodselstall, :pris, :beskrivelse, :auth_user_id)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':medlemskapstype' => $medlemskapstype,
                    ':navn' => $navn,
                    ':epost' => $epost,
                    ':telefon' => $telefon,
                    ':passord' => $passord,  // Ingen hashing
                    ':fodselstall' => $fodselstall,
                    ':pris' => $pris,
                    ':beskrivelse' => $beskrivelse,
                    ':auth_user_id' => $auth_user_id
                ]);

                echo "Medlem lagt til og knyttet til Supabase Auth!";
            } else {
                echo "Feil: Kunne ikke opprette bruker i Supabase Auth. ";
                if (isset($responseData['message'])) {
                    echo "Melding fra Supabase: " . $responseData['message'];
                }
            }
        } elseif ($action == "update" && $medlem_id) {
            // Oppdater eksisterende medlem
            $sql = "UPDATE Medlemmer 
                    SET medlemskapstype = :medlemskapstype, navn = :navn, epost = :epost, telefon = :telefon, passord = :passord,
                        fodselstall = :fodselstall, pris = :pris, beskrivelse = :beskrivelse 
                    WHERE medlem_id = :medlem_id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':passord' => $passord, // Ingen hashing
                ':fodselstall' => $fodselstall,           
                ':pris' => $pris,
                ':beskrivelse' => $beskrivelse,
                ':medlem_id' => $medlem_id
            ]);
        } elseif ($action == "delete" && $medlem_id) {
            // Slett medlem fra Medlemmer og Auth Users
            $sql = "DELETE FROM Medlemmer WHERE medlem_id = :medlem_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':medlem_id' => $medlem_id]);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
    }

    ob_end_clean();
    header("Location: manage_members.php");
    exit();
}
?>
