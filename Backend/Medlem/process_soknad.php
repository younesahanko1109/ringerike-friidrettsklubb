<?php
session_start();
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: member_soknad.php');
    exit;
}

// Hent innverdier
$medlemskapstype = $_POST['medlemskapstype'] ?? null;
$navn            = trim($_POST['navn'] ?? '');
$epost           = trim($_POST['epost'] ?? '');
$telefon         = trim($_POST['telefon'] ?? '');
$passord         = $_POST['passord'] ?? null;
$fodselsdato     = $_POST['fodselsdato'] ?? null;

// --- 1) Enkel validering av fødselsdatoformat ---
try {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fodselsdato)) {
        throw new Exception("Fødselsdato må være i formatet YYYY-MM-DD.");
    }
} catch (Exception $e) {
    $_SESSION['signup_error'] = $e->getMessage();
    header('Location: member_soknad.php');
    exit;
}

// --- 2) Sjekk duplikat i databasen ---
try {
    // E-post
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM Medlemmer WHERE epost = :epost");
    $stmt->execute([':epost' => $epost]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['signup_error'] = 'Det finnes allerede en bruker med denne e-posten.';
        header('Location: member_soknad.php');
        exit;
    }

    // Navn
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM Medlemmer WHERE navn = :navn");
    $stmt->execute([':navn' => $navn]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['signup_error'] = 'Det finnes allerede en bruker med dette navnet.';
        header('Location: member_soknad.php');
        exit;
    }

    // Telefon
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM Medlemmer WHERE telefon = :telefon");
    $stmt->execute([':telefon' => $telefon]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['signup_error'] = 'Det finnes allerede en bruker med dette telefonnummeret.';
        header('Location: member_soknad.php');
        exit;
    }
} catch (Exception $e) {
    $_SESSION['signup_error'] = 'Feil ved duplikatsjekk: ' . $e->getMessage();
    header('Location: member_soknad.php');
    exit;
}

// --- 3) Registrer i Supabase Auth ---
try {
    $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
    $supabaseKey = getenv('SUPABASE_ANON_KEY');

    $authData = [
        "email"    => $epost,
        "password" => $passord
    ];

    $headers = [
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
    curl_close($ch);

    $responseData = json_decode($response, true);

    if ($httpCode !== 200 || !isset($responseData['id'])) {
        // Feks dersom epost allerede var registrert i Auth
        $msg = 'Ukjent feil ved registrering. Vennligst prøv igjen.';
        if (isset($responseData['error_code'])) {
            switch ($responseData['error_code']) {
                case 'duplicate_user':
                case 'email_address_invalid':
                    $msg = 'Det finnes allerede en bruker med denne e-posten i Auth.';
                    break;
            }
        }
        $_SESSION['signup_error'] = $msg;
        header('Location: member_soknad.php');
        exit;
    }

    $auth_user_id = $responseData['id'];

    // --- 4) Sett inn i lokal DB ---
    $sql = "INSERT INTO Medlemmer
            (gruppe_id, medlemskapstype, navn, epost, telefon, passord, fodselsdato, auth_user_id, status)
            VALUES
            (NULL, :medlemskapstype, :navn, :epost, :telefon, :passord, :fodselsdato, :auth_user_id, 'ventende')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':medlemskapstype' => $medlemskapstype,
        ':navn'            => $navn,
        ':epost'           => $epost,
        ':telefon'         => $telefon,
        ':passord'         => password_hash($passord, PASSWORD_DEFAULT),
        ':fodselsdato'     => $fodselsdato,
        ':auth_user_id'    => $auth_user_id,
    ]);

    // Alt ok → gå til bekreftelse
    header('Location: bekreftelse.php');
    exit;

} catch (Exception $e) {
    $_SESSION['signup_error'] = 'En feil oppstod: ' . $e->getMessage();
    header('Location: member_soknad.php');
    exit;
}
