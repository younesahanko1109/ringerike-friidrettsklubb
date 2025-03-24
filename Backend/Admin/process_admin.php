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
            // 1. Opprett bruker i Supabase Auth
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
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $responseData = json_decode($response, true);

            if ($httpCode === 200 && isset($responseData['id'])) {
                $auth_user_id = $responseData['id'];

                // 2. Legg til admin i egen tabell med auth_user_id
                $sql = "INSERT INTO administratorer (brukernavn, passord, epost, rolle, auth_user_id)
                        VALUES (:brukernavn, :passord, :epost, :rolle, :auth_user_id)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':brukernavn' => $brukernavn,
                    ':passord' => password_hash($passord, PASSWORD_DEFAULT),
                    ':epost' => $epost,
                    ':rolle' => $rolle,
                    ':auth_user_id' => $auth_user_id
                ]);

                echo "Administrator lagt til!";
            } else {
                echo "Feil ved oppretting av bruker i Supabase Auth.";
            }

        } elseif ($action == "update" && $admin_id) {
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
            // 1. Hent auth_user_id før sletting
            $get_sql = "SELECT auth_user_id FROM administratorer WHERE admin_id = :admin_id";
            $get_stmt = $pdo->prepare($get_sql);
            $get_stmt->execute([':admin_id' => $admin_id]);
            $auth_user = $get_stmt->fetch(PDO::FETCH_ASSOC);

            // 2. Slett fra Supabase Auth
            if ($auth_user && isset($auth_user['auth_user_id'])) {
                $auth_user_id = $auth_user['auth_user_id'];
                $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
                $supabaseServiceKey = getenv('SUPABASE_SERVICE_ROLE_KEY');

                $headers = [
                    "Content-Type: application/json",
                    "apikey: $supabaseServiceKey",
                    "Authorization: Bearer $supabaseServiceKey"
                ];

                $ch = curl_init("$supabaseUrl/auth/v1/admin/users/$auth_user_id");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");

                curl_exec($ch);
                curl_close($ch);
            }

            // 3. Slett fra administratorer-tabellen
            $sql = "DELETE FROM administratorer WHERE admin_id = :admin_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':admin_id' => $admin_id]);
            echo "Administrator slettet!";
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        echo "En feil oppstod: " . $e->getMessage();
    }

    ob_end_clean();
    header("Location: manage_admin.php");
    exit();
}
?>
