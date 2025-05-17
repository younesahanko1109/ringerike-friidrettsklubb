<?php
session_start();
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
    $fodselsdato = $_POST['fodselsdato'] ?? null;
    $status = $_POST['status'] ?? null;

    try {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fodselsdato)) {
            throw new Exception("Fødselsdato må være i formatet YYYY-MM-DD.");
        }

        if ($action == "add") {
            $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
    $supabaseKey = getenv('SUPABASE_SERVICE_ROLE_KEY');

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

            if ($curlError) {
                $_SESSION['error'] = "cURL-feil: $curlError";
                header("Location: manage_members.php");
                exit();
            }

$responseData = json_decode($response, true);
$errorCode    = $responseData['error_code'] ?? null;

// Dersom Supabase svarer med kode 400 OG vi ikke får en 'id'-nokkel,
// sjekk om det er epost‐duplikat eller ugyldig epost.
if ($httpCode !== 200 || !isset($responseData['id'])) {

    if (in_array($errorCode, ['duplicate_user', 'email_address_invalid'], true)
        || stripos($responseData['msg'] ?? '', 'already exists') !== false
    ) {
        // Brukervennlig feilmelding
        $_SESSION['error'] = 'Det finnes allerede en bruker med denne e-posten.';
    } else {
        // Øvrige feil – behold så mye informasjon du ønsker
        $msg = $responseData['msg'] ?? json_encode($responseData);
        $_SESSION['error'] = "Feil ved opprettelse i Supabase (HTTP $httpCode): $msg";
    }

    header("Location: manage_members.php");
    exit();
}


            $auth_user_id = $responseData['id'];

            $sql = "INSERT INTO Medlemmer (gruppe_id, medlemskapstype, navn, epost, telefon, passord, fodselsdato, auth_user_id, status) 
                    VALUES (:gruppe_id, :medlemskapstype, :navn, :epost, :telefon, :passord, :fodselsdato, :auth_user_id, :status)";

            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                ':gruppe_id' => $gruppe_id ?: null,
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':passord' => password_hash($passord, PASSWORD_DEFAULT),
                ':fodselsdato' => $fodselsdato,
                ':auth_user_id' => $auth_user_id,
                ':status' => $status
            ]);

            if (!$success) {
                $errorInfo = $stmt->errorInfo();
                $_SESSION['error'] = "Feil ved innsetting i Medlemmer-tabellen: " . print_r($errorInfo, true);
                header("Location: manage_members.php");
                exit();
            }

        } elseif ($action == "update" && $medlem_id) {
            $sql = "UPDATE Medlemmer 
                    SET gruppe_id = :gruppe_id, medlemskapstype = :medlemskapstype, navn = :navn, epost = :epost, telefon = :telefon, passord = :passord,
                        fodselsdato = :fodselsdato, status = :status
                    WHERE medlem_id = :medlem_id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':gruppe_id' => $gruppe_id ?: null,
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':passord' => $passord,
                ':fodselsdato' => $fodselsdato,
                ':medlem_id' => $medlem_id,
                ':status' => $status
            ]);

        } elseif ($action == "delete" && $medlem_id) {
            $get_sql = "SELECT auth_user_id FROM Medlemmer WHERE medlem_id = :medlem_id";
            $get_stmt = $pdo->prepare($get_sql);
            $get_stmt->execute([':medlem_id' => $medlem_id]);
            $auth_user = $get_stmt->fetch(PDO::FETCH_ASSOC);

            if ($auth_user && isset($auth_user['auth_user_id'])) {
                $auth_user_id = $auth_user['auth_user_id'];
                $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
                    $supabaseKey = getenv('SUPABASE_SERVICE_ROLE_KEY');

                $headers = [
                    "Content-Type: application/json",
                    "apikey: $supabaseKey",
                    "Authorization: Bearer $supabaseKey"
                ];

                $ch = curl_init("$supabaseUrl/auth/v1/admin/users/$auth_user_id");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

                curl_close($ch);
				
				if ($httpCode !== 204 && $httpCode !== 200) {
				$_SESSION['error'] = "Supabase AUTH-bruker ble ikke slettet (HTTP $httpCode)";
}
            }

            $sql = "DELETE FROM Medlemmer WHERE medlem_id = :medlem_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':medlem_id' => $medlem_id]);
        }

    } catch (Exception $e) {
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_members.php");
        exit();
    }


    header("Location: manage_members.php");
    exit();
}
?>
