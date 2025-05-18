<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Tilbakestill Passord</title>
    <link rel="icon" type="image/png" href="../Frontend/Bilder/logo.png" />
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

/* NY, PROFF STIL FOR INPUT OG KNAPP */
form {
    max-width: 380px;
    margin: 30px auto 0 auto;
    padding: 32px 24px 24px 24px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(44, 62, 80, 0.10);
    display: flex;
    flex-direction: column;
    gap: 16px;
}

form label {
    font-weight: 600;
    margin-bottom: 6px;
    color: #333;
}

form input[type="password"] {
    width: 100%;
    padding: 11px 12px;
    font-size: 1rem;
    border: 1.5px solid #dbe1e8;
    border-radius: 7px;
    background: #f6fafd;
    margin-bottom: 4px;
    box-sizing: border-box;
    transition: border-color 0.2s;
}

form input[type="password"]:focus {
    outline: none;
    border-color: #4285f4;
    background: #eef6fc;
}

#matchError {
    margin-bottom: 2px;
}

/* Moderne knapp */
form button[type="submit"] {
    margin-top: 10px;
    padding: 11px 0;
    width: 100%;
    background: #4285f4;
    color: #fff;
    border: none;
    border-radius: 7px;
    font-size: 1.05rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    cursor: pointer;
    transition: background 0.2s, box-shadow 0.2s;
    box-shadow: 0 2px 8px rgba(44,62,80,0.06);
}

form button[type="submit"]:hover {
    background: #1b6ae0;
}

    <script>
    if (window.location.hash) {
        const params = new URLSearchParams(window.location.hash.substring(1));
        const accessToken = params.get("access_token");
        if (accessToken) {
            window.location.href = window.location.pathname + "?access_token=" + accessToken;
        }
    }
    </script>
</head>

<body>
    <?php
require 'supabase_connect.php';

$access_token = $_GET['access_token'] ?? null;
$success_message = "";

if (!$access_token) {
    echo "Ingen token funnet i URL.";
    exit();
}

$supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
$supabaseKey = getenv('SUPABASE_ANON_KEY');

$headers = [
    "Content-Type: application/json",
    "apikey: $supabaseKey",
    "Authorization: Bearer $access_token"
];

$ch = curl_init("$supabaseUrl/auth/v1/user");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$responseData = json_decode($response, true);

if ($httpCode !== 200 || !isset($responseData['email'])) {
    echo "Ugyldig eller utløpt lenke.";
    exit();
}

$email = $responseData['email'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['new_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($new_password) || empty($confirm_password)) {
        echo "Vennligst fyll inn alle feltene.";
        exit();
    }

    if ($new_password !== $confirm_password) {
        echo "Passordene samsvarer ikke.";
        exit();
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    $tables = [
        'Medlemmer' => 'medlem',
        'administratorer' => 'administrator',
        'Trenere' => 'trener'
    ];

    foreach ($tables as $table => $rolle) {
        $update_sql = "UPDATE $table SET passord = :new_password WHERE epost = :email";
        $update_stmt = $pdo->prepare($update_sql);
        $update_stmt->execute([
            ':new_password' => $hashed_password,
            ':email' => $email
        ]);

        if ($update_stmt->rowCount() > 0) {
            $success_message = "Passordet ditt er oppdatert for $rolle! <a href='login.php'>Gå til innlogging</a>";
            break;
        }
    }

    if (!$success_message) {
        echo "Fant ingen bruker med denne e-posten i systemet.";
        exit();
    }
}
?>

    <h2>Tilbakestill Passord</h2>

    <?php if (!empty($success_message)): ?>
    <div class="success-message"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <form id="resetForm" action="reset_password.php?access_token=<?php echo htmlspecialchars($access_token); ?>"
        method="POST">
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

</body>

</html>