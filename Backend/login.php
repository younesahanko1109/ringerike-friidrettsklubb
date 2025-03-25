<?php
session_start();
require 'supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brukernavn = $_POST['brukernavn'] ?? '';
    $passord = $_POST['passord'] ?? '';

    // Sjekk om brukeren er administrator
    $sql_admin = "SELECT * FROM administratorer WHERE brukernavn = :brukernavn";
    $stmt_admin = $pdo->prepare($sql_admin);
    $stmt_admin->execute([':brukernavn' => $brukernavn]);
    $admin = $stmt_admin->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($passord, $admin['passord'])) {
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['brukernavn'] = $admin['brukernavn'];
        header("Location: Admin/start_side.php");
        exit();
    }
	
	    // Sjekk om brukeren er en trener
    $sql_trener = "SELECT * FROM Trenere WHERE epost = :brukernavn";
    $stmt_trener = $pdo->prepare($sql_trener); // ✅ Riktig
    $stmt_trener->execute([':brukernavn' => $brukernavn]);
    $trener = $stmt_trener->fetch(PDO::FETCH_ASSOC);

    if ($trener && password_verify($passord, $trener['passord'])) {
        $_SESSION['trener_id'] = $trener['trener_id'];
        $_SESSION['brukernavn'] = $trener['epost'];
        header("Location: Admin/trener_info.php");
        exit();
    }


    // Sjekk om brukeren er et medlem
    $sql_member = "SELECT * FROM Medlemmer WHERE epost = :brukernavn";
    $stmt_member = $pdo->prepare($sql_member);
    $stmt_member->execute([':brukernavn' => $brukernavn]);
    $member = $stmt_member->fetch(PDO::FETCH_ASSOC);

    if ($member && password_verify($passord, $member['passord'])) {
        $_SESSION['medlem_id'] = $member['medlem_id'];
        $_SESSION['brukernavn'] = $member['epost'];
        header("Location: Medlem/member_info.php");
        exit();
    }
	
	

    echo "Feil brukernavn eller passord.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ringerike Friidrettsklubb - Login</title>
</head>
<style>
/* Bakgrunnsbilde styling */
body {
    background: url("../Frontend/Bilder/membership-image.jpg") no-repeat center center/cover;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: "Arial", sans-serif;
    margin: 0;
    padding: 0;
    position: relative;
}

/* Overlegg for mer stilrent utseende */
body::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: rgba(0, 0, 0, 0.4);
    /* Gjennomsiktig mørk overlay */
    z-index: -1;
}

/* Sentral container */
.container {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 100vh;
}

/* Stilrent login-kort */
.login_card {
    background: rgba(255,
            255,
            255,
            0.9);
    /* Semi-gjennomsiktig hvit bakgrunn */
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    text-align: center;
    width: 350px;
    backdrop-filter: blur(8px);
    /* Gir en "frostet glass"-effekt */
    display: flex;
    flex-direction: column;
    align-items: center;
    /* Sentrerer innholdet */
}

/* Tittel */
.login_card h2 {
    margin-bottom: 20px;
    font-size: 1.8rem;
    color: #222;
}

/* Input-bokser */
form {
    width: 100%;
    /* Sørger for at alle elementene har samme bredde */
    display: flex;
    flex-direction: column;
    /* Plasserer input-feltene og knappen i en vertikal linje */
    align-items: center;
    /* Sentrerer innholdet */
}

/* Justering av inputfeltene */
.input-box {
    width: 100%;
    /* Gjør input-boksene like brede */
    padding: 12px;
    margin: 10px 0;
    /* Gir jevn spacing mellom feltene */
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 1rem;
    transition: 0.3s;
    text-align: left;
    box-sizing: border-box;
    /* Hindrer padding i å endre bredden */
}

/* Justering av knappen */
.login-btn {
    width: 100%;
    /* Matcher input-boksenes bredde */
    padding: 12px;
    background: linear-gradient(90deg, #0056b3, #003d80);
    border: none;
    color: white;
    font-size: 1rem;
    font-weight: bold;
    cursor: pointer;
    border-radius: 8px;
    margin-top: 10px;
    /* Litt avstand mellom passordfeltet og knappen */
    transition: 0.3s ease;
    box-sizing: border-box;
    /* Hindrer padding i å endre bredden */
}

/* Effekt når man holder over knappen */
.login-btn:hover {
    background: linear-gradient(90deg, #004494, #002d66);
}

/* Registreringslink */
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
</style>

<body>
    <div class="container">
        <div class="login_card">
            <h2>Logg Inn</h2>
            <form action="login.php" method="POST">
                <label for="brukernavn">E-post / Brukernavn:</label>
                <input type="text" name="brukernavn" class="input-box" placeholder="Brukernavn / E-post" required />
                <label for="passord">Passord:</label>
                <input type="password" name="passord" class="input-box" placeholder="Passord" required />
                <button type="submit" class="login-btn">Logg inn</button>
            </form>
            <h3>Glemt passord?</h3>
            <form action="request_password_reset.php" method="POST">
                <label for="email">E-postadresse:</label>
                <input type="email" name="email" required>
                <button type="submit">Send tilbakestillingslenke</button>
            </form>

            <p class="register-link">
                Ikke medlem? <a href="create_user.php">Registrer deg her!</a>
            </p>
        </div>
    </div>
</body>

</html>