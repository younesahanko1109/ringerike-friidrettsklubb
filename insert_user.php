<?php
// Inkluder koblingsfilen for Supabase
require_once 'supabase_connect.php';

// Variabel for å vise meldinger
$message = "";

// Håndter innsending av skjemaet
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_user'])) {
    // Hent data fra skjemaet
    $navn = $_POST['navn'];
    $epost = $_POST['epost'];
    $telefon = $_POST['telefon'];
    $medlemskapstype = $_POST['medlemskapstype'];

    try {
        // Sett inn data i tabellen
        $query = "INSERT INTO Brukere (navn, epost, telefon, medlemskapstype) VALUES (:navn, :epost, :telefon, :medlemskapstype)";
        $stmt = $pdo->prepare($query);

        $stmt->execute([
            ':navn' => $navn,
            ':epost' => $epost,
            ':telefon' => $telefon,
            ':medlemskapstype' => $medlemskapstype
        ]);

        $message = "Medlem lagt til!";
    } catch (PDOException $e) {
        $message = "Feil under innsetting: " . $e->getMessage();
    }
}

// Hent alle medlemmer fra databasen
$members = [];
if (isset($_POST['view_members'])) {
    try {
        $query = "SELECT bruker_id, navn, medlemskapstype FROM Brukere";
        $stmt = $pdo->query($query);
        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Feil under henting av medlemmer: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legg til medlem</title>
</head>
<body>
    <h1>Legg til medlem</h1>
    <p><?php echo $message; ?></p>

    <!-- Skjema for å legge til et nytt medlem -->
    <form action="insert_user.php" method="POST">
        <label for="navn">Navn:</label><br>
        <input type="text" id="navn" name="navn" required><br><br>

        <label for="epost">E-post:</label><br>
        <input type="email" id="epost" name="epost"><br><br>

        <label for="telefon">Telefon:</label><br>
        <input type="text" id="telefon" name="telefon"><br><br>

        <label for="medlemskapstype">Medlemskapstype:</label><br>
        <input type="text" id="medlemskapstype" name="medlemskapstype" required><br><br>

        <button type="submit" name="add_user">Legg til medlem</button>
    </form>

    <hr>

    <!-- Knapp for å vise alle medlemmer -->
    <form action="insert_user.php" method="POST">
        <button type="submit" name="view_members">Vis alle medlemmer</button>
    </form>

    <?php if (!empty($members)): ?>
        <h2>Medlemsliste</h2>
        <table border="1">
            <thead>
                <tr>
                    <th>Bruker ID</th>
                    <th>Navn</th>
                    <th>Medlemskapstype</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members as $member): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($member['bruker_id']); ?></td>
                        <td><?php echo htmlspecialchars($member['navn']); ?></td>
                        <td><?php echo htmlspecialchars($member['medlemskapstype']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
