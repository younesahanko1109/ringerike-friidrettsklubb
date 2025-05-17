<?php
session_start();
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: member_soknad.php");
    exit;
}

$medlemskapstype = $_POST['medlemskapstype'] ?? null;
$navn            = trim($_POST['navn'] ?? '');
$epost           = trim($_POST['epost'] ?? '');
$telefon         = trim($_POST['telefon'] ?? '');
$passord         = $_POST['passord'] ?? '';
$fodselsdato     = $_POST['fodselsdato'] ?? '';

// 1) Enkel duplikat‐sjekk på navn eller telefon
$chk = $pdo->prepare("SELECT COUNT(*) FROM Medlemmer WHERE navn = :navn OR telefon = :telefon");
$chk->execute([':navn'=>$navn, ':telefon'=>$telefon]);
if ($chk->fetchColumn() > 0) {
    $_SESSION['signup_error'] = "Det finnes allerede en bruker med samme navn eller telefonnummer.";
    header("Location: member_soknad.php");
    exit;
}

// 2) Valider fødselsdato‐format
if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $fodselsdato)) {
    $_SESSION['signup_error'] = "Fødselsdato må være i formatet YYYY-MM-DD.";
    header("Location: member_soknad.php");
    exit;
}

// 3) Forsøk Supabase‐signup
try {
    $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
    $supabaseKey = getenv('SUPABASE_ANON_KEY');

    $authData = ["email"=>$epost, "password"=>$passord];
    $headers  = [
      "Content-Type: application/json",
      "apikey: $supabaseKey",
      "Authorization: Bearer $supabaseKey"
    ];

    $ch = curl_init("$supabaseUrl/auth/v1/signup");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($authData));

    $response     = curl_exec($ch);
    $httpCode     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $resp = json_decode($response, true);

    if ($httpCode !== 200 || !isset($resp['id'])) {
        // epost‐duplikat eller ugyldig adresse
        if (isset($resp['error_code']) && in_array($resp['error_code'],
            ['duplicate_user','email_address_invalid'])
        ) {
            $_SESSION['signup_error'] = "Det finnes allerede en bruker med denne e-posten.";
        } else {
            $_SESSION['signup_error'] = "Ukjent feil ved registrering. Prøv igjen senere.";
        }
        header("Location: member_soknad.php");
        exit;
    }

    // 4) Legg inn i egen DB
    $auth_user_id = $resp['id'];
    $sql = "INSERT INTO Medlemmer
            (gruppe_id, medlemskapstype, navn, epost, telefon, passord, fodselsdato, auth_user_id, status)
            VALUES
            (NULL, :medlemskapstype, :navn, :epost, :telefon,
             :passord, :fodselsdato, :auth_user_id, 'ventende')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      ':medlemskapstype'=>$medlemskapstype,
      ':navn'           =>$navn,
      ':epost'          =>$epost,
      ':telefon'        =>$telefon,
      ':passord'        =>password_hash($passord, PASSWORD_DEFAULT),
      ':fodselsdato'    =>$fodselsdato,
      ':auth_user_id'   =>$auth_user_id,
    ]);

    // 5) Fullført – send til bekreftelse
    header("Location: bekreftelse.php");
    exit;

} catch (Exception $e) {
    error_log("Registrerings‐feil: " . $e->getMessage());
    $_SESSION['signup_error'] = "En feil oppstod. Vennligst prøv igjen senere.";
    header("Location: member_soknad.php");
    exit;
}
