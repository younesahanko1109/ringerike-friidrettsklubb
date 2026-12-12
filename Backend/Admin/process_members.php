<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Ingen tilgang.');
}
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_members.php");
    exit();
}

$action          = $_POST['action'] ?? null;
$medlem_id       = $_POST['medlem_id'] ?? null;
$gruppe_id       = $_POST['gruppe_id'] ?? null;
$medlemskapstype = $_POST['medlemskapstype'] ?? null;
$navn            = $_POST['navn'] ?? null;
$epost           = $_POST['epost'] ?? null;
$telefon         = $_POST['telefon'] ?? null;
$passord         = $_POST['passord'] ?? null;
$fodselsdato     = $_POST['fodselsdato'] ?? null;
$status          = $_POST['status'] ?? null;

try {
    // Valider fødselsdato
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fodselsdato)) {
        throw new Exception("Fødselsdato må være i formatet YYYY-MM-DD.");
    }

    if ($action === "add") {
        // --- Opprette ny bruker i Supabase Auth ---
        $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
        $supabaseKey = getenv('SUPABASE_SERVICE_ROLE_KEY');

        $authData = ["email" => $epost, "password" => $passord];
        $headers  = [
            "Content-Type: application/json",
            "apikey: {$supabaseKey}",
            "Authorization: Bearer {$supabaseKey}"
        ];

        $ch = curl_init("{$supabaseUrl}/auth/v1/signup");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($authData));

        $response   = curl_exec($ch);
        $httpCode   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $responseData = json_decode($response, true);
        curl_close($ch);

        if ($httpCode !== 200 || !isset($responseData['id'])) {
            // håndter duplikat eller andre feil
            $errorCode = $responseData['error_code'] ?? null;
            if (in_array($errorCode, ['duplicate_user','email_address_invalid'], true)
                || stripos($responseData['msg'] ?? '', 'already exists') !== false
            ) {
                $_SESSION['error'] = 'Det finnes allerede en bruker med denne e-posten.';
            } else {
                $msg = $responseData['msg'] ?? json_encode($responseData);
                $_SESSION['error'] = "Feil ved opprettelse i Supabase (HTTP $httpCode): $msg";
            }
            header("Location: manage_members.php");
            exit();
        }

        $auth_user_id = $responseData['id'];

        // --- Sett inn i lokal DB, med hash av passordet ---
        $sql = "INSERT INTO Medlemmer
                (gruppe_id, medlemskapstype, navn, epost, telefon, passord, fodselsdato, auth_user_id, status)
                VALUES
                (:gruppe_id, :medlemskapstype, :navn, :epost, :telefon, :passord, :fodselsdato, :auth_user_id, :status)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':gruppe_id'       => $gruppe_id ?: null,
            ':medlemskapstype' => $medlemskapstype,
            ':navn'            => $navn,
            ':epost'           => $epost,
            ':telefon'         => $telefon,
            ':passord'         => password_hash($passord, PASSWORD_DEFAULT),
            ':fodselsdato'     => $fodselsdato,
            ':auth_user_id'    => $auth_user_id,
            ':status'          => $status,
        ]);

        $_SESSION['success'] = "Medlem opprettet!";
        header("Location: manage_members.php");
        exit();

    } elseif ($action === "update" && $medlem_id) {
        // --- Oppdatering uten å endre passord ---
        $sql = "UPDATE Medlemmer SET
                    gruppe_id       = :gruppe_id,
                    medlemskapstype = :medlemskapstype,
                    navn            = :navn,
                    epost           = :epost,
                    telefon         = :telefon,
                    fodselsdato     = :fodselsdato,
                    status          = :status
                WHERE medlem_id = :medlem_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':gruppe_id'       => $gruppe_id ?: null,
            ':medlemskapstype' => $medlemskapstype,
            ':navn'            => $navn,
            ':epost'           => $epost,
            ':telefon'         => $telefon,
            ':fodselsdato'     => $fodselsdato,
            ':status'          => $status,
            ':medlem_id'       => $medlem_id,
        ]);

        $_SESSION['success'] = "Medlem oppdatert!";
        header("Location: manage_members.php");
        exit();

    } elseif ($action === "delete" && $medlem_id) {
        // --- Slett bruker både i Supabase Auth og lokal DB ---
        $get = $pdo->prepare("SELECT auth_user_id FROM Medlemmer WHERE medlem_id = :id");
        $get->execute([':id' => $medlem_id]);
        $row = $get->fetch(PDO::FETCH_ASSOC);

        if (!empty($row['auth_user_id'])) {
            $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
            $supabaseKey = getenv('SUPABASE_SERVICE_ROLE_KEY');
            $headers = [
                "Content-Type: application/json",
                "apikey: {$supabaseKey}",
                "Authorization: Bearer {$supabaseKey}"
            ];
            $ch = curl_init("{$supabaseUrl}/auth/v1/admin/users/{$row['auth_user_id']}");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 204 && $httpCode !== 200) {
                $_SESSION['error'] = "Supabase-bruker ble ikke slettet (HTTP $httpCode).";
                header("Location: manage_members.php");
                exit();
            }
        }

        $del = $pdo->prepare("DELETE FROM Medlemmer WHERE medlem_id = :id");
        $del->execute([':id' => $medlem_id]);

        $_SESSION['success'] = "Medlem slettet!";
        header("Location: manage_members.php");
        exit();
    }

} catch (Exception $e) {
    $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
    header("Location: manage_members.php");
    exit();
}
?>
