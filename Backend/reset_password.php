<?php
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
if (!session_start()) {
    http_response_code(500);
    exit('Kunne ikke starte økten.');
}
require_once __DIR__ . '/recovery_validation.php';

$success_message = '';
$error_message = '';
$isPost = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
if ($isPost) {
    $csrf = $_POST['csrf_token'] ?? null;
    $expected = $_SESSION['recovery_csrf_token'] ?? null;
    unset($_SESSION['recovery_csrf_token']);
    $token = $_POST['recovery_token'] ?? null;
    $password = $_POST['new_password'] ?? null;
    $confirm = $_POST['confirm_password'] ?? null;

    if (!is_string($csrf) || !is_string($expected) || $expected === '' ||
        !hash_equals($expected, $csrf) || !recovery_token_valid($token) ||
        !recovery_password_valid($password, $confirm)) {
        http_response_code(400);
        $error_message = 'Ugyldig forespørsel. Åpne tilbakestillingslenken på nytt og kontroller passordkravene.';
    } else {
        $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
        $supabaseKey = getenv('SUPABASE_ANON_KEY');
        try {
            if (!$supabaseKey || !function_exists('curl_init')) throw new RuntimeException('Recovery configuration missing.');
            $ch = curl_init($supabaseUrl . '/auth/v1/user');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_HTTPHEADER => ['apikey: ' . $supabaseKey, 'Authorization: Bearer ' . $token],
            ]);
            $body = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $identity = is_string($body) ? json_decode($body, true) : null;
            if ($status !== 200 || !recovery_identity_valid($identity)) {
                throw new RuntimeException('Recovery identity not verified.');
            }
            // Only member accounts have a documented Supabase Auth ID mapping.
            require __DIR__ . '/supabase_connect.php';
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('UPDATE medlemmer SET passord = :password
                WHERE auth_user_id = :auth_id AND lower(epost) = lower(:email)');
            $stmt->execute([':password' => $hash, ':auth_id' => $identity['id'], ':email' => $identity['email']]);
            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                throw new RuntimeException('Recovery account not uniquely mapped.');
            }
            $pdo->commit();
            $success_message = 'Passordet for medlemsinnloggingen er oppdatert.';
        } catch (Throwable $e) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            error_log('Password recovery could not be completed.');
            $error_message = 'Kunne ikke tilbakestille passordet. Åpne lenken på nytt eller kontakt administrator.';
        }
    }
}
if (!$isPost) {
    $_SESSION['recovery_csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Tilbakestill Passord</title>
    <link rel="icon" type="image/png" href="../Frontend/Bilder/logo.png" />
    <style>
    #message {
        display: none;
        background: #f1f1f1;
        color: #000;
        padding: 15px;
        margin-top: 10px;
        border-radius: 5px;
    }

    #message p {
        margin: 0;
        font-size: 0.9em;
    }

    .valid {
        color: green;
    }

    .valid:before {
        content: "✔ ";
    }

    .invalid {
        color: red;
    }

    .invalid:before {
        content: "✖ ";
    }

    .success-message {
        background-color: #d4edda;
        color: #155724;
        padding: 10px;
        border: 1px solid #c3e6cb;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    </style>
</head>

<body>
    <h2>Tilbakestill Passord</h2>

    <?php if ($success_message !== ''): ?>
    <div class="success-message"><?= htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8') ?>
        <a href="login.php">Gå til innlogging</a></div>
    <?php elseif ($error_message !== ''): ?>
    <p role="alert"><?= htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php else: ?>
    <p id="recoveryError" role="alert" hidden>Ingen gyldig tilbakestillingslenke. Åpne lenken fra e-posten på nytt.</p>
    <form id="resetForm" action="reset_password.php" method="POST" hidden>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['recovery_csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="recovery_token" id="recoveryToken">
        <label for="new_password">Nytt passord:</label>
        <input type="password" name="new_password" id="passord" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}"
            title="Passordet må ha minst 8 tegn, en stor bokstav, en liten bokstav, et tall og et spesialtegn."
            required>

        <label for="confirm_password">Bekreft nytt passord:</label>
        <input type="password" name="confirm_password" id="bekreftPassord" required>
        <div id="matchError" style="color:red; font-size:0.9em; display:none;">Passordene er ikke like.</div>

        <div id="message">
            <p id="letter" class="invalid">Minst én <b>liten bokstav</b></p>
            <p id="capital" class="invalid">Minst én <b>stor bokstav</b></p>
            <p id="number" class="invalid">Minst ett <b>tall</b></p>
            <p id="special" class="invalid">Minst ett <b>spesialtegn</b></p>
            <p id="length" class="invalid"><b>Minst 8 tegn</b></p>
        </div>

        <button type="submit">Oppdater passord</button>
    </form>

    <script>
    const fragment = new URLSearchParams(window.location.hash.slice(1));
    const recoveryToken = fragment.get('access_token');
    history.replaceState(null, '', window.location.pathname);
    const form = document.getElementById('resetForm');
    if (recoveryToken && fragment.get('type') === 'recovery') {
        document.getElementById('recoveryToken').value = recoveryToken;
        form.hidden = false;
    } else {
        document.getElementById('recoveryError').hidden = false;
    }
    const password = document.getElementById("passord");
    const bekreft = document.getElementById("bekreftPassord");
    const message = document.getElementById("message");
    const matchError = document.getElementById("matchError");

    const letter = document.getElementById("letter");
    const capital = document.getElementById("capital");
    const number = document.getElementById("number");
    const special = document.getElementById("special");
    const length = document.getElementById("length");

    password.onfocus = () => {
        message.style.display = "block";
    };
    password.onblur = () => {
        message.style.display = "none";
    };

    password.onkeyup = () => {
        const lowerCase = /[a-z]/;
        const upperCase = /[A-Z]/;
        const numbers = /[0-9]/;
        const specialChar = /[\W_]/;

        letter.className = lowerCase.test(password.value) ? "valid" : "invalid";
        capital.className = upperCase.test(password.value) ? "valid" : "invalid";
        number.className = numbers.test(password.value) ? "valid" : "invalid";
        special.className = specialChar.test(password.value) ? "valid" : "invalid";
        length.className = password.value.length >= 8 ? "valid" : "invalid";
    };

    document.getElementById("resetForm").addEventListener("submit", function(e) {
        if (password.value !== bekreft.value) {
            matchError.style.display = "block";
            e.preventDefault();
        } else {
            matchError.style.display = "none";
        }
    });
    </script>
    <?php endif; ?>
</body>

</html>