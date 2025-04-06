<!-- Fil: Backend/Medlem/member_soknad.php -->
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Send inn søknad om medlemskap</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Søknad om medlemskap</h2> 
    <form id="medlemForm" action="process_soknad.php" method="POST">

        <label for="medlemskapstype">Medlemskapstype:</label>
        <select name="medlemskapstype" required>
            <option value="">Velg medlemskapstype</option>
            <option value="Friidrett">Friidrett</option>
            <option value="Bootcamp">Bootcamp</option>
            <option value="Kombinasjon">Kombinasjon</option>
        </select>

        <label for="navn">Navn:</label>
        <input type="text" name="navn" required>

        <label for="epost">E-post:</label>
        <input type="email" name="epost" required>

        <label for="telefon">Telefon:</label>
        <input type="text" name="telefon" required>

        <label for="passord">Passord:</label>
        <input type="password" name="passord" required>

        <label for="fodselstall">Fødselsår:</label>
        <input type="text" name="fodselstall" required>

        <label for="gruppe_id">Treningsgruppe:</label>
        <select name="gruppe_id">
            <option value="">Velg treningsgruppe</option>
            <?php
            require __DIR__ . '/../supabase_connect.php';
            $sql = "SELECT gruppe_id, kull FROM Treningsgrupper ORDER BY gruppe_id ASC";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$row['gruppe_id']}'>{$row['gruppe_id']} - {$row['kull']}</option>";
            }
            ?>
        </select>

        <label for="status">Status:</label>
        <select name="status">
            <option value="ventende">Ventende</option>
            <option value="fullført">Fullført</option>
            <option value="avbrutt">Avbrutt</option>
        </select>

        <br><br>
        <button type="submit" name="action" value="add">Send søknad</button>
    </form>

    <br>
    <a href="bekreftelse.php"><button>Tilbake</button></a>
</body>
</html>
