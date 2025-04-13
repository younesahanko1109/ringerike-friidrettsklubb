<?php
ob_start(); // Start output buffering
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $trener_id = $_POST['trener_id'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $spesialitet = $_POST['spesialitet'] ?? null;
    $erfaring = $_POST['erfaring'] ?? null;
    $passord = $_POST['passord'] ?? null;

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
            $curlError = curl_error($ch);
            curl_close($ch);

            $responseData = json_decode($response, true);

            // DEBUG INFO
            if ($curlError) {
                echo "❌ cURL-feil ved Supabase-kall: $curlError";
                ob_end_flush(); exit();
            }

            if (!$responseData) {
                echo "❌ Kunne ikke tolke JSON-respons fra Supabase: $response";
                ob_end_flush(); exit();
            }

            if ($httpCode !== 200) {
                echo "❌ Feil ved oppretting av Supabase-bruker. HTTP-kode: $httpCode<br>";
                echo "Respons fra Supabase: <pre>" . print_r($responseData, true) . "</pre>";
                ob_end_flush(); exit();
            }

            if (!isset($responseData['id'])) {
                echo "❌ auth_user_id ikke funnet i responsen: <pre>" . print_r($responseData, true) . "</pre>";
                ob_end_flush(); exit();
            }

            $auth_user_id = $responseData['id'];

            // 2. Legg til trener i databasen
            $sql = "INSERT INTO Trenere (navn, epost, telefon, spesialitet, erfaring, passord, auth_user_id) 
                    VALUES (:navn, :epost, :telefon, :spesialitet, :erfaring, :passord, :auth_user_id)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':spesialitet' => $spesialitet,
                ':erfaring' => $erfaring,
                ':passord' => password_hash($passord, PASSWORD_DEFAULT),
                ':auth_user_id' => $auth_user_id
            ]);

        } elseif ($action == "update" && $trener_id) {
            $sql = "UPDATE Trenere 
                    SET navn = :navn, epost = :epost, telefon = :telefon, spesialitet = :spesialitet, erfaring = :erfaring, passord = :passord 
                    WHERE trener_id = :trener_id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':spesialitet' => $spesialitet,
                ':erfaring' => $erfaring,
                ':passord' => password_hash($passord, PASSWORD_DEFAULT),
                ':trener_id' => $trener_id
            ]);

        } elseif ($action == "delete" && $trener_id) {
            // 1. Hent auth_user_id før sletting
            $get_sql = "SELECT auth_user_id FROM Trenere WHERE trener_id = :trener_id";
            $get_stmt = $pdo->prepare($get_sql);
            $get_stmt->execute([':trener_id' => $trener_id]);
            $auth_user = $get_stmt->fetch(PDO::FETCH_ASSOC);

            if ($auth_user && isset($auth_user['auth_user_id'])) {
                $auth_user_id = $auth_user['auth_user_id'];
                $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
                $supabaseServiceKey = getenv('SUPABASE_SERVICE_ROLE_KEY');

                if (!$supabaseServiceKey) {
                    echo "❌ SUPABASE_SERVICE_ROLE_KEY mangler!";
                    ob_end_flush(); exit();
                }

                $headers = [
                    "Content-Type: application/json",
                    "apikey: $supabaseServiceKey",
                    "Authorization: Bearer $supabaseServiceKey"
                ];

                $ch = curl_init("$supabaseUrl/auth/v1/admin/users/$auth_user_id");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlError = curl_error($ch);
                curl_close($ch);

                if ($curlError) {
                    echo "❌ cURL-feil under sletting: $curlError";
                    ob_end_flush(); exit();
                }

                if ($httpCode !== 204) {
                    echo "❌ Supabase AUTH-bruker ble IKKE slettet. HTTP-kode: $httpCode<br>";
                    echo "Respons: <pre>$response</pre>";
                    ob_end_flush(); exit();
                }
            }

            // 2. Slett trener fra databasen
            $sql = "DELETE FROM Trenere WHERE trener_id = :trener_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':trener_id' => $trener_id]);
        }

    } catch (Exception $e) {
        error_log("🛑 Database error (trener): " . $e->getMessage());
        echo "En feil oppstod: " . $e->getMessage();
        ob_end_flush(); exit();
    }

    ob_end_clean(); // Tøm output buffer før omdirigering
    header("Location: manage_trenere.php");
    exit();
}
?>
