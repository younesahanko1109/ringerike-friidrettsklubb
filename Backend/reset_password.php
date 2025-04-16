<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Tilbakestill Passord</title>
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
	</style>
    <script>
        // Hent token fra URL-hashen (#access_token=XYZ) og legg det i ?access_token=XYZ
        if (window.location.hash) {
            const params = new URLSearchParams(window.location.hash.substring(1)); // Fjern #
            const accessToken = params.get("access_token");
            if (accessToken) {
                window.location.href = window.location.pathname + "?access_token=" + accessToken;
            }
        }
    </script>
</head>
<body>
<?php
require 'supabase_connect.php'; // Koble til databasen

// Hent token fra URL-en
$access_token = $_GET['access_token'] ?? null;

if (!$access_token) {
    echo "Ingen token funnet i URL.";
    exit();
}

// 1️⃣ VALIDER TOKENET MOT SUPABASE
$supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
$supabaseKey = getenv('SUPABASE_ANON_KEY');

$headers = [
    "Content-Type: application/json",
    "apikey: $supabaseKey",
    "Authorization: Bearer $access_token" // Brukerens token fra URL
];

$ch = curl_init("$supabaseUrl/auth/v1/user");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$responseData = json_decode($response, true);



// SJEKK OM TOKEN ER GYLDIG
if ($httpCode !== 200 || !isset($responseData['email'])) {
    echo "Ugyldig eller utløpt lenke.";
    exit();
}

// Hent e-post fra tokenet
$email = $responseData['email'];

// Hvis skjemaet blir sendt inn:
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

// Prøv å oppdatere i Medlemmer-tabellen
$update_sql = "UPDATE Medlemmer SET passord = :new_password WHERE epost = :email";
$update_stmt = $pdo->prepare($update_sql);
$update_stmt->execute([
    ':new_password' => $hashed_password,
    ':email' => $email
]);

if ($update_stmt->rowCount() > 0) {
    echo "Passordet ditt er oppdatert for medlem! <a href='login.php'>Gå til innlogging</a>";
    exit();
}

// Hvis ikke funnet i Medlemmer, prøv Administratorer
$update_admin_sql = "UPDATE administratorer SET passord = :new_password WHERE epost = :email";
$update_admin_stmt = $pdo->prepare($update_admin_sql);
$update_admin_stmt->execute([
    ':new_password' => $hashed_password,
    ':email' => $email
]);

if ($update_admin_stmt->rowCount() > 0) {
    echo "Passordet ditt er oppdatert for administrator! <a href='login.php'>Gå til innlogging</a>";
    exit();
}



// Hvis ikke funnet i Medlemmer eller Admin, prøv Trener
$update_trener_sql = "UPDATE Trenere SET passord = :new_password WHERE epost = :email";
$update_trener_stmt = $pdo->prepare($update_trener_sql);
$update_trener_stmt->execute([
    ':new_password' => $hashed_password,
    ':email' => $email
]);

if ($update_trener_stmt->rowCount() > 0) {
    echo "Passordet ditt er oppdatert for trener! <a href='login.php'>Gå til innlogging</a>";
    exit();
}
echo "Fant ingen bruker med denne e-posten i systemet.";
exit();
}
?>
<h2>Tilbakestill Passord</h2>
<form id="resetForm" action="reset_password.php?access_token=<?php echo htmlspecialchars($access_token); ?>" method="POST">
    <label for="new_password">Nytt passord:</label>
    <input type="password" name="new_password" id="passord"
           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}"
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

// Valider at passordene matcher før innsending
document.getElementById("resetForm").addEventListener("submit", function(e) {
    if (password.value !== bekreft.value) {
        matchError.style.display = "block";
        e.preventDefault(); // Hindrer innsending
    } else {
        matchError.style.display = "none";
    }
});
</script>

</body>
</html>