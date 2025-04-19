<?php
session_start(); // Start session for å kunne sende feilmeldinger via $_SESSION
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //Hent innsendte verdier
    $action = $_POST['action'];
    $trener_id = $_POST['trener_id'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $spesialitet = $_POST['spesialitet'] ?? null;
    $erfaring = $_POST['erfaring'] ?? null;
    $passord = $_POST['passord'] ?? null;
    $bildet_trener = null;

    // Opplasting av bilde hvis det er sendt inn
    if (isset($_FILES['bilde']) && $_FILES['bilde']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['bilde']['tmp_name'];
        $original_name = basename($_FILES['bilde']['name']);
        $sanitized_name = preg_replace('/[^a-zA-Z0-9_\.\-]/', '_', $original_name);
        $new_name = uniqid() . '_' . $sanitized_name;

        $file_data = file_get_contents($tmp_name);

        $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
        $supabaseKey = getenv('SUPABASE_SERVICE_ROLE_KEY');
        $upload_url = "$supabaseUrl/storage/v1/object/trenerbilder/$new_name?upload=1";

        $ch = curl_init($upload_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $file_data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $supabaseKey",
            "apikey: $supabaseKey",
            "Content-Type: application/octet-stream",
            "Content-Length: " . strlen($file_data),
            "x-upsert: true"
        ]);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status === 200 || $status === 201) {
            $bildet_trener = "$supabaseUrl/storage/v1/object/public/trenerbilder/$new_name";
        } else {
            $_SESSION['error'] = "Opplasting av bilde feilet. HTTP-status: $status";
            header("Location: manage_trenere.php");
            exit();
        }
    }

    try {
        if ($action == "add") {
            // Opprett bruker i Supabase Auth
            $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
            $supabaseKey = getenv('SUPABASE_ANON_KEY');

            $authData = [
                "email" => $epost,
                "password" => $passord
            ];

            $headers = [
                "Content-Type: application/json",
                "apikey" => $supabaseKey,
                "Authorization" => "Bearer $supabaseKey"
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

            if ($curlError) {
                $_SESSION['error'] = "cURL-feil ved Supabase-kall: $curlError";
                header("Location: manage_trenere.php");
                exit();
            }

            if (!$responseData) {
                $_SESSION['error'] = "Kunne ikke tolke JSON-respons fra Supabase: $response";
                header("Location: manage_trenere.php");
                exit();
            }

            if ($httpCode !== 200 || !isset($responseData['id'])) {
                $_SESSION['error'] = "Feil ved oppretting av Supabase-bruker. HTTP-kode: $httpCode\nRespons: " . print_r($responseData, true);
                header("Location: manage_trenere.php");
                exit();
            }

            $auth_user_id = $responseData['id'];

            $sql = "INSERT INTO Trenere (navn, epost, telefon, spesialitet, erfaring, passord, auth_user_id, bildet_trener) 
                    VALUES (:navn, :epost, :telefon, :spesialitet, :erfaring, :passord, :auth_user_id, :bildet_trener)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':spesialitet' => $spesialitet,
                ':erfaring' => $erfaring,
                ':passord' => password_hash($passord, PASSWORD_DEFAULT),
                ':auth_user_id' => $auth_user_id,
                ':bildet_trener' => $bildet_trener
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
                ':passord' => $passord,
                ':trener_id' => $trener_id
            ]);

        } elseif ($action == "delete" && $trener_id) {
            $get_sql = "SELECT auth_user_id FROM Trenere WHERE trener_id = :trener_id";
            $get_stmt = $pdo->prepare($get_sql);
            $get_stmt->execute([':trener_id' => $trener_id]);
            $auth_user = $get_stmt->fetch(PDO::FETCH_ASSOC);

            if ($auth_user && isset($auth_user['auth_user_id'])) {
                $auth_user_id = $auth_user['auth_user_id'];
                $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
                $supabaseServiceKey = getenv('SUPABASE_SERVICE_ROLE_KEY');

                if (!$supabaseServiceKey) {
                    $_SESSION['error'] = "SUPABASE_SERVICE_ROLE_KEY mangler!";
                    header("Location: manage_trenere.php");
                    exit();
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
                curl_exec($ch);
                curl_close($ch);
            }

            $sql = "DELETE FROM Trenere WHERE trener_id = :trener_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':trener_id' => $trener_id]);
        }

    } catch (Exception $e) {
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_trenere.php");
        exit();
    }

    header("Location: manage_trenere.php");
    exit();
}
?>
