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
	$status = $_POST['status'] ?? null;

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
$sql = "INSERT INTO Medlemmer (gruppe_id, medlemskapstype, navn, epost, telefon, passord, fodselstall, auth_user_id, status) 
        VALUES (:gruppe_id, :medlemskapstype, :navn, :epost, :telefon, :passord, :fodselstall, :auth_user_id, :status,)";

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
                ':passord' => password_hash($passord, PASSWORD_DEFAULT), // Hasher passord for lokal DB
                ':fodselstall' => $fodselstall,
                ':medlem_id' => $medlem_id,
				':status' => $status
            ]);
			
			
        } elseif ($action == "delete" && $medlem_id) {
            // 1. Hent auth_user_id
            $get_sql = "SELECT auth_user_id FROM Medlemmer WHERE medlem_id = :medlem_id";
            $get_stmt = $pdo->prepare($get_sql);
            $get_stmt->execute([':medlem_id' => $medlem_id]);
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

            // 3. Slett medlem fra databasen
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
