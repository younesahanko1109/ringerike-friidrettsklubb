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

                // 2️⃣ LEGG TIL BRUKER I `Medlemmer`-TABELLEN
                $sql = "INSERT INTO Medlemmer (gruppe_id, medlemskapstype, navn, epost, telefon, passord, fodselstall, auth_user_id) 
                        VALUES (:gruppe_id, :medlemskapstype, :navn, :epost, :telefon, :passord, :fodselstall, :auth_user_id)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':gruppe_id' => $gruppe_id ?: null,  // Tillat NULL-verdier om ingen gruppe er valgt
                    ':medlemskapstype' => $medlemskapstype,
                    ':navn' => $navn,
                    ':epost' => $epost,
                    ':telefon' => $telefon,
                    ':passord' => $passord, // Ingen hashing
                    ':fodselstall' => $fodselstall,
                    ':auth_user_id' => $auth_user_id
                ]);

            } else {
                echo "Feil: Kunne ikke opprette bruker i Supabase Auth. ";
                if (isset($responseData['message'])) {
                    echo "Melding fra Supabase: " . $responseData['message'];
                }
                exit();
            }

        } elseif ($action == "update" && $medlem_id) {
            // Oppdater medlem i databasen
            $sql = "UPDATE Medlemmer 
                    SET gruppe_id = :gruppe_id, medlemskapstype = :medlemskapstype, navn = :navn, epost = :epost, telefon = :telefon, passord = :passord,
                        fodselstall = :fodselstall 
                    WHERE medlem_id = :medlem_id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':gruppe_id' => $gruppe_id ?: null,
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':passord' => $passord, // Ingen hashing
                ':fodselstall' => $fodselstall,
                ':medlem_id' => $medlem_id
            ]);

        } elseif ($action == "delete" && $medlem_id) {
            // Hent auth_user_id før sletting
            $sql = "SELECT auth_user_id FROM Medlemmer WHERE medlem_id = :medlem_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':medlem_id' => $medlem_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $auth_user_id = $user['auth_user_id'];

                // 1️⃣ Slett brukeren fra Supabase Auth
                $ch = curl_init("$supabaseUrl/auth/v1/admin/users/$auth_user_id");
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                curl_exec($ch);
                curl_close($ch);

                // 2️⃣ Slett brukeren fra Medlemmer-tabellen
                $sql = "DELETE FROM Medlemmer WHERE medlem_id = :medlem_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':medlem_id' => $medlem_id]);
            }
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
    }

    ob_end_clean();
    header("Location: manage_members.php");
    exit();
}
?>
