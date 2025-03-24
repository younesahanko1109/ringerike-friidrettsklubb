<?php
ob_start(); // Start output buffering
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $admin_id = $_POST['admin_id'] ?? null;
    $brukernavn = $_POST['brukernavn'] ?? null;
    $passord = $_POST['passord'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $rolle = $_POST['rolle'] ?? null;

    try {
        if ($action == "add") {
            // 1️⃣ OPPRETT ADMIN I SUPABASE AUTH
            $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
            $supabaseKey = getenv('SUPABASE_ANON_KEY'); // Hent riktig nøkkel fra miljøvariabler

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

                // 2️⃣ LEGG TIL ADMIN I `administratorer`-TABELLEN
                $sql = "INSERT INTO administratorer (brukernavn, passord, epost, rolle)
                        VALUES (:brukernavn, :passord, :epost, :rolle)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':brukernavn' => $brukernavn,
                    ':passord' => password_hash($passord, PASSWORD_DEFAULT),
                    ':epost' => $epost,
                    ':rolle' => $rolle
                ]);

                echo "Administrator lagt til og knyttet til Supabase Auth!";
            } else {
                echo "Feil: Kunne ikke opprette bruker i Supabase Auth. ";
                if (isset($responseData['message'])) {
                    echo "Melding fra Supabase: " . $responseData['message'];
                }
                exit();
            }

        } elseif ($action == "update" && $admin_id) {
            // Oppdater admin
            $sql = "UPDATE administratorer 
                    SET brukernavn = :brukernavn, 
                        passord = :passord, 
                        epost = :epost, 
                        rolle = :rolle
                    WHERE admin_id = :admin_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':brukernavn' => $brukernavn,
                ':passord' => password_hash($passord, PASSWORD_DEFAULT),
                ':epost' => $epost,
                ':rolle' => $rolle,
                ':admin_id' => $admin_id
            ]);
            echo "Administrator oppdatert!";
        } elseif ($action == "delete" && $admin_id) {
            $sql = "DELETE FROM administratorer WHERE admin_id = :admin_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':admin_id' => $admin_id]);
            echo "Administrator slettet!";
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        echo "En feil oppstod: " . $e->getMessage();
    }

    ob_end_clean(); // Tøm output buffer før omdirigering
    header("Location: manage_admin.php");
    exit();
}
?>
