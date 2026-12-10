<?php
session_start();
require 'supabase_connect.php';

$resetMessage = $_SESSION['reset_message'] ?? '';
unset($_SESSION['reset_message']);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['brukernavn'])) {
    $brukernavn = $_POST['brukernavn'] ?? '';
    $passord = $_POST['passord'] ?? '';

    // Sjekk om brukeren er administrator
    $sql_admin = "SELECT * FROM administratorer WHERE brukernavn = :brukernavn";
    $stmt_admin = $pdo->prepare($sql_admin);
    $stmt_admin->execute([':brukernavn' => $brukernavn]);
    $admin = $stmt_admin->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($passord, $admin['passord'])) {
        if (!session_regenerate_id(true)) {
            http_response_code(500);
            exit('Session unavailable.');
        }
        unset($_SESSION['admin_id'], $_SESSION['trener_id'], $_SESSION['medlem_id'], $_SESSION['admin_csrf_token'], $_SESSION['coach_csrf_token']);
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['brukernavn'] = $admin['brukernavn'];
        header("Location: Admin/start_side.php");
        exit();
    }

    // Sjekk om brukeren er trener
    $sql_trener = "SELECT * FROM Trenere WHERE epost = :brukernavn";
    $stmt_trener = $pdo->prepare($sql_trener);
    $stmt_trener->execute([':brukernavn' => $brukernavn]);
    $trener = $stmt_trener->fetch(PDO::FETCH_ASSOC);

    if ($trener && password_verify($passord, $trener['passord'])) {
        if (!session_regenerate_id(true)) {
            http_response_code(500);
            exit('Session unavailable.');
        }
        unset($_SESSION['admin_id'], $_SESSION['trener_id'], $_SESSION['medlem_id'], $_SESSION['admin_csrf_token'], $_SESSION['coach_csrf_token']);
        $_SESSION['trener_id'] = $trener['trener_id'];
        $_SESSION['brukernavn'] = $trener['epost'];
        header("Location: Trener/trener_info.php");
        exit();
    }

    // Sjekk om brukeren er medlem
    $sql_member = "SELECT * FROM Medlemmer WHERE epost = :brukernavn";
    $stmt_member = $pdo->prepare($sql_member);
    $stmt_member->execute([':brukernavn' => $brukernavn]);
    $member = $stmt_member->fetch(PDO::FETCH_ASSOC);

    if ($member && password_verify($passord, $member['passord'])) {
        if (!session_regenerate_id(true)) {
            http_response_code(500);
            exit('Session unavailable.');
        }
        unset($_SESSION['admin_id'], $_SESSION['trener_id'], $_SESSION['medlem_id'], $_SESSION['admin_csrf_token'], $_SESSION['coach_csrf_token']);
        $_SESSION['medlem_id'] = $member['medlem_id'];
        $_SESSION['brukernavn'] = $member['epost'];
        header("Location: Medlem/member_info.php");
        exit();
    }

    $resetMessage = "Feil brukernavn eller passord.";
}

// Håndter tilbakestillingslenke direkte i login.php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
        $supabaseKey = getenv('SUPABASE_ANON_KEY');

        $data = ["email" => $email];
        $headers = [
            "Content-Type: application/json",
            "apikey: $supabaseKey",
            "Authorization: Bearer $supabaseKey"
        ];

        $ch = curl_init("$supabaseUrl/auth/v1/recover");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $_SESSION['reset_message'] = "✅ En e-post med tilbakestillingslenke har blitt sendt til $email.";
        } else {
            $_SESSION['reset_message'] = "❌ Kunne ikke sende tilbakestillingslenke. Vennligst prøv igjen.";
        }

        header("Location: login.php");
        exit();
    } else {
        $resetMessage = "❌ Ugyldig e-postadresse.";
    }
}
?>

<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ringerike Friidrettsklubb - Login</title>
    <link rel="icon" type="image/png" href="../Frontend/Bilder/logo.png" />
    <style>
    body {
        background: url("../Frontend/Bilder/membership-image.jpg") no-repeat center center/cover;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: "Arial", sans-serif;
        margin: 0;
    }

    body::before {
        content: "";
        position: absolute;
        width: 100%;
        height: 100vh;
        background: rgba(0, 0, 0, 0.4);
        z-index: -1;
    }

    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        height: 100vh;
    }

    .login_card {
        background: rgba(255, 255, 255, 0.9);
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        text-align: center;
        width: 350px;
        backdrop-filter: blur(8px);
    }

    h2 {
        margin-bottom: 20px;
        font-size: 1.8rem;
        color: #222;
    }

    form {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .input-box {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 1rem;
    }

    .login-btn {
        width: 100%;
        padding: 12px;
        background: linear-gradient(90deg, #0056b3, #003d80);
        border: none;
        color: white;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        border-radius: 8px;
        margin-top: 10px;
    }

    .login-btn:hover {
        background: linear-gradient(90deg, #004494, #002d66);
    }

    .register-link {
        margin-top: 15px;
        font-size: 0.9em;
    }

    .register-link a {
        color: #0056b3;
        text-decoration: none;
        font-weight: bold;
    }

    .register-link a:hover {
        text-decoration: underline;
    }

    .message {
        margin-top: 10px;
        font-size: 0.95em;
        color: #000;
        background-color: #f3f3f3;
        border: 1px solid #ccc;
        padding: 8px 12px;
        border-radius: 6px;
    }
    </style>
</head>
<body>
    <div class="container">
        <div class="login_card">
            <h2>Logg Inn</h2>

            <?php if (!empty($resetMessage)) : ?>
            <div class="message"><?= htmlspecialchars($resetMessage, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <label for="brukernavn">E-post / Brukernavn:</label>
                <input type="text" name="brukernavn" class="input-box" placeholder="Brukernavn / E-post" required />
                <label for="passord">Passord:</label>
                <input type="password" name="passord" class="input-box" placeholder="Passord" required />
                <button type="submit" class="login-btn">Logg inn</button>
            </form>

        </div>
    </div>
</body>

</html>