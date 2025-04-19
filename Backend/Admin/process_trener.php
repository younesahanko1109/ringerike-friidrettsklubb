<?php
session_start(); // Start session for å kunne sende feilmeldinger via $_SESSION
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
    $bildet_trener = null;

    $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
    $supabaseKey = getenv('SUPABASE_SERVICE_ROLE_KEY');
	

    // Hent eksisterende bilde
    $eksisterende_bilde = null;
    if ($trener_id) {
        $stmt = $pdo->prepare("SELECT bildet_trener FROM Trenere WHERE trener_id = :trener_id");
        $stmt->execute([':trener_id' => $trener_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $eksisterende_bilde = $result['bildet_trener'] ?? null;
    }

    // Hvis handlingen er å slette kun bildet
    if ($action === "delete_image" && $trener_id && $eksisterende_bilde) {
        $path = parse_url($eksisterende_bilde, PHP_URL_PATH);
        $object_key = ltrim(str_replace("/storage/v1/object/public/", "", $path), "/");

        $ch = curl_init("$supabaseUrl/storage/v1/object/$object_key");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $supabaseKey",
            "apikey: $supabaseKey"
        ]);
        curl_exec($ch);
        curl_close($ch);

        // Nullstill bildet i databasen
        $stmt = $pdo->prepare("UPDATE Trenere SET bildet_trener = NULL WHERE trener_id = :trener_id");
        $stmt->execute([':trener_id' => $trener_id]);

        header("Location: manage_trenere.php");
        exit();
    }

    // Last opp nytt bilde hvis finnes
    if (isset($_FILES['bilde']) && $_FILES['bilde']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['bilde']['tmp_name'];
        $original_name = basename($_FILES['bilde']['name']);
        $sanitized_name = preg_replace('/[^a-zA-Z0-9_\.\-]/', '_', $original_name);
        $new_name = uniqid() . '_' . $sanitized_name;

        $file_data = file_get_contents($tmp_name);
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
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false || $status === 0) {
            $_SESSION['error'] = "cURL-feil: $error (status: $status)";
            header("Location: manage_trenere.php");
            exit();
        }

        if ($status === 200 || $status === 201) {
            $bildet_trener = "$supabaseUrl/storage/v1/object/public/trenerbilder/$new_name";
        } else {
            $_SESSION['error'] = "Opplasting feilet. Supabase svarte med statuskode $status og følgende: $response";
            header("Location: manage_trenere.php");
            exit();
        }
    }

    try {
        if ($action == "add") {
            // Opprett Supabase Auth-bruker
            $authData = [
                "email" => $epost,
                "password" => $passord
            ];

            $headers = [
                "Content-Type: application/json",
                "apikey: " . getenv('SUPABASE_ANON_KEY'),
                "Authorization: Bearer " . getenv('SUPABASE_ANON_KEY')
            ];

            $ch = curl_init("$supabaseUrl/auth/v1/signup");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($authData));
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $responseData = json_decode($response, true);
            curl_close($ch);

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
            $sql = "UPDATE Trenere SET navn = :navn, epost = :epost, telefon = :telefon, spesialitet = :spesialitet, erfaring = :erfaring, passord = :passord";
            $params = [
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':spesialitet' => $spesialitet,
                ':erfaring' => $erfaring,
                ':passord' => $passord,
                ':trener_id' => $trener_id
            ];

            if ($bildet_trener) {
                $sql .= ", bildet_trener = :bildet_trener";
                $params[':bildet_trener'] = $bildet_trener;
            }

            $sql .= " WHERE trener_id = :trener_id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

        } elseif ($action == "delete" && $trener_id) {
            // Slett bilde først hvis det finnes
            if ($eksisterende_bilde) {
                $path = parse_url($eksisterende_bilde, PHP_URL_PATH);
                $object_key = ltrim(str_replace("/storage/v1/object/public/", "", $path), "/");

                $ch = curl_init("$supabaseUrl/storage/v1/object/$object_key");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "Authorization: Bearer $supabaseKey",
                    "apikey: $supabaseKey"
                ]);
                curl_exec($ch);
                curl_close($ch);
            }

            $get_stmt = $pdo->prepare("SELECT auth_user_id FROM Trenere WHERE trener_id = :trener_id");
            $get_stmt->execute([':trener_id' => $trener_id]);
            $auth_user = $get_stmt->fetch(PDO::FETCH_ASSOC);

            if ($auth_user && isset($auth_user['auth_user_id'])) {
                $auth_user_id = $auth_user['auth_user_id'];
                $headers = [
                    "Content-Type: application/json",
                    "apikey: $supabaseKey",
                    "Authorization: Bearer $supabaseKey"
                ];
                $ch = curl_init("$supabaseUrl/auth/v1/admin/users/$auth_user_id");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
                curl_exec($ch);
                curl_close($ch);
            }

            $stmt = $pdo->prepare("DELETE FROM Trenere WHERE trener_id = :trener_id");
            $stmt->execute([':trener_id' => $trener_id]);
        }

        header("Location: manage_trenere.php");
        exit();
    } catch (Exception $e) {
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_trenere.php");
        exit();
    }
}
?>
