<?php
// Inkluder koblingsfilen
require_once 'supabase_connect.php';

// Variabel for å vise meldinger
$message = "";

// Håndterer innsending av skjemaet
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Hent data fra skjemaet
    $brukernavn = $_POST['brukernavn'];
    $passord = password_hash($_POST['passord'], PASSWORD_BCRYPT); // Krypter passordet
    $epost = $_POST['epost'];

    try {
        // Sett inn data i tabellen
        $query = "INSERT INTO Administratorer (brukernavn, passord, epost) VALUES (:brukernavn, :passord, :epost)";
        $stmt = $pdo->prepare($query);

        $stmt->execute([
            ':brukernavn' => $brukernavn,
            ':passord' => $passord,
            ':epost' => $epost
        ]);

        $message = "Administrator lagt til!";
    } catch (PDOException $e) {
        $message = "Feil under innsetting: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legg til administrator</title>
</head>
<body>
    <h1>Legg til en administrator</h1>

    <!-- Vis meldinger -->
    <?php if (!empty($message)): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <!-- Skjema for å legge til administrator -->
    <form action="" method="POST">
        <label for="brukernavn">Brukernavn:</label>
        <input type="text" id="brukernavn" name="brukernavn" required><br><br>

        <label for="passord">Passord:</label>
        <input type="password" id="passord" name="passord" required><br><br>

        <label for="epost">E-post:</label>
        <input type="email" id="epost" name="epost"><br><br>

        <button type="submit">Legg til</button>
    </form>
</body>
</html>
